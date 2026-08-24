<?php

declare(strict_types=1);

namespace Janisvepris\Gs1Decoder\ApplicationIdentifier;

use Janisvepris\Gs1Decoder\ApplicationIdentifier\Abstract\ItipIdentifier;
use Janisvepris\Gs1Decoder\Enum\Gs1ApplicationIdentifier;

class Itip extends ItipIdentifier
{
    protected Gs1ApplicationIdentifier $code = Gs1ApplicationIdentifier::Itip;
    protected string $englishTitle = 'Identification of an individual trade item piece (ITIP)';
}
