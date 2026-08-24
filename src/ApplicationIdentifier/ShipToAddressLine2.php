<?php

declare(strict_types=1);

namespace Janisvepris\Gs1Decoder\ApplicationIdentifier;

use Janisvepris\Gs1Decoder\ApplicationIdentifier\Abstract\VariableLengthIdentifier;
use Janisvepris\Gs1Decoder\Enum\Gs1ApplicationIdentifier;

class ShipToAddressLine2 extends VariableLengthIdentifier
{
    protected Gs1ApplicationIdentifier $code = Gs1ApplicationIdentifier::ShipToAddressLine2;
    protected int $minLength = 1;
    protected int $maxLength = 70;
    protected string $englishTitle = 'Ship to / Deliver to address line 2';
}
