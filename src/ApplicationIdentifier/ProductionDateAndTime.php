<?php

declare(strict_types=1);

namespace Janisvepris\Gs1Decoder\ApplicationIdentifier;

use Janisvepris\Gs1Decoder\ApplicationIdentifier\Abstract\ProductionDateTimeIdentifier;
use Janisvepris\Gs1Decoder\Enum\Gs1ApplicationIdentifier;

class ProductionDateAndTime extends ProductionDateTimeIdentifier
{
    protected Gs1ApplicationIdentifier $code = Gs1ApplicationIdentifier::ProductionDateAndTime;
    protected string $englishTitle = 'Date and time of production';
}
