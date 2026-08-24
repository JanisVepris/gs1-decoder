<?php

declare(strict_types=1);

namespace Janisvepris\Gs1Decoder\ApplicationIdentifier\Abstract;

use DateTime;
use Janisvepris\Gs1Decoder\ApplicationIdentifier\Contract\LongDateIdentifierInterface;
use Janisvepris\Gs1Decoder\Exception\Identifier\DateIdentifierException;

/**
 * A date carrying a four digit year, as used by the date of birth AIs (7250 YYYYMMDD, 7251
 * YYYYMMDDHHMM). Every other date identifier in the package uses a two digit year.
 *
 * Subclasses declare the `!`-prefixed format so that any field the format does not mention is zeroed
 * rather than filled from the current time. The time is never pushed to the end of the day: a birth
 * date is a point in time, not a deadline.
 */
abstract class LongDateIdentifier extends BaseIdentifier implements LongDateIdentifierInterface
{
    protected DateTime $value;
    protected string $dateFormat;
    protected int $length;

    public function getValue(): DateTime
    {
        return $this->value;
    }

    public function setValue(string $value): self
    {
        $this->setRawValue($value);

        $parsed = DateTime::createFromFormat($this->dateFormat, $value);

        if ($parsed === false) {
            throw DateIdentifierException::couldNotParseDateIdentifier($this->getCode()->value, $this->getRawValue());
        }

        $this->value = $parsed;

        return $this;
    }

    public function getLength(): int
    {
        return $this->length;
    }
}
