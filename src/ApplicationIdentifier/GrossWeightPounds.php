<?php

declare(strict_types=1);

namespace Janisvepris\Gs1Decoder\ApplicationIdentifier;

use Janisvepris\Gs1Decoder\ApplicationIdentifier\Abstract\DecimalIdentifier;
use Janisvepris\Gs1Decoder\Enum\Gs1ApplicationIdentifier;

class GrossWeightPounds extends DecimalIdentifier
{
    protected Gs1ApplicationIdentifier $code = Gs1ApplicationIdentifier::GrossWeightPounds;
    protected string $englishTitle = 'Gross weight, Pounds';
    protected int $length = 6;
}
