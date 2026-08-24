<?php

declare(strict_types=1);

namespace Janisvepris\Gs1Decoder\ApplicationIdentifier;

use Janisvepris\Gs1Decoder\ApplicationIdentifier\Abstract\DateTimeIdentifier;
use Janisvepris\Gs1Decoder\Enum\Gs1ApplicationIdentifier;

class ExpirationDateAndTime extends DateTimeIdentifier
{
    protected Gs1ApplicationIdentifier $code = Gs1ApplicationIdentifier::ExpirationDateAndTime;
    protected string $englishTitle = 'Expiration date and time';
}
