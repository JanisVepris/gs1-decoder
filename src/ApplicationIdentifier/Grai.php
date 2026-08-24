<?php

declare(strict_types=1);

namespace Janisvepris\Gs1Decoder\ApplicationIdentifier;

use Janisvepris\Gs1Decoder\ApplicationIdentifier\Abstract\AssetTypePrefixedIdentifier;
use Janisvepris\Gs1Decoder\Enum\Gs1ApplicationIdentifier;

class Grai extends AssetTypePrefixedIdentifier
{
    protected Gs1ApplicationIdentifier $code = Gs1ApplicationIdentifier::Grai;
    protected string $englishTitle = 'Global Returnable Asset Identifier (GRAI)';
}
