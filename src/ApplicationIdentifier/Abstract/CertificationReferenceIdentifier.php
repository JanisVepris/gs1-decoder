<?php

declare(strict_types=1);

namespace Janisvepris\Gs1Decoder\ApplicationIdentifier\Abstract;

use Janisvepris\Gs1Decoder\ApplicationIdentifier\Contract\CertificationReferenceIdentifierInterface;

/**
 * A certification reference preceded by a two character certification scheme identifier, as used by the
 * certification reference AIs (7230-7239).
 */
abstract class CertificationReferenceIdentifier extends PrefixedIdentifier implements CertificationReferenceIdentifierInterface
{
    protected int $prefixLength = 2;
    protected int $minLength = 3;
    protected int $maxLength = 30;

    public function getSchemeId(): string
    {
        return $this->getPrefix();
    }

    public function toArray(): array
    {
        return array_merge(parent::toArray(), [
            'schemeId' => $this->getSchemeId(),
        ]);
    }
}
