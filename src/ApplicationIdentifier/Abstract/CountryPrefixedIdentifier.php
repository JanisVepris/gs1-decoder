<?php

declare(strict_types=1);

namespace Janisvepris\Gs1Decoder\ApplicationIdentifier\Abstract;

use Janisvepris\Gs1Decoder\ApplicationIdentifier\Contract\CountryPrefixedIdentifierInterface;
use Janisvepris\Gs1Decoder\Exception\Identifier\CountryPrefixedIdentifierException;

/**
 * A variable length value preceded by a three digit ISO 3166 country code, as used by the postal code
 * with country code AI (421). `getValue()` returns the value without the country code.
 */
abstract class CountryPrefixedIdentifier extends VariableLengthIdentifier implements CountryPrefixedIdentifierInterface
{
    private const COUNTRY_CODE_LENGTH = 3;

    protected string $countryCode;

    public function setValue(string $value): self
    {
        if (strlen($value) <= self::COUNTRY_CODE_LENGTH) {
            throw CountryPrefixedIdentifierException::missingValue($this->getCode()->value, $value);
        }

        $this->countryCode = substr($value, 0, self::COUNTRY_CODE_LENGTH);
        $this->value = substr($value, self::COUNTRY_CODE_LENGTH);

        $this->setRawValue($value);

        return $this;
    }

    public function getCountryCode(): string
    {
        if (!isset($this->countryCode)) {
            throw CountryPrefixedIdentifierException::noCountryCodeValue();
        }

        return $this->countryCode;
    }

    public function toArray(): array
    {
        return array_merge(parent::toArray(), [
            'countryCode' => $this->getCountryCode(),
        ]);
    }
}
