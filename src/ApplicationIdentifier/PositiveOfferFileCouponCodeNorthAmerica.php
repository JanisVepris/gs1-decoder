<?php

declare(strict_types=1);

namespace Janisvepris\Gs1Decoder\ApplicationIdentifier;

use Janisvepris\Gs1Decoder\ApplicationIdentifier\Abstract\VariableLengthIdentifier;
use Janisvepris\Gs1Decoder\Enum\Gs1ApplicationIdentifier;

class PositiveOfferFileCouponCodeNorthAmerica extends VariableLengthIdentifier
{
    protected Gs1ApplicationIdentifier $code = Gs1ApplicationIdentifier::PositiveOfferFileCouponCodeNorthAmerica;
    protected int $minLength = 1;
    protected int $maxLength = 70;
    protected string $englishTitle = 'Positive offer file coupon code identification for use in North America';
}
