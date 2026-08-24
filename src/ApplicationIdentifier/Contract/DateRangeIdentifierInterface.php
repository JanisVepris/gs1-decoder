<?php

declare(strict_types=1);

namespace Janisvepris\Gs1Decoder\ApplicationIdentifier\Contract;

use DateTime;

interface DateRangeIdentifierInterface extends DateIdentifierInterface, VariableLengthIdentifierInterface
{
    /** The end of the range, or null when the field carried only a start date. */
    public function getEndDate(): ?DateTime;
}
