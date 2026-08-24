<?php

declare(strict_types=1);

namespace Janisvepris\Gs1Decoder\ApplicationIdentifier\Abstract;

use Janisvepris\Gs1Decoder\ApplicationIdentifier\Contract\ItipIdentifierInterface;
use Janisvepris\Gs1Decoder\Exception\Identifier\ItipIdentifierException;

/**
 * An Individual Trade Item Piece: a GTIN, the number of this piece, and how many pieces there are in
 * total (8006, 8026). The field is a fixed eighteen digits, N14+N2+N2.
 *
 * `getValue()` returns the whole field, as any other fixed length identifier would; the three parts are
 * available separately.
 */
abstract class ItipIdentifier extends SimpleIdentifier implements ItipIdentifierInterface
{
    private const GTIN_LENGTH = 14;
    private const PIECE_LENGTH = 2;

    protected int $length = 18;
    protected string $gtin;
    protected int $pieceNumber;
    protected int $totalPieces;

    public function setValue(string $value): self
    {
        if (strlen($value) !== $this->length || !ctype_digit($value)) {
            throw ItipIdentifierException::couldNotParseItip($this->getCode()->value, $value);
        }

        parent::setValue($value);

        $this->gtin = substr($value, 0, self::GTIN_LENGTH);
        $this->pieceNumber = (int) substr($value, self::GTIN_LENGTH, self::PIECE_LENGTH);
        $this->totalPieces = (int) substr($value, self::GTIN_LENGTH + self::PIECE_LENGTH);

        return $this;
    }

    public function getGtin(): string
    {
        if (!isset($this->gtin)) {
            throw ItipIdentifierException::noItipValue();
        }

        return $this->gtin;
    }

    public function getPieceNumber(): int
    {
        if (!isset($this->pieceNumber)) {
            throw ItipIdentifierException::noItipValue();
        }

        return $this->pieceNumber;
    }

    public function getTotalPieces(): int
    {
        if (!isset($this->totalPieces)) {
            throw ItipIdentifierException::noItipValue();
        }

        return $this->totalPieces;
    }

    public function toArray(): array
    {
        return array_merge(parent::toArray(), [
            'gtin' => $this->getGtin(),
            'pieceNumber' => $this->getPieceNumber(),
            'totalPieces' => $this->getTotalPieces(),
        ]);
    }
}
