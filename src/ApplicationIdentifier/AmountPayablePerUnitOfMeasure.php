<?php

declare(strict_types=1);

namespace Janisvepris\Gs1Decoder\ApplicationIdentifier;

use Janisvepris\Gs1Decoder\ApplicationIdentifier\Abstract\DecimalIdentifier;
use Janisvepris\Gs1Decoder\Enum\Gs1ApplicationIdentifier;

class AmountPayablePerUnitOfMeasure extends DecimalIdentifier
{
    protected Gs1ApplicationIdentifier $code = Gs1ApplicationIdentifier::AmountPayablePerUnitOfMeasure;
    protected int $length = 6;
    protected string $englishTitle = 'Amount payable per unit of measure, single monetary area';
}
