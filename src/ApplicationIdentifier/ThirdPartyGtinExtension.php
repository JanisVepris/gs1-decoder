<?php

declare(strict_types=1);

namespace Janisvepris\Gs1Decoder\ApplicationIdentifier;

use Janisvepris\Gs1Decoder\ApplicationIdentifier\Abstract\VariableLengthIdentifier;
use Janisvepris\Gs1Decoder\Enum\Gs1ApplicationIdentifier;

class ThirdPartyGtinExtension extends VariableLengthIdentifier
{
    protected Gs1ApplicationIdentifier $code = Gs1ApplicationIdentifier::ThirdPartyGtinExtension;
    protected int $minLength = 1;
    protected int $maxLength = 28;
    protected string $englishTitle = 'Third party controlled, serialised extension of GTIN (TPX)';
}
