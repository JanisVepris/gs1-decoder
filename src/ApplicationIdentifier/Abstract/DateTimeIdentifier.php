<?php

declare(strict_types=1);

namespace Janisvepris\Gs1Decoder\ApplicationIdentifier\Abstract;

use DateTime;
use Janisvepris\Gs1Decoder\ApplicationIdentifier\Contract\DateTimeIdentifierInterface;
use Janisvepris\Gs1Decoder\Exception\Identifier\DateIdentifierException;

/**
 * A date carrying a time of day, YYMMDDHHMM, as used by the delivery date/time AIs (4324, 4325).
 *
 * Unlike DateIdentifier the time comes from the data, so it is kept as given rather than pushed to the
 * end of the day. The `!` in the format zeroes the seconds and microseconds instead of letting
 * DateTime::createFromFormat() fill them from the current time.
 */
abstract class DateTimeIdentifier extends BaseIdentifier implements DateTimeIdentifierInterface
{
    protected DateTime $value;

    public function getValue(): DateTime
    {
        return $this->value;
    }

    public function setValue(string $value): self
    {
        $this->setRawValue($value);

        $parsed = DateTime::createFromFormat('!ymdHi', $value);

        if ($parsed === false) {
            throw DateIdentifierException::couldNotParseDateIdentifier($this->getCode()->value, $this->getRawValue());
        }

        $this->value = $parsed;

        return $this;
    }

    public function getLength(): int
    {
        return 10;
    }
}
