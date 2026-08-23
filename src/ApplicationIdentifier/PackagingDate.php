<?php

declare(strict_types=1);

namespace Janisvepris\Gs1Decoder\ApplicationIdentifier;

use Janisvepris\Gs1Decoder\ApplicationIdentifier\Abstract\DateIdentifier;
use Janisvepris\Gs1Decoder\Enum\Gs1ApplicationIdentifier;

class PackagingDate extends DateIdentifier
{
    protected Gs1ApplicationIdentifier $code = Gs1ApplicationIdentifier::PackagingDate;
    protected string $englishTitle = 'Packaging date';
}
