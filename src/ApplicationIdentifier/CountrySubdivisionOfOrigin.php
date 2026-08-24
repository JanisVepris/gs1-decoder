<?php

declare(strict_types=1);

namespace Janisvepris\Gs1Decoder\ApplicationIdentifier;

use Janisvepris\Gs1Decoder\ApplicationIdentifier\Abstract\VariableLengthIdentifier;
use Janisvepris\Gs1Decoder\Enum\Gs1ApplicationIdentifier;

class CountrySubdivisionOfOrigin extends VariableLengthIdentifier
{
    protected Gs1ApplicationIdentifier $code = Gs1ApplicationIdentifier::CountrySubdivisionOfOrigin;
    protected int $minLength = 1;
    protected int $maxLength = 3;
    protected string $englishTitle = 'Country subdivision of origin code';
}
