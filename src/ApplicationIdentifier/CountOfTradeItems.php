<?php

declare(strict_types=1);

namespace Janisvepris\Gs1Decoder\ApplicationIdentifier;

use Janisvepris\Gs1Decoder\ApplicationIdentifier\Abstract\VariableLengthIdentifier;
use Janisvepris\Gs1Decoder\Enum\Gs1ApplicationIdentifier;

class CountOfTradeItems extends VariableLengthIdentifier
{
    protected Gs1ApplicationIdentifier $code = Gs1ApplicationIdentifier::CountOfTradeItems;
    protected int $minLength = 1;
    protected int $maxLength = 8;
    protected string $englishTitle = 'Count of trade items or trade item pieces contained in a logistic unit';
}
