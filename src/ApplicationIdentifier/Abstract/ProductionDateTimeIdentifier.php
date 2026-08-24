<?php

declare(strict_types=1);

namespace Janisvepris\Gs1Decoder\ApplicationIdentifier\Abstract;

use DateTime;
use Janisvepris\Gs1Decoder\ApplicationIdentifier\Contract\ProductionDateTimeIdentifierInterface;
use Janisvepris\Gs1Decoder\Exception\Identifier\DateIdentifierException;

/**
 * A date with an hour and an optionally finer time, YYMMDDHH followed by an optional MM and then SS, as
 * used by the date and time of production AI (8008).
 *
 * Only 8, 10 and 12 character fields are meaningful: the minutes and seconds arrive in pairs. Whatever
 * the format does not mention is zeroed rather than filled from the current time.
 */
abstract class ProductionDateTimeIdentifier extends BaseIdentifier implements ProductionDateTimeIdentifierInterface
{
    /** @var array<int, string> field length => date format */
    private const FORMATS = [
        8 => '!ymdH',
        10 => '!ymdHi',
        12 => '!ymdHis',
    ];

    protected DateTime $value;
    protected int $minLength = 8;
    protected int $maxLength = 12;

    public function getValue(): DateTime
    {
        return $this->value;
    }

    public function setValue(string $value): self
    {
        $this->setRawValue($value);

        $format = self::FORMATS[strlen($value)] ?? null;

        if ($format === null) {
            throw DateIdentifierException::couldNotParseDateIdentifier($this->getCode()->value, $this->getRawValue());
        }

        $parsed = DateTime::createFromFormat($format, $value);

        if ($parsed === false) {
            throw DateIdentifierException::couldNotParseDateIdentifier($this->getCode()->value, $this->getRawValue());
        }

        $this->value = $parsed;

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
}
