<?php

declare(strict_types=1);

namespace Janisvepris\Gs1Decoder\ApplicationIdentifier\Abstract;

use Janisvepris\Gs1Decoder\ApplicationIdentifier\Contract\CountryPrefixedIdentifierInterface;

/**
 * A variable length value preceded by a three digit ISO 3166 country code, as used by the postal code
 * with country code AI (421) and the processor approval numbers (7030-7039).
 */
abstract class CountryPrefixedIdentifier extends PrefixedIdentifier implements CountryPrefixedIdentifierInterface
{
    protected int $prefixLength = 3;

    public function getCountryCode(): string
    {
        return $this->getPrefix();
    }

    public function toArray(): array
    {
        return array_merge(parent::toArray(), [
            'countryCode' => $this->getCountryCode(),
        ]);
    }
}
