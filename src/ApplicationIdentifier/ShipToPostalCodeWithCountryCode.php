<?php

declare(strict_types=1);

namespace Janisvepris\Gs1Decoder\ApplicationIdentifier;

use Janisvepris\Gs1Decoder\ApplicationIdentifier\Abstract\CountryPrefixedIdentifier;
use Janisvepris\Gs1Decoder\Enum\Gs1ApplicationIdentifier;

class ShipToPostalCodeWithCountryCode extends CountryPrefixedIdentifier
{
    protected Gs1ApplicationIdentifier $code = Gs1ApplicationIdentifier::ShipToPostalCodeWithCountryCode;
    protected int $minLength = 4;
    protected int $maxLength = 12;
    protected string $englishTitle = 'Ship to / Deliver to postal code with ISO country code';
}
