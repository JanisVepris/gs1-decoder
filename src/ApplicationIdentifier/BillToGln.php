<?php

declare(strict_types=1);

namespace Janisvepris\Gs1Decoder\ApplicationIdentifier;

use Janisvepris\Gs1Decoder\ApplicationIdentifier\Abstract\SimpleIdentifier;
use Janisvepris\Gs1Decoder\Enum\Gs1ApplicationIdentifier;

class BillToGln extends SimpleIdentifier
{
    protected Gs1ApplicationIdentifier $code = Gs1ApplicationIdentifier::BillToGln;
    protected int $length = 13;
    protected string $englishTitle = 'Bill to / Invoice to Global Location Number (GLN)';
}
