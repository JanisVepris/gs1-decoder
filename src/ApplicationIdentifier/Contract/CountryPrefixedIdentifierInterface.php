<?php

declare(strict_types=1);

namespace Janisvepris\Gs1Decoder\ApplicationIdentifier\Contract;

interface CountryPrefixedIdentifierInterface extends ApplicationIdentifierInterface
{
    /** The three digit ISO 3166 country code the value belongs to. */
    public function getCountryCode(): string;
}
