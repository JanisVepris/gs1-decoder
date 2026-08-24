<?php

declare(strict_types=1);

namespace Janisvepris\Gs1Decoder\ApplicationIdentifier\Abstract;

use DateTime;
use Janisvepris\Gs1Decoder\ApplicationIdentifier\Contract\OptionalTimeDateIdentifierInterface;
use Janisvepris\Gs1Decoder\Exception\Identifier\DateIdentifierException;

/**
 * A date that may carry a time of day, YYMMDD optionally followed by HHMM, as used by the test by date
 * AI (7011).
 *
 * With no time given the value runs to the end of the day, matching DateIdentifier: these identifiers
 * express a deadline, so a bare date means "any time that day". With a time given it is kept as is.
 */
abstract class OptionalTimeDateIdentifier extends BaseIdentifier implements OptionalTimeDateIdentifierInterface
{
    private const DATE_LENGTH = 6;
    private const DATE_AND_TIME_LENGTH = 10;

    protected DateTime $value;
    protected int $minLength = self::DATE_LENGTH;
    protected int $maxLength = self::DATE_AND_TIME_LENGTH;
    protected bool $hasTime;

    public function getValue(): DateTime
    {
        return $this->value;
    }

    public function setValue(string $value): self
    {
        $this->setRawValue($value);

        $hasTime = strlen($value) === self::DATE_AND_TIME_LENGTH;

        if (!$hasTime && strlen($value) !== self::DATE_LENGTH) {
            throw DateIdentifierException::couldNotParseDateIdentifier($this->getCode()->value, $this->getRawValue());
        }

        $parsed = DateTime::createFromFormat($hasTime ? '!ymdHi' : '!ymd', $value);

        if ($parsed === false) {
            throw DateIdentifierException::couldNotParseDateIdentifier($this->getCode()->value, $this->getRawValue());
        }

        if (!$hasTime) {
            $parsed->setTime(24 - 1, 60 - 1, 60 - 1, 1000000 - 1);
        }

        $this->value = $parsed;
        $this->hasTime = $hasTime;

        return $this;
    }

    public function hasTime(): bool
    {
        if (!isset($this->hasTime)) {
            throw DateIdentifierException::couldNotParseDateIdentifier($this->getCode()->value, '');
        }

        return $this->hasTime;
    }

    public function getMinLength(): int
    {
        return $this->minLength;
    }

    public function getMaxLength(): int
    {
        return $this->maxLength;
    }

    public function getLength(): int
    {
        return $this->getMaxLength();
    }
}
