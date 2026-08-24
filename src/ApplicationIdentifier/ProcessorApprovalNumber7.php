<?php

declare(strict_types=1);

namespace Janisvepris\Gs1Decoder\ApplicationIdentifier;

use Janisvepris\Gs1Decoder\ApplicationIdentifier\Abstract\CountryPrefixedIdentifier;
use Janisvepris\Gs1Decoder\Enum\Gs1ApplicationIdentifier;

class ProcessorApprovalNumber7 extends CountryPrefixedIdentifier
{
    protected Gs1ApplicationIdentifier $code = Gs1ApplicationIdentifier::ProcessorApprovalNumber7;
    protected int $minLength = 4;
    protected int $maxLength = 30;
    protected string $englishTitle = 'Approval number of processor with ISO country code (7)';
}
