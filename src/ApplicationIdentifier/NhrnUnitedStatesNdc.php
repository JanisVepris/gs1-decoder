<?php

declare(strict_types=1);

namespace Janisvepris\Gs1Decoder\ApplicationIdentifier;

use Janisvepris\Gs1Decoder\ApplicationIdentifier\Abstract\VariableLengthIdentifier;
use Janisvepris\Gs1Decoder\Enum\Gs1ApplicationIdentifier;

class NhrnUnitedStatesNdc extends VariableLengthIdentifier
{
    protected Gs1ApplicationIdentifier $code = Gs1ApplicationIdentifier::NhrnUnitedStatesNdc;
    protected int $minLength = 1;
    protected int $maxLength = 20;
    protected string $englishTitle = 'National Healthcare Reimbursement Number (NHRN) - United States NDC';
}
