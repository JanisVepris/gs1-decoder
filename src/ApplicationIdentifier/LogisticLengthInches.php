<?php

declare(strict_types=1);

namespace Janisvepris\Gs1Decoder\ApplicationIdentifier;

use Janisvepris\Gs1Decoder\ApplicationIdentifier\Abstract\DecimalIdentifier;
use Janisvepris\Gs1Decoder\Enum\Gs1ApplicationIdentifier;

class LogisticLengthInches extends DecimalIdentifier
{
    protected Gs1ApplicationIdentifier $code = Gs1ApplicationIdentifier::LogisticLengthInches;
    protected string $englishTitle = 'Length or first dimension, inches, logistic';
    protected int $length = 6;
}
