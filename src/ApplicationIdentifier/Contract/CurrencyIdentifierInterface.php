<?php

declare(strict_types=1);

namespace Janisvepris\Gs1Decoder\ApplicationIdentifier\Contract;

interface CurrencyIdentifierInterface extends DecimalIdentifierInterface
{
    /** The three digit ISO 4217 currency code the amount is expressed in. */
    public function getCurrencyCode(): string;
}
