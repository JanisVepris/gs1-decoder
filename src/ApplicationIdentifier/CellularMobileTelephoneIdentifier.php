<?php

declare(strict_types=1);

namespace Janisvepris\Gs1Decoder\ApplicationIdentifier;

use Janisvepris\Gs1Decoder\ApplicationIdentifier\Abstract\VariableLengthIdentifier;
use Janisvepris\Gs1Decoder\Enum\Gs1ApplicationIdentifier;

class CellularMobileTelephoneIdentifier extends VariableLengthIdentifier
{
    protected Gs1ApplicationIdentifier $code = Gs1ApplicationIdentifier::CellularMobileTelephoneIdentifier;
    protected int $minLength = 1;
    protected int $maxLength = 20;
    protected string $englishTitle = 'Cellular mobile telephone identifier';
}
