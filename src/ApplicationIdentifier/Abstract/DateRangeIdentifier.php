<?php

declare(strict_types=1);

namespace Janisvepris\Gs1Decoder\ApplicationIdentifier\Abstract;

use DateTime;
use Janisvepris\Gs1Decoder\ApplicationIdentifier\Contract\DateRangeIdentifierInterface;
use Janisvepris\Gs1Decoder\Exception\Identifier\DateIdentifierException;

/**
 * A start date with an optional end date, both YYMMDD, as used by the harvest date AI (7007).
 *
 * `getValue()` is the start of the range and begins at midnight; `getEndDate()` is the end and runs to
 * the end of its day, so the pair covers both days in full. A single date is therefore *not* pushed to
 * the end of the day the way DateIdentifier does - here it opens a range rather than closing one.
 */
abstract class DateRangeIdentifier extends BaseIdentifier implements DateRangeIdentifierInterface
{
    private const DATE_LENGTH = 6;

    protected DateTime $value;
    protected ?DateTime $endDate = null;
    protected int $minLength = self::DATE_LENGTH;
    protected int $maxLength = self::DATE_LENGTH * 2;

    public function getValue(): DateTime
    {
        return $this->value;
    }

    public function getEndDate(): ?DateTime
    {
        return $this->endDate;
    }

    public function setValue(string $value): self
    {
        $this->setRawValue($value);

        $length = strlen($value);

        if ($length !== self::DATE_LENGTH && $length !== self::DATE_LENGTH * 2) {
            throw DateIdentifierException::couldNotParseDateIdentifier($this->getCode()->value, $this->getRawValue());
        }

        $this->value = $this->parse(substr($value, 0, self::DATE_LENGTH));

        $this->endDate = $length === self::DATE_LENGTH * 2
            ? $this->parse(substr($value, self::DATE_LENGTH))->setTime(24 - 1, 60 - 1, 60 - 1, 1000000 - 1)
            : null;

        return $this;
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

    private function parse(string $date): DateTime
    {
        $parsed = DateTime::createFromFormat('!ymd', $date);

        if ($parsed === false) {
            throw DateIdentifierException::couldNotParseDateIdentifier($this->getCode()->value, $this->getRawValue());
        }

        return $parsed;
    }
}
