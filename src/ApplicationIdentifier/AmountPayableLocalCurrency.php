<?php

declare(strict_types=1);

namespace Janisvepris\Gs1Decoder\ApplicationIdentifier;

use Janisvepris\Gs1Decoder\ApplicationIdentifier\Abstract\VariableLengthDecimalIdentifier;
use Janisvepris\Gs1Decoder\Enum\Gs1ApplicationIdentifier;

class AmountPayableLocalCurrency extends VariableLengthDecimalIdentifier
{
    protected Gs1ApplicationIdentifier $code = Gs1ApplicationIdentifier::AmountPayableLocalCurrency;
    protected int $minLength = 1;
    protected int $maxLength = 15;
    protected string $englishTitle = 'Applicable amount payable or coupon value, local currency';
}
