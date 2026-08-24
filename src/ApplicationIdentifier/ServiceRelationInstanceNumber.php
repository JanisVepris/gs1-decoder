<?php

declare(strict_types=1);

namespace Janisvepris\Gs1Decoder\ApplicationIdentifier;

use Janisvepris\Gs1Decoder\ApplicationIdentifier\Abstract\VariableLengthIdentifier;
use Janisvepris\Gs1Decoder\Enum\Gs1ApplicationIdentifier;

class ServiceRelationInstanceNumber extends VariableLengthIdentifier
{
    protected Gs1ApplicationIdentifier $code = Gs1ApplicationIdentifier::ServiceRelationInstanceNumber;
    protected int $minLength = 1;
    protected int $maxLength = 10;
    protected string $englishTitle = 'Service Relation Instance Number (SRIN)';
}
