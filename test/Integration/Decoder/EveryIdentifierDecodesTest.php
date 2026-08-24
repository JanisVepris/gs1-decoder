<?php

declare(strict_types=1);

namespace Janisvepris\Gs1Decoder\Test\Integration\Decoder;

use DateTime;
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
use Janisvepris\Gs1Decoder\Decoder\Decoder;
use Janisvepris\Gs1Decoder\Enum\Gs1ApplicationIdentifier;
use Janisvepris\Gs1Decoder\IdentifierMap\IdentifierMap;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

/**
 * Every supported application identifier must decode on its own and consume exactly the characters it
 * declares - no more, no less. A trailing sentinel identifier is appended to prove the exact consumption:
 * if the identifier under test were to over- or under-consume, the sentinel would not decode.
 *
 * The provider is driven off the enum, so a newly added identifier is covered here automatically.
 */
class EveryIdentifierDecodesTest extends TestCase
{
    private const DECIMAL_POSITION = 1;
    private const DATE_INPUT = '250827';
    private const DATE_EXPECTED = '2025-08-27 23:59:59.999999';
    private const DATE_TIME_INPUT = '2508271430';
    private const DATE_TIME_EXPECTED = '2025-08-27 14:30:00.000000';
    private const COUNTRY_CODE = '826';
    private const CURRENCY_CODE = '978';

    #[DataProvider('dpTestIdentifierDecodes')]
    public function testIdentifierDecodes(Gs1ApplicationIdentifier $identifierCode): void
    {
        $identifier = self::identifierFor($identifierCode);
        [$payload, $expected] = self::payloadFor($identifier);

        $sentinel = $identifierCode === Gs1ApplicationIdentifier::Gtin
            ? Gs1ApplicationIdentifier::Sscc
            : Gs1ApplicationIdentifier::Gtin;
        $sentinelValue = str_repeat('4', self::identifierFor($sentinel)->getLength());

        $input = $identifierCode->value.$payload.$sentinel->value.$sentinelValue;

        $result = (new Decoder())->decode($input);

        static::assertSame(
            2,
            $result->getIdentifierCount(),
            sprintf(
                'AI %s did not decode alongside the trailing AI %s from input "%s"',
                $identifierCode->value,
                $sentinel->value,
                $input,
            ),
        );

        $decoded = $result->getIdentifier($identifierCode);

        static::assertNotNull($decoded);
        static::assertSame($identifierCode, $decoded->getCode());
        static::assertNotSame('', $decoded->getEnglishTitle());

        if ($expected instanceof DateTime) {
            static::assertEquals($expected, $decoded->getValue());
        } else {
            static::assertSame($expected, $decoded->getValue());
        }

        $trailing = $result->getIdentifier($sentinel);

        static::assertNotNull($trailing);
        static::assertSame($sentinelValue, $trailing->getValue());
    }

    /** @return array<string, array{identifierCode: Gs1ApplicationIdentifier}> */
    public static function dpTestIdentifierDecodes(): array
    {
        $cases = [];

        foreach (Gs1ApplicationIdentifier::cases() as $identifierCode) {
            $cases['AI '.$identifierCode->value] = ['identifierCode' => $identifierCode];
        }

        return $cases;
    }

    private static function identifierFor(Gs1ApplicationIdentifier $identifierCode): ApplicationIdentifierInterface
    {
        $identifierClass = (new IdentifierMap())->getIdentifierClass($identifierCode);

        static::assertNotNull(
            $identifierClass,
            sprintf('AI %s is not in the default identifier map', $identifierCode->value),
        );

        return new $identifierClass();
    }

    /**
     * Builds the payload that follows the identifier code, together with the value it must decode to.
     *
     * @return array{0: string, 1: DateTime|float|string}
     */
    private static function payloadFor(ApplicationIdentifierInterface $identifier): array
    {
        // the shapes that carry a fixed prefix inside the field, or a longer date format, have to come
        // first: they also satisfy the decimal, variable length and date contracts checked below
        if ($identifier instanceof CertificationReferenceIdentifierInterface) {
            return ['EC7777[FNC1]', '7777'];
        }

        if ($identifier instanceof TemperatureIdentifierInterface) {
            return ['000123[FNC1]', 12.3];
        }

        if ($identifier instanceof ItipIdentifierInterface) {
            return ['984108431145080203', '984108431145080203'];
        }

        if ($identifier instanceof AssetTypePrefixedIdentifier) {
            return ['01234567890123SERIAL[FNC1]', 'SERIAL'];
        }

        if ($identifier instanceof CountryPrefixedIdentifierInterface) {
            $length = $identifier->getMinLength() - strlen(self::COUNTRY_CODE);
            $value = str_repeat('7', $length > 0 ? $length : 1);

            return [self::COUNTRY_CODE.$value.'[FNC1]', $value];
        }

        if ($identifier instanceof CurrencyIdentifierInterface) {
            return [
                self::DECIMAL_POSITION.self::CURRENCY_CODE.'000123[FNC1]',
                123 / (10 ** self::DECIMAL_POSITION),
            ];
        }

        if ($identifier instanceof ProductionDateTimeIdentifierInterface) {
            $expected = DateTime::createFromFormat('Y-m-d H:i:s.u', '2025-08-27 14:30:59.000000');

            static::assertInstanceOf(DateTime::class, $expected);

            return ['250827143059', $expected];
        }

        if ($identifier instanceof DateRangeIdentifierInterface) {
            $expected = DateTime::createFromFormat('Y-m-d H:i:s.u', '2025-08-27 00:00:00.000000');

            static::assertInstanceOf(DateTime::class, $expected);

            return ['250827[FNC1]', $expected];
        }

        if ($identifier instanceof OptionalTimeDateIdentifierInterface) {
            $expected = DateTime::createFromFormat('Y-m-d H:i:s.u', self::DATE_EXPECTED);

            static::assertInstanceOf(DateTime::class, $expected);

            return [self::DATE_INPUT.'[FNC1]', $expected];
        }

        if ($identifier instanceof LongDateIdentifierInterface) {
            $input = $identifier->getLength() === 8 ? '20250827' : '202508271430';
            $expected = DateTime::createFromFormat(
                'Y-m-d H:i:s.u',
                $identifier->getLength() === 8 ? '2025-08-27 00:00:00.000000' : '2025-08-27 14:30:00.000000',
            );

            static::assertInstanceOf(DateTime::class, $expected);

            return [$input, $expected];
        }

        if ($identifier instanceof DateTimeIdentifierInterface) {
            $expected = DateTime::createFromFormat('Y-m-d H:i:s.u', self::DATE_TIME_EXPECTED);

            static::assertInstanceOf(DateTime::class, $expected);

            return [self::DATE_TIME_INPUT, $expected];
        }

        if ($identifier instanceof DecimalIdentifierInterface) {
            $digits = str_pad('123', $identifier->getLength(), '0', STR_PAD_LEFT);

            return [
                self::DECIMAL_POSITION.$digits,
                123 / (10 ** self::DECIMAL_POSITION),
            ];
        }

        if ($identifier instanceof DateIdentifierInterface) {
            $expected = DateTime::createFromFormat('Y-m-d H:i:s.u', self::DATE_EXPECTED);

            static::assertInstanceOf(DateTime::class, $expected);

            return [self::DATE_INPUT, $expected];
        }

        if ($identifier instanceof VariableLengthIdentifierInterface) {
            $value = str_repeat('7', $identifier->getMinLength());

            return [$value.'[FNC1]', $value];
        }

        $value = str_repeat('5', $identifier->getLength());

        return [$value, $value];
    }
}
