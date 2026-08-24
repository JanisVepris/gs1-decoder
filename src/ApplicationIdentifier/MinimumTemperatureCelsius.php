<?php

declare(strict_types=1);

namespace Janisvepris\Gs1Decoder\ApplicationIdentifier;

use Janisvepris\Gs1Decoder\ApplicationIdentifier\Abstract\TemperatureIdentifier;
use Janisvepris\Gs1Decoder\Enum\Gs1ApplicationIdentifier;

class MinimumTemperatureCelsius extends TemperatureIdentifier
{
    protected Gs1ApplicationIdentifier $code = Gs1ApplicationIdentifier::MinimumTemperatureCelsius;
    protected string $englishTitle = 'Minimum temperature in Celsius';
}
