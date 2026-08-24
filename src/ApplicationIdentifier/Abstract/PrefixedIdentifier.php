<?php

declare(strict_types=1);

namespace Janisvepris\Gs1Decoder\ApplicationIdentifier\Abstract;

use Janisvepris\Gs1Decoder\ApplicationIdentifier\Contract\PrefixedIdentifierInterface;
use Janisvepris\Gs1Decoder\Exception\Identifier\PrefixedIdentifierException;

/**
 * A variable length value whose leading characters identify it rather than form part of it: the ISO
 * country code of AI 421 and 7030-7039, the certification scheme of 7230-7239, the asset type of 8003.
 *
 * `getValue()` returns the field without the prefix. Subclasses declare `$prefixLength`, name the prefix
 * in their own terms, and add it to `toArray()` under that name - a literal key, so the documented
 * array shape stays provable.
 */
abstract class PrefixedIdentifier extends VariableLengthIdentifier implements PrefixedIdentifierInterface
{
    protected int $prefixLength;
    protected string $prefix;

    /** AI 8003 carries an optional serial after its prefix; the rest require a value. */
    protected bool $requiresValueAfterPrefix = true;

    public function setValue(string $value): self
    {
        $minimumLength = $this->requiresValueAfterPrefix ? $this->prefixLength + 1 : $this->prefixLength;

        if (strlen($value) < $minimumLength) {
            throw PrefixedIdentifierException::missingValue($this->getCode()->value, $value);
        }

        $this->prefix = substr($value, 0, $this->prefixLength);
        $this->value = substr($value, $this->prefixLength);

        $this->setRawValue($value);

        return $this;
    }

    public function getPrefix(): string
    {
        if (!isset($this->prefix)) {
            throw PrefixedIdentifierException::noPrefixValue();
        }

        return $this->prefix;
    }
}
