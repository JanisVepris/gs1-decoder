<?php

declare(strict_types=1);

namespace Janisvepris\Gs1Decoder\ApplicationIdentifier;

use Janisvepris\Gs1Decoder\ApplicationIdentifier\Abstract\OptionalTimeDateIdentifier;
use Janisvepris\Gs1Decoder\Enum\Gs1ApplicationIdentifier;

class TestByDate extends OptionalTimeDateIdentifier
{
    protected Gs1ApplicationIdentifier $code = Gs1ApplicationIdentifier::TestByDate;
    protected string $englishTitle = 'Test by date';
}
