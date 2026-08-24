<?php

declare(strict_types=1);

namespace Janisvepris\Gs1Decoder\Exception\Identifier;

use Janisvepris\Gs1Decoder\Exception\Gs1DecoderException;

class CertificationReferenceIdentifierException extends Gs1DecoderException
{
    public static function missingReference(string $identifierCode, string $rawValue): self
    {
        return new self(
            'Identifier '.$identifierCode.' carries no reference after the scheme identifier: '.$rawValue,
        );
    }

    public static function noSchemeIdValue(): self
    {
        return new self('Cannot retrieve certification scheme identifier. No value has been set.');
    }
}
