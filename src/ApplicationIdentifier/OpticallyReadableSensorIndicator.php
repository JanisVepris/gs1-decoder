<?php

declare(strict_types=1);

namespace Janisvepris\Gs1Decoder\ApplicationIdentifier;

use Janisvepris\Gs1Decoder\ApplicationIdentifier\Abstract\VariableLengthIdentifier;
use Janisvepris\Gs1Decoder\Enum\Gs1ApplicationIdentifier;

class OpticallyReadableSensorIndicator extends VariableLengthIdentifier
{
    protected Gs1ApplicationIdentifier $code = Gs1ApplicationIdentifier::OpticallyReadableSensorIndicator;
    protected int $minLength = 1;
    protected int $maxLength = 50;
    protected string $englishTitle = 'Optically readable sensor indicator';
}
