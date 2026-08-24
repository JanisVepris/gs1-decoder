<?php

declare(strict_types=1);

namespace Janisvepris\Gs1Decoder\Test\Unit\ApplicationIdentifier;

use Janisvepris\Gs1Decoder\ApplicationIdentifier\Abstract\ProductionDateTimeIdentifier;
use Janisvepris\Gs1Decoder\ApplicationIdentifier\Contract\ProductionDateTimeIdentifierInterface;
use Janisvepris\Gs1Decoder\Enum\Gs1ApplicationIdentifier;
use Janisvepris\Gs1Decoder\Exception\Identifier\DateIdentifierException;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

/**
 * AI 8008 is N8+N..4: YYMMDDHH, optionally followed by MM and then SS.
 */
class ProductionDateTimeIdentifierTest extends TestCase
{
    #[DataProvider('dpTestProductionDateTime')]
    public function testProductionDateTimeIsParsed(string $input, string $expected): void
    {
        $subject = self::subject();
        $subject->setValue($input);

        static::assertInstanceOf(ProductionDateTimeIdentifierInterface::class, $subject);
        static::assertSame($expected, $subject->getValue()->format('Y-m-d H:i:s'));
        static::assertSame($input, $subject->getRawValue());
    }

    /** @return array<string, array{input: string, expected: string}> */
    public static function dpTestProductionDateTime(): array
    {
        return [
            'Hour only' => ['input' => '25082714', 'expected' => '2025-08-27 14:00:00'],
            'Hour and minute' => ['input' => '2508271430', 'expected' => '2025-08-27 14:30:00'],
            'Hour, minute and second' => ['input' => '250827143059', 'expected' => '2025-08-27 14:30:59'],
            'Midnight' => ['input' => '25082700', 'expected' => '2025-08-27 00:00:00'],
        ];
    }

    public function testLengthRange(): void
    {
        $subject = self::subject();

        static::assertSame(8, $subject->getMinLength());
        static::assertSame(12, $subject->getMaxLength());
    }

    #[DataProvider('dpTestInvalidProductionDateTime')]
    public function testThrowOnMalformedValue(string $input): void
    {
        $subject = self::subject();

        static::expectException(DateIdentifierException::class);

        $subject->setValue($input);
    }

    /** @return array<string, array{input: string}> */
    public static function dpTestInvalidProductionDateTime(): array
    {
        return [
            'Nine digits' => ['input' => '250827143'],
            'Eleven digits' => ['input' => '25082714305'],
            'Too short' => ['input' => '250827'],
            'Non numeric' => ['input' => 'NOTADATE'],
        ];
    }

    private static function subject(): ProductionDateTimeIdentifier
    {
        return new class extends ProductionDateTimeIdentifier {
            protected Gs1ApplicationIdentifier $code = Gs1ApplicationIdentifier::Gtin;
            protected string $englishTitle = 'Test production date and time';
        };
    }
}
