<?php

declare(strict_types=1);

namespace Janisvepris\Gs1Decoder\Exception\Identifier;

use Janisvepris\Gs1Decoder\Exception\Gs1DecoderException;

class PrefixedIdentifierException extends Gs1DecoderException
{
    public static function missingValue(string $identifierCode, string $rawValue): self
    {
        return new self('Identifier '.$identifierCode.' carries no value after its prefix: '.$rawValue);
    }

    public static function noPrefixValue(): self
    {
        return new self('Cannot retrieve the prefix. No value has been set.');
    }
}
