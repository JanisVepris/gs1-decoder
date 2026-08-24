<?php

declare(strict_types=1);

namespace Janisvepris\Gs1Decoder\ApplicationIdentifier;

use Janisvepris\Gs1Decoder\ApplicationIdentifier\Abstract\LongDateIdentifier;
use Janisvepris\Gs1Decoder\Enum\Gs1ApplicationIdentifier;

class DateOfBirth extends LongDateIdentifier
{
    protected Gs1ApplicationIdentifier $code = Gs1ApplicationIdentifier::DateOfBirth;
    protected string $dateFormat = '!Ymd';
    protected int $length = 8;
    protected string $englishTitle = 'Date of birth';
}
