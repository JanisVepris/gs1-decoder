<?php

declare(strict_types=1);

namespace Janisvepris\Gs1Decoder\Test\Integration\Decoder;

use Janisvepris\Gs1Decoder\Decoder\Decoder;
use Janisvepris\Gs1Decoder\Enum\Gs1ApplicationIdentifier;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

/**
 * Pins down how the left-to-right scan behaves at its edges: the delimiter, the maximum-length boundary,
 * unrecognised characters and truncated input.
 *
 * These are the behaviours the scan itself produces rather than any single identifier, so they are the ones
 * a change to the scanning strategy can silently alter. Several of them are quirks rather than obviously
 * desirable results - they are recorded here as they are, so that changing them has to be a deliberate act
 * with a failing test rather than an accident.
 */
class DecoderScanBehaviourTest extends TestCase
{
    private const GTIN = '0109521234543215';
    private const GTIN_VALUE = '09521234543215';

    /**
     * @param array<array-key, string> $expected
     */
    #[DataProvider('dpTestScanProducesExpectedIdentifiers')]
    public function testScanProducesExpectedIdentifiers(string $input, string $delimiter, array $expected): void
    {
        $result = (new Decoder())->setDelimiter($delimiter)->decode($input);

        $actual = [];
        foreach ($result->getAllIdentifiers() as $identifier) {
            $value = $identifier->getValue();

            static::assertIsString($value, 'This provider only covers identifiers with string values.');

            $actual[$identifier->getCode()->value] = $value;
        }

        static::assertSame($expected, $actual);
        static::assertSame($input, $result->getRawValue());
    }

    /**
     * @return iterable<string, array{string, string, array<array-key, string>}>
     */
    public static function dpTestScanProducesExpectedIdentifiers(): iterable
    {
        $lot = Gs1ApplicationIdentifier::BatchOrLotNumber->value;
        $gtin = Gs1ApplicationIdentifier::Gtin->value;
        $maxLot = str_repeat('A', 20);

        yield 'a delimiter sitting exactly at the maximum length is consumed' => [
            $lot.$maxLot.'[FNC1]'.self::GTIN,
            '[FNC1]',
            [$lot => $maxLot, $gtin => self::GTIN_VALUE],
        ];

        yield 'a delimiter one character past the maximum length is left in place, stranding what follows' => [
            $lot.str_repeat('A', 21).'[FNC1]'.self::GTIN,
            '[FNC1]',
            [$lot => $maxLot],
        ];

        yield 'a delimiter reached before any value drops the identifier and the scan carries on' => [
            $lot.'[FNC1]'.self::GTIN,
            '[FNC1]',
            [$gtin => self::GTIN_VALUE],
        ];

        yield 'a partial delimiter at the end of the input is read as value' => [
            $lot.'ABC[FNC',
            '[FNC1]',
            [$lot => 'ABC[FNC'],
        ];

        yield 'a single-character delimiter is honoured' => [
            $lot."ABC\x1d".self::GTIN,
            "\x1d",
            [$lot => 'ABC', $gtin => self::GTIN_VALUE],
        ];

        yield 'an empty delimiter matches everywhere and so decodes nothing' => [
            $lot.'ABC123',
            '',
            [],
        ];

        yield 'an empty delimiter decodes nothing even for a fixed-length identifier' => [
            self::GTIN,
            '',
            [],
        ];

        yield 'an unrecognised leading character strands the whole remainder' => [
            'ZZZZ'.self::GTIN,
            '[FNC1]',
            [],
        ];

        yield 'a single unrecognised character is enough to strand the remainder' => [
            'Z'.self::GTIN,
            '[FNC1]',
            [],
        ];

        yield 'input consisting only of a delimiter decodes nothing' => [
            '[FNC1]',
            '[FNC1]',
            [],
        ];

        yield 'a truncated trailing identifier is dropped but earlier ones are kept' => [
            self::GTIN.$lot.'ABC[FNC1]'.$gtin.'123',
            '[FNC1]',
            [$gtin => self::GTIN_VALUE, $lot => 'ABC'],
        ];

        yield 'a repeated identifier code keeps the last occurrence' => [
            self::GTIN.$gtin.'11111111111111',
            '[FNC1]',
            [$gtin => '11111111111111'],
        ];

        yield 'an undelimited variable-length identifier swallows what follows it' => [
            $lot.'ABC'.self::GTIN,
            '[FNC1]',
            [$lot => 'ABC0109521234543215'],
        ];

        yield 'an empty input decodes nothing' => [
            '',
            '[FNC1]',
            [],
        ];
    }

    public function testADecimalIdentifierTruncatedBeforeItsPositionIsDropped(): void
    {
        $input = self::GTIN.Gs1ApplicationIdentifier::NetWeightKg->value;

        $result = (new Decoder())->decode($input);

        static::assertSame(1, $result->getIdentifierCount());
        static::assertTrue($result->hasIdentifier(Gs1ApplicationIdentifier::Gtin));
    }

    public function testAnUnparseableSegmentIsSkippedAndTheScanContinues(): void
    {
        $input = Gs1ApplicationIdentifier::ExpirationDate->value.'999999'.self::GTIN;

        $result = (new Decoder())->decode($input);

        static::assertTrue($result->hasIdentifier(Gs1ApplicationIdentifier::Gtin));
        static::assertSame(
            self::GTIN_VALUE,
            $result->getIdentifier(Gs1ApplicationIdentifier::Gtin)?->getValue(),
        );
    }
}
