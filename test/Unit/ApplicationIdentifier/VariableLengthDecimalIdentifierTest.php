<?php

declare(strict_types=1);

namespace Janisvepris\Gs1Decoder\Test\Unit\ApplicationIdentifier;

use Janisvepris\Gs1Decoder\ApplicationIdentifier\Abstract\VariableLengthDecimalIdentifier;
use Janisvepris\Gs1Decoder\ApplicationIdentifier\Contract\DecimalIdentifierInterface;
use Janisvepris\Gs1Decoder\ApplicationIdentifier\Contract\VariableLengthIdentifierInterface;
use Janisvepris\Gs1Decoder\Enum\Gs1ApplicationIdentifier;
use Janisvepris\Gs1Decoder\Exception\Identifier\DecimalIdentifierException;
use PHPUnit\Framework\TestCase;

/**
 * The amount AIs (390n, 392n) carry a decimal point position *and* a variable length, a combination
 * neither DecimalIdentifier nor VariableLengthIdentifier covers on its own.
 */
class VariableLengthDecimalIdentifierTest extends TestCase
{
    public function testSatisfiesBothContractsSoTheDecoderHandlesItAsDecimalAndVariableLength(): void
    {
        $subject = self::subject(1, 15);

        static::assertInstanceOf(DecimalIdentifierInterface::class, $subject);
        static::assertInstanceOf(VariableLengthIdentifierInterface::class, $subject);
    }

    public function testLengthIsTheMaxLength(): void
    {
        $subject = self::subject(1, 15);

        static::assertSame(1, $subject->getMinLength());
        static::assertSame(15, $subject->getMaxLength());
        static::assertSame(15, $subject->getLength());
    }

    public function testValueIsShiftedByTheDecimalPosition(): void
    {
        $subject = self::subject(1, 15);
        $subject->setDecimalPosition(2);
        $subject->setValue('123456');

        static::assertSame(1234.56, $subject->getValue());
        static::assertSame('123456', $subject->getRawValue());
        static::assertSame(2, $subject->getDecimalPosition());
    }

    public function testValueIsUnshiftedWhenTheDecimalPositionIsZero(): void
    {
        $subject = self::subject(1, 15);
        $subject->setDecimalPosition(0);
        $subject->setValue('000123');

        static::assertSame(123.0, $subject->getValue());
    }

    public function testThrowOnValueWithoutDecimalPosition(): void
    {
        $subject = self::subject(1, 15);

        static::expectException(DecimalIdentifierException::class);

        $subject->setValue('123456');
    }

    public function testThrowOnDecimalPositionWithoutValue(): void
    {
        $subject = self::subject(1, 15);

        static::expectException(DecimalIdentifierException::class);

        $subject->getDecimalPosition();
    }

    public function testToArrayCarriesTheDecimalPosition(): void
    {
        $subject = self::subject(1, 15);
        $subject->setDecimalPosition(3);
        $subject->setValue('123456');

        static::assertSame([
            'code' => '01',
            'value' => 123.456,
            'rawValue' => '123456',
            'englishTitle' => 'Test amount',
            'decimalPosition' => 3,
        ], $subject->toArray());
    }

    private static function subject(int $minLength, int $maxLength): VariableLengthDecimalIdentifier
    {
        return new class($minLength, $maxLength) extends VariableLengthDecimalIdentifier {
            public function __construct(int $minLength, int $maxLength)
            {
                $this->code = Gs1ApplicationIdentifier::Gtin;
                $this->minLength = $minLength;
                $this->maxLength = $maxLength;
                $this->englishTitle = 'Test amount';
            }
        };
    }
}
