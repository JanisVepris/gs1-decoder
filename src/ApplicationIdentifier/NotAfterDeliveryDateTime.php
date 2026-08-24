<?php

declare(strict_types=1);

namespace Janisvepris\Gs1Decoder\ApplicationIdentifier;

use Janisvepris\Gs1Decoder\ApplicationIdentifier\Abstract\DateTimeIdentifier;
use Janisvepris\Gs1Decoder\Enum\Gs1ApplicationIdentifier;

class NotAfterDeliveryDateTime extends DateTimeIdentifier
{
    protected Gs1ApplicationIdentifier $code = Gs1ApplicationIdentifier::NotAfterDeliveryDateTime;
    protected string $englishTitle = 'Not after delivery date and time';
}
