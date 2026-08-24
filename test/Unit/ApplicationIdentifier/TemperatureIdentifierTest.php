<?php

declare(strict_types=1);

namespace Janisvepris\Gs1Decoder\Test\Unit\ApplicationIdentifier;

use Janisvepris\Gs1Decoder\ApplicationIdentifier\Abstract\TemperatureIdentifier;
use Janisvepris\Gs1Decoder\ApplicationIdentifier\Contract\TemperatureIdentifierInterface;
use Janisvepris\Gs1Decoder\ApplicationIdentifier\Contract\VariableLengthIdentifierInterface;
use Janisvepris\Gs1Decoder\Enum\Gs1ApplicationIdentifier;
use Janisvepris\Gs1Decoder\Exception\Identifier\TemperatureIdentifierException;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

/**
 * The temperature AIs (4330-4333) are N6+X1: six digits carrying the temperature with one implied
 * decimal place, followed by an optional '-' marking a negative value.
 */
class TemperatureIdentifierTest extends TestCase
{
    public function testSatisfiesTheVariableLengthContract(): void
    {
        $subject = self::subject();

        static::assertInstanceOf(VariableLengthIdentifierInterface::class, $subject);
        static::assertInstanceOf(TemperatureIdentifierInterface::class, $subject);
        static::assertSame(6, $subject->getMinLength());
        static::assertSame(7, $subject->getMaxLength());
    }

    #[DataProvider('dpTestTemperature')]
    public function testTemperatureIsParsed(string $input, float $expected, bool $negative): void
    {
        $subject = self::subject();
        $subject->setValue($input);

        static::assertSame($expected, $subject->getValue());
        static::assertSame($negative, $subject->isNegative());
        static::assertSame($input, $subject->getRawValue());
    }

    /** @return array<string, array{input: string, expected: float, negative: bool}> */
    public static function dpTestTemperature(): array
    {
        return [
            'Positive with one decimal' => ['input' => '000125', 'expected' => 12.5, 'negative' => false],
            'Negative with one decimal' => ['input' => '000125-', 'expected' => -12.5, 'negative' => true],
            'Zero' => ['input' => '000000', 'expected' => 0.0, 'negative' => false],
            'Negative zero stays zero' => ['input' => '000000-', 'expected' => -0.0, 'negative' => true],
            'Large positive' => ['input' => '999999', 'expected' => 99999.9, 'negative' => false],
            'Whole number' => ['input' => '000200', 'expected' => 20.0, 'negative' => false],
        ];
    }

    #[DataProvider('dpTestInvalidTemperature')]
    public function testThrowOnMalformedTemperature(string $input): void
    {
        $subject = self::subject();

        static::expectException(TemperatureIdentifierException::class);

        $subject->setValue($input);
    }

    /** @return array<string, array{input: string}> */
    public static function dpTestInvalidTemperature(): array
    {
        return [
            'Too few digits' => ['input' => '00012'],
            'Non numeric' => ['input' => 'ABCDEF'],
            'Trailing character that is not a minus' => ['input' => '000125+'],
            'Only a sign' => ['input' => '-'],
        ];
    }

    public function testThrowOnNegativeFlagBeforeAValueIsSet(): void
    {
        $subject = self::subject();

        static::expectException(TemperatureIdentifierException::class);

        $subject->isNegative();
    }

    public function testToArrayCarriesTheNegativeFlag(): void
    {
        $subject = self::subject();
        $subject->setValue('000125-');

        static::assertSame([
            'code' => '01',
            'value' => -12.5,
            'rawValue' => '000125-',
            'englishTitle' => 'Test temperature',
            'negative' => true,
        ], $subject->toArray());
    }

    private static function subject(): TemperatureIdentifier
    {
        return new class extends TemperatureIdentifier {
            protected Gs1ApplicationIdentifier $code = Gs1ApplicationIdentifier::Gtin;
            protected string $englishTitle = 'Test temperature';
        };
    }
}
