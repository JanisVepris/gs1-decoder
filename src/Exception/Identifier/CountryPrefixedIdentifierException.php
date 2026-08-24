<?php

declare(strict_types=1);

namespace Janisvepris\Gs1Decoder\Exception\Identifier;

use Janisvepris\Gs1Decoder\Exception\Gs1DecoderException;

class CountryPrefixedIdentifierException extends Gs1DecoderException
{
    public static function missingValue(string $identifierCode, string $rawValue): self
    {
        return new self(
            'Identifier '.$identifierCode.' carries no value after the country code: '.$rawValue,
        );
    }

    public static function noCountryCodeValue(): self
    {
        return new self('Cannot retrieve country code. No value has been set.');
    }
}
