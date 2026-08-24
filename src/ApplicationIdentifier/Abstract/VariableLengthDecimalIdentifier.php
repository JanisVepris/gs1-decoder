<?php

declare(strict_types=1);

namespace Janisvepris\Gs1Decoder\ApplicationIdentifier\Abstract;

use Janisvepris\Gs1Decoder\ApplicationIdentifier\Contract\VariableLengthIdentifierInterface;

/**
 * A decimal identifier whose value is variable length, such as the amount payable AIs (390n, 392n).
 *
 * Satisfying both contracts is what makes the decoder consume the decimal point position first and then
 * read the value up to the delimiter or the maximum length, whichever comes first.
 */
abstract class VariableLengthDecimalIdentifier extends DecimalIdentifier implements VariableLengthIdentifierInterface
{
    protected int $minLength;
    protected int $maxLength;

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
