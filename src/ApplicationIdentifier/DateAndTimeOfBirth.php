<?php

declare(strict_types=1);

namespace Janisvepris\Gs1Decoder\ApplicationIdentifier;

use Janisvepris\Gs1Decoder\ApplicationIdentifier\Abstract\LongDateIdentifier;
use Janisvepris\Gs1Decoder\Enum\Gs1ApplicationIdentifier;

class DateAndTimeOfBirth extends LongDateIdentifier
{
    protected Gs1ApplicationIdentifier $code = Gs1ApplicationIdentifier::DateAndTimeOfBirth;
    protected string $dateFormat = '!YmdHi';
    protected int $length = 12;
    protected string $englishTitle = 'Date and time of birth';
}
