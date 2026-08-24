<?php

declare(strict_types=1);

namespace Janisvepris\Gs1Decoder\Exception\Identifier;

use Janisvepris\Gs1Decoder\Exception\Gs1DecoderException;

class ItipIdentifierException extends Gs1DecoderException
{
    public static function couldNotParseItip(string $identifierCode, string $rawValue): self
    {
        return new self('Could not parse ITIP identifier: '.$identifierCode.' with value: '.$rawValue);
    }

    public static function noItipValue(): self
    {
        return new self('Cannot retrieve ITIP components. No value has been set.');
    }
}
