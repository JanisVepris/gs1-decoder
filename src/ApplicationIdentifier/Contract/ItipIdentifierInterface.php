<?php

declare(strict_types=1);

namespace Janisvepris\Gs1Decoder\ApplicationIdentifier\Contract;

interface ItipIdentifierInterface extends ApplicationIdentifierInterface
{
    /** The fourteen digit GTIN of the trade item the pieces belong to. */
    public function getGtin(): string;

    public function getPieceNumber(): int;

    public function getTotalPieces(): int;
}
