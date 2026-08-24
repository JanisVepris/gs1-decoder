<?php

declare(strict_types=1);

namespace Janisvepris\Gs1Decoder\ApplicationIdentifier;

use Janisvepris\Gs1Decoder\ApplicationIdentifier\Abstract\VariableLengthDecimalIdentifier;
use Janisvepris\Gs1Decoder\Enum\Gs1ApplicationIdentifier;

class AmountPayableSingleMonetaryArea extends VariableLengthDecimalIdentifier
{
    protected Gs1ApplicationIdentifier $code = Gs1ApplicationIdentifier::AmountPayableSingleMonetaryArea;
    protected int $minLength = 1;
    protected int $maxLength = 15;
    protected string $englishTitle = 'Applicable amount payable, single monetary area';
}
