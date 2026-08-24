<?php

declare(strict_types=1);

namespace Janisvepris\Gs1Decoder\Test\Unit\ApplicationIdentifier;

use Janisvepris\Gs1Decoder\ApplicationIdentifier\Abstract\ItipIdentifier;
use Janisvepris\Gs1Decoder\ApplicationIdentifier\Contract\ItipIdentifierInterface;
use Janisvepris\Gs1Decoder\Enum\Gs1ApplicationIdentifier;
use Janisvepris\Gs1Decoder\Exception\Identifier\ItipIdentifierException;
use PHPUnit\Framework\TestCase;

/**
 * The ITIP AIs (8006, 8026) are N14+N2+N2: a GTIN, the piece number, and the total number of pieces.
 */
class ItipIdentifierTest extends TestCase
{
    public function testComponentsAreSplitOut(): void
    {
        $subject = self::subject();
        $subject->setValue('984108431145080203');

        static::assertInstanceOf(ItipIdentifierInterface::class, $subject);
        static::assertSame('98410843114508', $subject->getGtin());
        static::assertSame(2, $subject->getPieceNumber());
        static::assertSame(3, $subject->getTotalPieces());
        static::assertSame('984108431145080203', $subject->getValue());
    }

    public function testLeadingZeroPieceNumbersBecomeIntegers(): void
    {
        $subject = self::subject();
        $subject->setValue('984108431145080112');

        static::assertSame(1, $subject->getPieceNumber());
        static::assertSame(12, $subject->getTotalPieces());
    }

    public function testLengthIsEighteen(): void
    {
        static::assertSame(18, self::subject()->getLength());
    }

    public function testThrowOnNonNumericField(): void
    {
        $subject = self::subject();

        static::expectException(ItipIdentifierException::class);

        $subject->setValue('98410843114508ABCD');
    }

    public function testThrowOnWrongLength(): void
    {
        $subject = self::subject();

        static::expectException(ItipIdentifierException::class);

        $subject->setValue('9841084311450802');
    }

    public function testThrowOnComponentsBeforeAValueIsSet(): void
    {
        $subject = self::subject();

        static::expectException(ItipIdentifierException::class);

        $subject->getGtin();
    }

    public function testToArrayCarriesTheComponents(): void
    {
        $subject = self::subject();
        $subject->setValue('984108431145080203');

        static::assertSame([
            'code' => '01',
            'value' => '984108431145080203',
            'rawValue' => '984108431145080203',
            'englishTitle' => 'Test ITIP',
            'gtin' => '98410843114508',
            'pieceNumber' => 2,
            'totalPieces' => 3,
        ], $subject->toArray());
    }

    private static function subject(): ItipIdentifier
    {
        return new class extends ItipIdentifier {
            protected Gs1ApplicationIdentifier $code = Gs1ApplicationIdentifier::Gtin;
            protected string $englishTitle = 'Test ITIP';
        };
    }
}
