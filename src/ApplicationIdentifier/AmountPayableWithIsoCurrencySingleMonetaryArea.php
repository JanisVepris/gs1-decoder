<?php

declare(strict_types=1);

namespace Janisvepris\Gs1Decoder\ApplicationIdentifier;

use Janisvepris\Gs1Decoder\ApplicationIdentifier\Abstract\CurrencyAmountIdentifier;
use Janisvepris\Gs1Decoder\Enum\Gs1ApplicationIdentifier;

class AmountPayableWithIsoCurrencySingleMonetaryArea extends CurrencyAmountIdentifier
{
    protected Gs1ApplicationIdentifier $code = Gs1ApplicationIdentifier::AmountPayableWithIsoCurrencySingleMonetaryArea;
    protected int $minLength = 4;
    protected int $maxLength = 18;
    protected string $englishTitle = 'Applicable amount payable with ISO currency code, single monetary area';
}
