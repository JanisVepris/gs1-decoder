<?php

declare(strict_types=1);

namespace Janisvepris\Gs1Decoder\ApplicationIdentifier;

use Janisvepris\Gs1Decoder\ApplicationIdentifier\Abstract\DecimalIdentifier;
use Janisvepris\Gs1Decoder\Enum\Gs1ApplicationIdentifier;

class AreaSquareInches extends DecimalIdentifier
{
    protected Gs1ApplicationIdentifier $code = Gs1ApplicationIdentifier::AreaSquareInches;
    protected string $englishTitle = 'Area, square inches';
    protected int $length = 6;
}
