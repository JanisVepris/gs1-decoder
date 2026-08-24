<?php

declare(strict_types=1);

namespace Janisvepris\Gs1Decoder\ApplicationIdentifier\Contract;

interface PrefixedIdentifierInterface extends VariableLengthIdentifierInterface
{
    /** The leading characters of the field that identify it, rather than form its value. */
    public function getPrefix(): string;
}
