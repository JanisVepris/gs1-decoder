<?php

declare(strict_types=1);

namespace Janisvepris\Gs1Decoder\ApplicationIdentifier\Contract;

interface OptionalTimeDateIdentifierInterface extends DateIdentifierInterface, VariableLengthIdentifierInterface
{
    /** Whether the field carried a time of day, rather than only a date. */
    public function hasTime(): bool;
}
