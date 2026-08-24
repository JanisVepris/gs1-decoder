<?php

declare(strict_types=1);

namespace Janisvepris\Gs1Decoder\ApplicationIdentifier\Abstract;

use Janisvepris\Gs1Decoder\ApplicationIdentifier\Contract\CertificationReferenceIdentifierInterface;
use Janisvepris\Gs1Decoder\Exception\Identifier\CertificationReferenceIdentifierException;

/**
 * A certification reference preceded by a two character certification scheme identifier, as used by the
 * certification reference AIs (7230-7239). `getValue()` returns the reference without the scheme.
 */
abstract class CertificationReferenceIdentifier extends VariableLengthIdentifier implements CertificationReferenceIdentifierInterface
{
    private const SCHEME_ID_LENGTH = 2;

    protected int $minLength = 3;
    protected int $maxLength = 30;
    protected string $schemeId;

    public function setValue(string $value): self
    {
        if (strlen($value) <= self::SCHEME_ID_LENGTH) {
            throw CertificationReferenceIdentifierException::missingReference($this->getCode()->value, $value);
        }

        $this->schemeId = substr($value, 0, self::SCHEME_ID_LENGTH);
        $this->value = substr($value, self::SCHEME_ID_LENGTH);

        $this->setRawValue($value);

        return $this;
    }

    public function getSchemeId(): string
    {
        if (!isset($this->schemeId)) {
            throw CertificationReferenceIdentifierException::noSchemeIdValue();
        }

        return $this->schemeId;
    }

    public function toArray(): array
    {
        return array_merge(parent::toArray(), [
            'schemeId' => $this->getSchemeId(),
        ]);
    }
}
