<?php

declare(strict_types=1);

namespace Janisvepris\Gs1Decoder\Test\Unit\ApplicationIdentifier;

use Janisvepris\Gs1Decoder\ApplicationIdentifier\Abstract\AssetTypePrefixedIdentifier;
use Janisvepris\Gs1Decoder\ApplicationIdentifier\Contract\ApplicationIdentifierInterface;
use Janisvepris\Gs1Decoder\ApplicationIdentifier\Contract\CertificationReferenceIdentifierInterface;
use Janisvepris\Gs1Decoder\ApplicationIdentifier\Contract\CountryPrefixedIdentifierInterface;
use Janisvepris\Gs1Decoder\ApplicationIdentifier\Contract\CurrencyIdentifierInterface;
use Janisvepris\Gs1Decoder\ApplicationIdentifier\Contract\DateIdentifierInterface;
use Janisvepris\Gs1Decoder\ApplicationIdentifier\Contract\DateRangeIdentifierInterface;
use Janisvepris\Gs1Decoder\ApplicationIdentifier\Contract\DateTimeIdentifierInterface;
use Janisvepris\Gs1Decoder\ApplicationIdentifier\Contract\DecimalIdentifierInterface;
use Janisvepris\Gs1Decoder\ApplicationIdentifier\Contract\ItipIdentifierInterface;
use Janisvepris\Gs1Decoder\ApplicationIdentifier\Contract\LongDateIdentifierInterface;
use Janisvepris\Gs1Decoder\ApplicationIdentifier\Contract\OptionalTimeDateIdentifierInterface;
use Janisvepris\Gs1Decoder\ApplicationIdentifier\Contract\ProductionDateTimeIdentifierInterface;
use Janisvepris\Gs1Decoder\ApplicationIdentifier\Contract\TemperatureIdentifierInterface;
use Janisvepris\Gs1Decoder\ApplicationIdentifier\Contract\VariableLengthIdentifierInterface;
use Janisvepris\Gs1Decoder\Enum\Gs1ApplicationIdentifier;
use Janisvepris\Gs1Decoder\IdentifierMap\IdentifierMap;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

/**
 * Pins the declared shape of every supported application identifier against the GS1 General
 * Specifications, transcribed independently of the identifier classes themselves.
 *
 * EveryIdentifierDecodesTest derives its input from each identifier's own declaration, so it cannot
 * catch a declaration that disagrees with the specification - that is what this test is for.
 */
class IdentifierShapeTest extends TestCase
{
    public function testEveryIdentifierHasAnExpectedShape(): void
    {
        $expected = array_map('strval', array_keys(self::expectedShapes()));
        $actual = array_map(static fn (Gs1ApplicationIdentifier $c) => $c->value, Gs1ApplicationIdentifier::cases());

        sort($expected);
        sort($actual);

        static::assertSame($actual, $expected, 'Every enum case needs a shape expectation, and vice versa');
    }

    #[DataProvider('dpTestIdentifierShape')]
    public function testIdentifierShape(string $code, string $kind, int $length, ?int $maxLength): void
    {
        $identifier = self::identifierFor($code);

        static::assertSame($kind, self::kindOf($identifier), sprintf('AI %s has the wrong kind', $code));

        if ($identifier instanceof VariableLengthIdentifierInterface) {
            static::assertSame($length, $identifier->getMinLength(), sprintf('AI %s has the wrong min length', $code));
            static::assertSame($maxLength, $identifier->getMaxLength(), sprintf('AI %s has the wrong max length', $code));

            return;
        }

        static::assertNull($maxLength, sprintf('AI %s is not variable length', $code));
        static::assertSame($length, $identifier->getLength(), sprintf('AI %s has the wrong length', $code));
    }

    /** @return array<string, array{code: string, kind: string, length: int, maxLength: null|int}> */
    public static function dpTestIdentifierShape(): array
    {
        $cases = [];

        foreach (self::expectedShapes() as $code => [$kind, $length, $maxLength]) {
            $cases['AI '.$code] = [
                'code' => (string) $code,
                'kind' => $kind,
                'length' => $length,
                'maxLength' => $maxLength,
            ];
        }

        return $cases;
    }

    /**
     * GS1 General Specifications, transcribed by hand: code => [kind, length or min length, max length].
     *
     * @return array<int|string, array{0: string, 1: int, 2: null|int}>
     */
    private static function expectedShapes(): array
    {
        $shapes = [
            // identification
            '00' => ['simple', 18, null],
            '01' => ['simple', 14, null],
            '02' => ['simple', 14, null],
            '03' => ['simple', 14, null],
            '10' => ['variable', 1, 20],

            // dates, all N6
            '11' => ['date', 6, null],
            '12' => ['date', 6, null],
            '13' => ['date', 6, null],
            '15' => ['date', 6, null],
            '16' => ['date', 6, null],
            '17' => ['date', 6, null],

            // variants and serials
            '20' => ['simple', 2, null],
            '21' => ['variable', 1, 20],
            '22' => ['variable', 1, 20],
            '235' => ['variable', 1, 28],
            '240' => ['variable', 1, 30],
            '241' => ['variable', 1, 30],
            '242' => ['variable', 1, 6],
            '243' => ['variable', 1, 20],
            '250' => ['variable', 1, 30],
            '251' => ['variable', 1, 30],
            '253' => ['variable', 13, 30],
            '254' => ['variable', 1, 20],
            '255' => ['variable', 13, 25],
            '30' => ['variable', 1, 8],
            '37' => ['variable', 1, 8],
            '390' => ['variable-decimal', 1, 15],
            '391' => ['currency-amount', 4, 18],
            '392' => ['variable-decimal', 1, 15],
            '393' => ['currency-amount', 4, 18],
            '394' => ['decimal', 4, null],
            '395' => ['decimal', 6, null],

            // logistics and references
            '400' => ['variable', 1, 30],
            '401' => ['variable', 1, 30],
            '402' => ['simple', 17, null],
            '403' => ['variable', 1, 30],

            // global location numbers, all N13
            '410' => ['simple', 13, null],
            '411' => ['simple', 13, null],
            '412' => ['simple', 13, null],
            '413' => ['simple', 13, null],
            '414' => ['simple', 13, null],
            '415' => ['simple', 13, null],
            '416' => ['simple', 13, null],
            '417' => ['simple', 13, null],
            '420' => ['variable', 1, 20],
            '421' => ['country-prefixed', 4, 12],

            // countries
            '422' => ['simple', 3, null],
            '423' => ['variable', 3, 15],
            '424' => ['simple', 3, null],
            '425' => ['variable', 3, 15],
            '426' => ['simple', 3, null],
            '427' => ['variable', 1, 3],
            '4300' => ['variable', 1, 35],
            '4301' => ['variable', 1, 35],
            '4302' => ['variable', 1, 70],
            '4303' => ['variable', 1, 70],
            '4304' => ['variable', 1, 70],
            '4305' => ['variable', 1, 70],
            '4306' => ['variable', 1, 70],
            '4307' => ['simple', 2, null],
            '4308' => ['variable', 1, 30],
            '4309' => ['simple', 20, null],
            '4310' => ['variable', 1, 35],
            '4311' => ['variable', 1, 35],
            '4312' => ['variable', 1, 70],
            '4313' => ['variable', 1, 70],
            '4314' => ['variable', 1, 70],
            '4315' => ['variable', 1, 70],
            '4316' => ['variable', 1, 70],
            '4317' => ['simple', 2, null],
            '4318' => ['variable', 1, 20],
            '4319' => ['variable', 1, 30],
            '4320' => ['variable', 1, 35],
            '4321' => ['simple', 1, null],
            '4322' => ['simple', 1, null],
            '4323' => ['simple', 1, null],
            '4324' => ['date-time', 10, null],
            '4325' => ['date-time', 10, null],
            '4326' => ['date', 6, null],
            '4330' => ['temperature', 6, 7],
            '4331' => ['temperature', 6, 7],
            '4332' => ['temperature', 6, 7],
            '4333' => ['temperature', 6, 7],
            '7001' => ['simple', 13, null],
            '7002' => ['variable', 1, 30],
            '7003' => ['date-time', 10, null],
            '7004' => ['variable', 1, 4],
            '7005' => ['variable', 1, 12],
            '7006' => ['date', 6, null],
            '7007' => ['date-range', 6, 12],
            '7008' => ['variable', 1, 3],
            '7009' => ['variable', 1, 10],
            '7010' => ['variable', 1, 2],
            '7011' => ['optional-time-date', 6, 10],
            '7020' => ['variable', 1, 20],
            '7021' => ['variable', 1, 20],
            '7022' => ['variable', 1, 20],
            '7023' => ['variable', 1, 30],
            '7030' => ['country-prefixed', 4, 30],
            '7031' => ['country-prefixed', 4, 30],
            '7032' => ['country-prefixed', 4, 30],
            '7033' => ['country-prefixed', 4, 30],
            '7034' => ['country-prefixed', 4, 30],
            '7035' => ['country-prefixed', 4, 30],
            '7036' => ['country-prefixed', 4, 30],
            '7037' => ['country-prefixed', 4, 30],
            '7038' => ['country-prefixed', 4, 30],
            '7039' => ['country-prefixed', 4, 30],
            '7040' => ['simple', 4, null],
            '710' => ['variable', 1, 20],
            '711' => ['variable', 1, 20],
            '712' => ['variable', 1, 20],
            '713' => ['variable', 1, 20],
            '714' => ['variable', 1, 20],
            '715' => ['variable', 1, 20],
            '716' => ['variable', 1, 20],
            '7230' => ['certification-reference', 3, 30],
            '7231' => ['certification-reference', 3, 30],
            '7232' => ['certification-reference', 3, 30],
            '7233' => ['certification-reference', 3, 30],
            '7234' => ['certification-reference', 3, 30],
            '7235' => ['certification-reference', 3, 30],
            '7236' => ['certification-reference', 3, 30],
            '7237' => ['certification-reference', 3, 30],
            '7238' => ['certification-reference', 3, 30],
            '7239' => ['certification-reference', 3, 30],
            '7240' => ['variable', 1, 20],
            '7241' => ['simple', 2, null],
            '7242' => ['variable', 1, 25],
            '7250' => ['long-date', 8, null],
            '7251' => ['long-date', 12, null],
            '7252' => ['simple', 1, null],
            '7253' => ['variable', 1, 40],
            '7254' => ['variable', 1, 40],
            '7255' => ['variable', 1, 10],
            '7256' => ['variable', 1, 90],
            '7257' => ['variable', 1, 70],
            '7258' => ['variable', 1, 4],
            '7259' => ['variable', 1, 40],
            '8001' => ['simple', 14, null],
            '8002' => ['variable', 1, 20],
            '8003' => ['asset-type-prefixed', 14, 30],
            '8004' => ['variable', 1, 30],
            '8005' => ['simple', 6, null],
            '8006' => ['itip', 18, null],
            '8007' => ['variable', 1, 34],
            '8008' => ['production-date-time', 8, 12],
            '8009' => ['variable', 1, 50],
            '8010' => ['variable', 1, 30],
            '8011' => ['variable', 1, 12],
            '8012' => ['variable', 1, 20],
            '8013' => ['variable', 1, 25],
            '8014' => ['variable', 1, 25],
            '8017' => ['simple', 18, null],
            '8018' => ['simple', 18, null],
            '8019' => ['variable', 1, 10],
            '8020' => ['variable', 1, 25],
            '8026' => ['itip', 18, null],
            '8030' => ['variable', 1, 90],
            '8110' => ['variable', 1, 70],
            '8111' => ['simple', 4, null],
            '8112' => ['variable', 1, 70],
            '8200' => ['variable', 1, 70],
            '90' => ['variable', 1, 30],
            '91' => ['variable', 1, 90],
            '92' => ['variable', 1, 90],
            '93' => ['variable', 1, 90],
            '94' => ['variable', 1, 90],
            '95' => ['variable', 1, 90],
            '96' => ['variable', 1, 90],
            '97' => ['variable', 1, 90],
            '98' => ['variable', 1, 90],
            '99' => ['variable', 1, 90],
        ];

        // every trade and logistics measure is N6 following the decimal point position
        $measures = array_merge(
            range(310, 316),
            range(320, 329),
            range(330, 337),
            range(340, 349),
            range(350, 357),
            range(360, 369),
        );

        foreach ($measures as $code) {
            $shapes[(string) $code] = ['decimal', 6, null];
        }

        return $shapes;
    }

    private static function kindOf(ApplicationIdentifierInterface $identifier): string
    {
        if ($identifier instanceof CertificationReferenceIdentifierInterface) {
            return 'certification-reference';
        }
        if ($identifier instanceof TemperatureIdentifierInterface) {
            return 'temperature';
        }
        if ($identifier instanceof ItipIdentifierInterface) {
            return 'itip';
        }
        if ($identifier instanceof AssetTypePrefixedIdentifier) {
            return 'asset-type-prefixed';
        }
        if ($identifier instanceof CountryPrefixedIdentifierInterface) {
            return 'country-prefixed';
        }
        if ($identifier instanceof CurrencyIdentifierInterface) {
            return 'currency-amount';
        }
        if ($identifier instanceof DecimalIdentifierInterface) {
            return $identifier instanceof VariableLengthIdentifierInterface ? 'variable-decimal' : 'decimal';
        }
        if ($identifier instanceof ProductionDateTimeIdentifierInterface) {
            return 'production-date-time';
        }
        if ($identifier instanceof DateRangeIdentifierInterface) {
            return 'date-range';
        }
        if ($identifier instanceof OptionalTimeDateIdentifierInterface) {
            return 'optional-time-date';
        }
        if ($identifier instanceof LongDateIdentifierInterface) {
            return 'long-date';
        }
        if ($identifier instanceof DateTimeIdentifierInterface) {
            return 'date-time';
        }
        if ($identifier instanceof DateIdentifierInterface) {
            return 'date';
        }
        if ($identifier instanceof VariableLengthIdentifierInterface) {
            return 'variable';
        }

        return 'simple';
    }

    private static function identifierFor(string $code): ApplicationIdentifierInterface
    {
        $identifierCode = Gs1ApplicationIdentifier::tryFrom($code);

        static::assertNotNull($identifierCode, sprintf('AI %s is not a known application identifier', $code));

        $identifierClass = (new IdentifierMap())->getIdentifierClass($identifierCode);

        static::assertNotNull($identifierClass, sprintf('AI %s is not in the default identifier map', $code));

        return new $identifierClass();
    }
}
