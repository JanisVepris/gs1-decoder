<?php

declare(strict_types=1);

namespace Janisvepris\Gs1Decoder\Exception\Identifier;

use Janisvepris\Gs1Decoder\Exception\Gs1DecoderException;

class CurrencyIdentifierException extends Gs1DecoderException
{
    public static function missingAmount(string $identifierCode, string $rawValue): self
    {
        return new self(
            'Currency identifier '.$identifierCode.' carries no amount after the currency code: '.$rawValue,
        );
    }

    public static function noCurrencyCodeValue(): self
    {
        return new self('Cannot retrieve currency code. No value has been set.');
    }
}
