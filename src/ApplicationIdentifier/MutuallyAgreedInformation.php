<?php

declare(strict_types=1);

namespace Janisvepris\Gs1Decoder\ApplicationIdentifier;

use Janisvepris\Gs1Decoder\ApplicationIdentifier\Abstract\VariableLengthIdentifier;
use Janisvepris\Gs1Decoder\Enum\Gs1ApplicationIdentifier;

class MutuallyAgreedInformation extends VariableLengthIdentifier
{
    protected Gs1ApplicationIdentifier $code = Gs1ApplicationIdentifier::MutuallyAgreedInformation;
    protected int $minLength = 1;
    protected int $maxLength = 30;
    protected string $englishTitle = 'Information mutually agreed between trading partners';
}
