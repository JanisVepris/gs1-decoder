<?php

declare(strict_types=1);

namespace Janisvepris\Gs1Decoder\Exception\Identifier;

use Janisvepris\Gs1Decoder\Exception\Gs1DecoderException;

class TemperatureIdentifierException extends Gs1DecoderException
{
    public static function couldNotParseTemperature(string $identifierCode, string $rawValue): self
    {
        return new self('Could not parse temperature identifier: '.$identifierCode.' with value: '.$rawValue);
    }

    public static function noTemperatureValue(): self
    {
        return new self('Cannot tell whether the temperature is negative. No value has been set.');
    }
}
