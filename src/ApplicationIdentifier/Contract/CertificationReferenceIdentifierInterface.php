<?php

declare(strict_types=1);

namespace Janisvepris\Gs1Decoder\ApplicationIdentifier\Contract;

interface CertificationReferenceIdentifierInterface extends VariableLengthIdentifierInterface
{
    /** The two character identifier of the certification scheme the reference was issued under. */
    public function getSchemeId(): string;
}
