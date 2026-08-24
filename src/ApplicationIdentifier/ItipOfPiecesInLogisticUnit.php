<?php

declare(strict_types=1);

namespace Janisvepris\Gs1Decoder\ApplicationIdentifier;

use Janisvepris\Gs1Decoder\ApplicationIdentifier\Abstract\ItipIdentifier;
use Janisvepris\Gs1Decoder\Enum\Gs1ApplicationIdentifier;

class ItipOfPiecesInLogisticUnit extends ItipIdentifier
{
    protected Gs1ApplicationIdentifier $code = Gs1ApplicationIdentifier::ItipOfPiecesInLogisticUnit;
    protected string $englishTitle = 'Identification of pieces of a trade item contained in a logistic unit (ITIP)';
}
