<?php

declare(strict_types=1);

namespace Janisvepris\Gs1Decoder\ApplicationIdentifier;

use Janisvepris\Gs1Decoder\ApplicationIdentifier\Abstract\CertificationReferenceIdentifier;
use Janisvepris\Gs1Decoder\Enum\Gs1ApplicationIdentifier;

class CertificationReference1 extends CertificationReferenceIdentifier
{
    protected Gs1ApplicationIdentifier $code = Gs1ApplicationIdentifier::CertificationReference1;
    protected string $englishTitle = 'Certification reference (1)';
}
