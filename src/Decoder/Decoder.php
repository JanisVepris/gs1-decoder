<?php

declare(strict_types=1);

namespace Janisvepris\Gs1Decoder\Decoder;

use Janisvepris\Gs1Decoder\ApplicationIdentifier\Contract\ApplicationIdentifierInterface;
use Janisvepris\Gs1Decoder\ApplicationIdentifier\Contract\DecimalIdentifierInterface;
use Janisvepris\Gs1Decoder\ApplicationIdentifier\Contract\VariableLengthIdentifierInterface;
use Janisvepris\Gs1Decoder\Barcode\Barcode;
use Janisvepris\Gs1Decoder\Enum\Gs1ApplicationIdentifier;
use Janisvepris\Gs1Decoder\Exception\Decoder\NotEnoughCharactersException;
use Janisvepris\Gs1Decoder\Exception\Gs1DecoderException;
use Janisvepris\Gs1Decoder\IdentifierMap\Contract\IdentifierMapInterface;
use Janisvepris\Gs1Decoder\IdentifierMap\IdentifierMap;

class Decoder
{
    /**
     * The longest application identifier code there is. No candidate longer than this can ever resolve, so
     * the scan stops growing one at this point instead of walking the rest of the barcode.
     *
     * `DecoderTest::testTheLongestIdentifierCodeIsNotLongerThanTheScanLookahead` keeps this honest.
     */
    public const MAX_IDENTIFIER_CODE_LENGTH = 4;

    private IdentifierMapInterface $identifierMap;
    private string $delimiter = '[FNC1]';

    public function __construct(?IdentifierMapInterface $identifierMap = null)
    {
        $this->identifierMap = $identifierMap ?? new IdentifierMap();
    }

    public function decode(string $barcode): Barcode
    {
        $parsedBarcode = new Barcode($barcode);

        $length = strlen($barcode);
        $position = 0;

        while ($position < $length) {
            $identifier = $this->findNextIdentifier($barcode, $position);

            if ($identifier === null) {
                break;
            }

            if ($identifier instanceof DecimalIdentifierInterface) {
                if ($position >= $length) {
                    break;
                }

                $decimalPosition = (int) $barcode[$position];
                ++$position;

                $identifier->setDecimalPosition($decimalPosition);
            }

            try {
                $value = $this->getIdentifierValue($identifier, $barcode, $position);

                if ($value === '') {
                    continue;
                }

                $identifier->setValue($value);

                $parsedBarcode->addIdentifier($identifier);
            } catch (NotEnoughCharactersException) {
                break;
            } catch (Gs1DecoderException) {
                continue;
            }
        }

        return $parsedBarcode;
    }

    public function getIdentifierMap(): IdentifierMapInterface
    {
        return $this->identifierMap;
    }

    public function setIdentifierMap(IdentifierMapInterface $identifierMap): void
    {
        $this->identifierMap = $identifierMap;
    }

    public function getDelimiter(): string
    {
        return $this->delimiter;
    }

    public function setDelimiter(string $delimiter): Decoder
    {
        $this->delimiter = $delimiter;

        return $this;
    }

    /**
     * Resolves the identifier starting at $position, advancing $position past its code.
     *
     * The candidate grows a character at a time and the shortest match wins, so a two-character code shadows
     * every longer code starting with it. A code the map does not hold is not a match, which lets a longer
     * code behind it resolve instead. Nothing matching within the lookahead means the rest of the barcode is
     * unreadable, since the scan has no way to resynchronise.
     */
    private function findNextIdentifier(string $barcode, int &$position): ?ApplicationIdentifierInterface
    {
        $lookahead = min(self::MAX_IDENTIFIER_CODE_LENGTH, strlen($barcode) - $position);

        for ($codeLength = 1; $codeLength <= $lookahead; ++$codeLength) {
            $identifierCode = Gs1ApplicationIdentifier::tryFrom(substr($barcode, $position, $codeLength));

            if ($identifierCode === null) {
                continue;
            }

            $identifierClass = $this->identifierMap->getIdentifierClass($identifierCode);

            if ($identifierClass === null) {
                continue;
            }

            $position += $codeLength;

            return new $identifierClass();
        }

        return null;
    }

    /**
     * Reads the value starting at $position, advancing $position past it and past the delimiter that closed
     * it, if any.
     *
     * A delimiter within the identifier's length closes the value and is consumed; one beyond that length is
     * left where it is, because the identifier's own length has already been reached. An empty delimiter
     * therefore matches immediately and yields an empty value.
     */
    private function getIdentifierValue(
        ApplicationIdentifierInterface $identifier,
        string $barcode,
        int &$position,
    ): string {
        $remaining = strlen($barcode) - $position;

        $requiredLength = $identifier instanceof VariableLengthIdentifierInterface
            ? $identifier->getMinLength()
            : $identifier->getLength();

        if ($remaining < $requiredLength) {
            throw NotEnoughCharactersException::notEnoughCharacters($identifier->getCode()->value);
        }

        $maxLength = $identifier->getLength();
        $delimiterPosition = strpos($barcode, $this->delimiter, $position);

        if ($delimiterPosition !== false && $delimiterPosition - $position <= $maxLength) {
            $value = substr($barcode, $position, $delimiterPosition - $position);

            $position = $delimiterPosition + strlen($this->delimiter);

            return $value;
        }

        $valueLength = min($maxLength, $remaining);

        $value = substr($barcode, $position, $valueLength);

        $position += $valueLength;

        return $value;
    }
}
