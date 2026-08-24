<?php

declare(strict_types=1);

namespace Janisvepris\Gs1Decoder\ApplicationIdentifier;

use Janisvepris\Gs1Decoder\ApplicationIdentifier\Abstract\VariableLengthIdentifier;
use Janisvepris\Gs1Decoder\Enum\Gs1ApplicationIdentifier;

class GiaiOfAssembly extends VariableLengthIdentifier
{
    protected Gs1ApplicationIdentifier $code = Gs1ApplicationIdentifier::GiaiOfAssembly;
    protected int $minLength = 1;
    protected int $maxLength = 30;
    protected string $englishTitle = 'Global Individual Asset Identifier (GIAI) of an assembly';
}
