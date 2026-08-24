<?php

declare(strict_types=1);

namespace Janisvepris\Gs1Decoder\ApplicationIdentifier;

use Janisvepris\Gs1Decoder\ApplicationIdentifier\Abstract\DateRangeIdentifier;
use Janisvepris\Gs1Decoder\Enum\Gs1ApplicationIdentifier;

class HarvestDate extends DateRangeIdentifier
{
    protected Gs1ApplicationIdentifier $code = Gs1ApplicationIdentifier::HarvestDate;
    protected string $englishTitle = 'Harvest date';
}
