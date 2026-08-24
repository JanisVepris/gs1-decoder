<?php

declare(strict_types=1);

namespace Janisvepris\Gs1Decoder\ApplicationIdentifier;

use Janisvepris\Gs1Decoder\ApplicationIdentifier\Abstract\VariableLengthIdentifier;
use Janisvepris\Gs1Decoder\Enum\Gs1ApplicationIdentifier;

class ServiceCodeDescription extends VariableLengthIdentifier
{
    protected Gs1ApplicationIdentifier $code = Gs1ApplicationIdentifier::ServiceCodeDescription;
    protected int $minLength = 1;
    protected int $maxLength = 35;
    protected string $englishTitle = 'Service code description';
}
