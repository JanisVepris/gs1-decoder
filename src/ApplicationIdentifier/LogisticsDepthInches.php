<?php

declare(strict_types=1);

namespace Janisvepris\Gs1Decoder\ApplicationIdentifier;

use Janisvepris\Gs1Decoder\ApplicationIdentifier\Abstract\DecimalIdentifier;
use Janisvepris\Gs1Decoder\Enum\Gs1ApplicationIdentifier;

class LogisticsDepthInches extends DecimalIdentifier
{
    protected Gs1ApplicationIdentifier $code = Gs1ApplicationIdentifier::LogisticsDepthInches;
    protected string $englishTitle = 'Logistics depth, thickness, height, or third dimension, inches';
    protected int $length = 6;
}
