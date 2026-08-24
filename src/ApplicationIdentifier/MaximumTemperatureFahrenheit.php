<?php

declare(strict_types=1);

namespace Janisvepris\Gs1Decoder\ApplicationIdentifier;

use Janisvepris\Gs1Decoder\ApplicationIdentifier\Abstract\TemperatureIdentifier;
use Janisvepris\Gs1Decoder\Enum\Gs1ApplicationIdentifier;

class MaximumTemperatureFahrenheit extends TemperatureIdentifier
{
    protected Gs1ApplicationIdentifier $code = Gs1ApplicationIdentifier::MaximumTemperatureFahrenheit;
    protected string $englishTitle = 'Maximum temperature in Fahrenheit';
}
