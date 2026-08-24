<?php

declare(strict_types=1);

namespace Janisvepris\Gs1Decoder\ApplicationIdentifier\Contract;

interface TemperatureIdentifierInterface extends VariableLengthIdentifierInterface
{
    /** The temperature, with the implied decimal place applied and the sign character honoured. */
    public function getValue(): float;

    public function isNegative(): bool;
}
