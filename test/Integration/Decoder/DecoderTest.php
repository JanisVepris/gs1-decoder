<?php

declare(strict_types=1);

namespace Janisvepris\Gs1Decoder\Test\Integration\Decoder;

use DateTime;
use Janisvepris\Gs1Decoder\ApplicationIdentifier\Abstract\DateIdentifier;
use Janisvepris\Gs1Decoder\ApplicationIdentifier\Contract\CountryPrefixedIdentifierInterface;
use Janisvepris\Gs1Decoder\ApplicationIdentifier\Contract\CurrencyIdentifierInterface;
use Janisvepris\Gs1Decoder\ApplicationIdentifier\Contract\TemperatureIdentifierInterface;
use Janisvepris\Gs1Decoder\Decoder\Decoder;
use Janisvepris\Gs1Decoder\Enum\Gs1ApplicationIdentifier;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

class DecoderTest extends TestCase
{
    public function testNoIdentifiers(): void
    {
        $subject = new Decoder();

        $input = '299000000000000000000';

        $result = $subject->decode($input);

        static::assertSame($input, $result->getRawValue());
        static::assertSame(0, $result->getIdentifierCount());
    }

    public function testSimpleIdentifier(): void
    {
        $subject = new Decoder();

        $gtin = '12345678901234';
        $input = '01'.$gtin;

        $result = $subject->decode($input);

        static::assertSame($input, $result->getRawValue());
        static::assertSame(1, $result->getIdentifierCount());
        static::assertTrue($result->hasIdentifier(Gs1ApplicationIdentifier::Gtin));
    }

    public function testMultipleIdentifiersOfAllTypes(): void
    {
        $subject = new Decoder();

        $gtin = Gs1ApplicationIdentifier::Gtin->value.'12345678901234';
        $netWeight = Gs1ApplicationIdentifier::NetWeightKg->value.'1999999';
        $serialNumber = Gs1ApplicationIdentifier::SerialNumber->value.'13128738[FNC1]';
        $expirationDate = Gs1ApplicationIdentifier::ExpirationDate->value.'210124';

        $input = $gtin.$netWeight.$serialNumber.$expirationDate;

        $result = $subject->decode($input);

        static::assertSame($input, $result->getRawValue());
        static::assertSame(4, $result->getIdentifierCount());

        static::assertTrue($result->hasIdentifier(Gs1ApplicationIdentifier::Gtin));
        $gtinIdentifier = $result->getIdentifier(Gs1ApplicationIdentifier::Gtin);
        static::assertNotNull($gtinIdentifier);
        static::assertSame('12345678901234', $gtinIdentifier->getValue());

        static::assertTrue($result->hasIdentifier(Gs1ApplicationIdentifier::NetWeightKg));
        $netWeightKgIdentifier = $result->getIdentifier(Gs1ApplicationIdentifier::NetWeightKg);
        static::assertNotNull($netWeightKgIdentifier);
        static::assertSame(99999.9, $netWeightKgIdentifier->getValue());

        static::assertTrue($result->hasIdentifier(Gs1ApplicationIdentifier::SerialNumber));
        $serialNumberIdentifier = $result->getIdentifier(Gs1ApplicationIdentifier::SerialNumber);
        static::assertNotNull($serialNumberIdentifier);
        static::assertSame('13128738', $serialNumberIdentifier->getValue());

        static::assertTrue($result->hasIdentifier(Gs1ApplicationIdentifier::ExpirationDate));
        $expirationDateIdentifier = $result->getIdentifier(Gs1ApplicationIdentifier::ExpirationDate);
        static::assertNotNull($expirationDateIdentifier);
        static::assertInstanceOf(DateIdentifier::class, $expirationDateIdentifier);
        static::assertInstanceOf(DateTime::class, $expirationDateIdentifier->getValue());
    }

    #[DataProvider('dpTestVariableLengthIdentifier')]
    public function testVariableLengthIdentifier(string $input, string $expected): void
    {
        $subject = new Decoder();

        $result = $subject->decode($input);

        $serialNumberIdentifier = $result->getIdentifier(Gs1ApplicationIdentifier::SerialNumber);

        static::assertNotNull($serialNumberIdentifier);
        static::assertSame($expected, $serialNumberIdentifier->getValue());
    }

    /** @return array<string, array<string, string>> */
    public static function dpTestVariableLengthIdentifier(): array
    {
        return [
            'Short with delimiter' => [
                'input' => Gs1ApplicationIdentifier::SerialNumber->value.'13128738[FNC1]555555555555555555550[FNC1]',
                'expected' => '13128738',
            ],
            'Short without delimiter' => [
                'input' => Gs1ApplicationIdentifier::SerialNumber->value.'237846',
                'expected' => '237846',
            ],
            'Long with delimiter' => [
                'input' => Gs1ApplicationIdentifier::SerialNumber->value.'11111111111111111111[FNC1]479182749',
                'expected' => '11111111111111111111',
            ],
            'Long without delimiter' => [
                'input' => Gs1ApplicationIdentifier::SerialNumber->value.'11111111111111111111',
                'expected' => '11111111111111111111',
            ],
        ];
    }

    #[DataProvider('dpTestDateIdentifier')]
    public function testDateIdentifier(string $input, DateTime $expected): void
    {
        $subject = new Decoder();

        $result = $subject->decode($input);

        $expirationDateIdentifier = $result->getIdentifier(Gs1ApplicationIdentifier::ExpirationDate);

        static::assertNotNull($expirationDateIdentifier);
        static::assertInstanceOf(DateIdentifier::class, $expirationDateIdentifier);

        static::assertSame($expected->getTimestamp(), $expirationDateIdentifier->getValue()->getTimestamp());
    }

    /** @return array<string, array<string, DateTime|false|string>> */
    public static function dpTestDateIdentifier(): array
    {
        return [
            'Full date 1' => [
                'input' => Gs1ApplicationIdentifier::ExpirationDate->value.'210124',
                'expected' => DateTime::createFromFormat('Y-m-d H:i:s', '2021-01-24 23:59:59'),
            ],
            'Full date 2' => [
                'input' => Gs1ApplicationIdentifier::ExpirationDate->value.'241219',
                'expected' => DateTime::createFromFormat('Y-m-d H:i:s', '2024-12-19 23:59:59'),
            ],
            'End of month date 1' => [
                'input' => Gs1ApplicationIdentifier::ExpirationDate->value.'241200',
                'expected' => DateTime::createFromFormat('Y-m-d H:i:s', '2024-12-31 23:59:59'),
            ],
            'End of month date 2' => [
                'input' => Gs1ApplicationIdentifier::ExpirationDate->value.'210100',
                'expected' => DateTime::createFromFormat('Y-m-d H:i:s', '2021-01-31 23:59:59'),
            ],
        ];
    }

    public function testIdentifierIgnoredWhenNotEnoughCharacters(): void
    {
        $subject = new Decoder();

        $input = Gs1ApplicationIdentifier::GtinTradeItems->value.'98410843114508'
            .Gs1ApplicationIdentifier::BestBeforeDate->value.'250827'
            .Gs1ApplicationIdentifier::NetWeightKg->value.'3007426'
            .Gs1ApplicationIdentifier::Sscc->value.'123';

        $result = $subject->decode($input);

        static::assertSame($input, $result->getRawValue());
        static::assertSame(3, $result->getIdentifierCount());
        static::assertTrue($result->hasIdentifier(Gs1ApplicationIdentifier::GtinTradeItems));
        static::assertTrue($result->hasIdentifier(Gs1ApplicationIdentifier::NetWeightKg));
        static::assertTrue($result->hasIdentifier(Gs1ApplicationIdentifier::BestBeforeDate));
        static::assertFalse($result->hasIdentifier(Gs1ApplicationIdentifier::Sscc));
    }

    public function testDecimalIdentifierIgnoredIfNoDecimalPointPosition(): void
    {
        $subject = new Decoder();

        $input = Gs1ApplicationIdentifier::Gtin->value.'98410843114508'.Gs1ApplicationIdentifier::NetWeightKg->value;

        $result = $subject->decode($input);

        static::assertSame($input, $result->getRawValue());
        static::assertSame(1, $result->getIdentifierCount());
        static::assertTrue($result->hasIdentifier(Gs1ApplicationIdentifier::Gtin));
        static::assertFalse($result->hasIdentifier(Gs1ApplicationIdentifier::NetWeightKg));
    }

    public function testIdentifierIgnoredIfNoValue(): void
    {
        $subject = new Decoder();

        $input = Gs1ApplicationIdentifier::Gtin->value.'98410843114508'.Gs1ApplicationIdentifier::GtinTradeItems->value;

        $result = $subject->decode($input);

        static::assertSame($input, $result->getRawValue());
        static::assertSame(1, $result->getIdentifierCount());
        static::assertTrue($result->hasIdentifier(Gs1ApplicationIdentifier::Gtin));
        static::assertFalse($result->hasIdentifier(Gs1ApplicationIdentifier::GtinTradeItems));
    }

    public function testInvalidDateIsIgnored(): void
    {
        $subject = new Decoder();

        $input = Gs1ApplicationIdentifier::Gtin->value.'98410843114508'
            .Gs1ApplicationIdentifier::BestBeforeDate->value.'SI9DRA'
            .Gs1ApplicationIdentifier::NetWeightKg->value.'3007426';

        $result = $subject->decode($input);

        static::assertSame($input, $result->getRawValue());
        static::assertSame(2, $result->getIdentifierCount());
        static::assertTrue($result->hasIdentifier(Gs1ApplicationIdentifier::Gtin));
        static::assertTrue($result->hasIdentifier(Gs1ApplicationIdentifier::NetWeightKg));
        static::assertFalse($result->hasIdentifier(Gs1ApplicationIdentifier::BestBeforeDate));
    }

    public function testCountryCoveringFullProcessChainIdentifier(): void
    {
        $subject = new Decoder();

        $input = Gs1ApplicationIdentifier::CountryCoveringFullProcessChain->value.'528'
            .Gs1ApplicationIdentifier::Gtin->value.'98410843114508';

        $result = $subject->decode($input);

        static::assertSame($input, $result->getRawValue());
        static::assertSame(2, $result->getIdentifierCount());

        static::assertTrue($result->hasIdentifier(Gs1ApplicationIdentifier::CountryCoveringFullProcessChain));
        $identifier = $result->getIdentifier(Gs1ApplicationIdentifier::CountryCoveringFullProcessChain);
        static::assertNotNull($identifier);
        static::assertSame('528', $identifier->getValue());

        static::assertTrue($result->hasIdentifier(Gs1ApplicationIdentifier::Gtin));
    }

    public function testCountrySubdivisionOfOriginIdentifier(): void
    {
        $subject = new Decoder();

        $input = Gs1ApplicationIdentifier::CountrySubdivisionOfOrigin->value.'CA[FNC1]'
            .Gs1ApplicationIdentifier::Gtin->value.'98410843114508';

        $result = $subject->decode($input);

        static::assertSame($input, $result->getRawValue());
        static::assertSame(2, $result->getIdentifierCount());

        static::assertTrue($result->hasIdentifier(Gs1ApplicationIdentifier::CountrySubdivisionOfOrigin));
        $identifier = $result->getIdentifier(Gs1ApplicationIdentifier::CountrySubdivisionOfOrigin);
        static::assertNotNull($identifier);
        static::assertSame('CA', $identifier->getValue());

        static::assertTrue($result->hasIdentifier(Gs1ApplicationIdentifier::Gtin));
    }

    #[DataProvider('dpTestVariableLengthDecimalIdentifier')]
    public function testVariableLengthDecimalIdentifier(string $input, float $expected, int $count): void
    {
        $subject = new Decoder();

        $result = $subject->decode($input);

        static::assertSame($count, $result->getIdentifierCount());

        $identifier = $result->getIdentifier(Gs1ApplicationIdentifier::AmountPayableLocalCurrency);

        static::assertNotNull($identifier);
        static::assertSame($expected, $identifier->getValue());
    }

    /** @return array<string, array{input: string, expected: float, count: int}> */
    public static function dpTestVariableLengthDecimalIdentifier(): array
    {
        $amount = Gs1ApplicationIdentifier::AmountPayableLocalCurrency->value;

        return [
            'Short with delimiter' => [
                'input' => $amount.'2012345[FNC1]',
                'expected' => 123.45,
                'count' => 1,
            ],
            'Zero decimal position' => [
                'input' => $amount.'0999[FNC1]',
                'expected' => 999.0,
                'count' => 1,
            ],
            'Full max length without delimiter' => [
                'input' => $amount.'4000000000012345',
                'expected' => 1.2345,
                'count' => 1,
            ],
            'Delimited then followed by another identifier' => [
                'input' => $amount.'21234[FNC1]'.Gs1ApplicationIdentifier::Gtin->value.'98410843114508',
                'expected' => 12.34,
                'count' => 2,
            ],
        ];
    }

    #[DataProvider('dpTestCurrencyAmountIdentifier')]
    public function testCurrencyAmountIdentifier(string $input, string $currencyCode, float $expected): void
    {
        $subject = new Decoder();

        $result = $subject->decode($input);

        $identifier = $result->getIdentifier(Gs1ApplicationIdentifier::AmountPayableWithIsoCurrency);

        static::assertNotNull($identifier);
        static::assertInstanceOf(CurrencyIdentifierInterface::class, $identifier);
        static::assertSame($currencyCode, $identifier->getCurrencyCode());
        static::assertSame($expected, $identifier->getValue());
    }

    /** @return array<string, array{input: string, currencyCode: string, expected: float}> */
    public static function dpTestCurrencyAmountIdentifier(): array
    {
        $amount = Gs1ApplicationIdentifier::AmountPayableWithIsoCurrency->value;

        return [
            'Euro with two decimals' => [
                'input' => $amount.'2978123456[FNC1]',
                'currencyCode' => '978',
                'expected' => 1234.56,
            ],
            'US dollars without decimals' => [
                'input' => $amount.'0840000199[FNC1]',
                'currencyCode' => '840',
                'expected' => 199.0,
            ],
            'Leading zero currency code is preserved' => [
                'input' => $amount.'20365[FNC1]'.Gs1ApplicationIdentifier::Gtin->value.'98410843114508',
                'currencyCode' => '036',
                'expected' => 0.05,
            ],
        ];
    }

    public function testCurrencyAmountWithoutAnAmountIsIgnored(): void
    {
        $subject = new Decoder();

        $input = Gs1ApplicationIdentifier::AmountPayableWithIsoCurrency->value.'0978[FNC1]'
            .Gs1ApplicationIdentifier::Gtin->value.'98410843114508';

        $result = $subject->decode($input);

        static::assertFalse($result->hasIdentifier(Gs1ApplicationIdentifier::AmountPayableWithIsoCurrency));
        static::assertTrue($result->hasIdentifier(Gs1ApplicationIdentifier::Gtin));
    }

    #[DataProvider('dpTestTemperatureIdentifier')]
    public function testTemperatureIdentifier(string $input, float $expected, bool $negative): void
    {
        $subject = new Decoder();

        $result = $subject->decode($input);

        $identifier = $result->getIdentifier(Gs1ApplicationIdentifier::MaximumTemperatureCelsius);

        static::assertNotNull($identifier);
        static::assertInstanceOf(TemperatureIdentifierInterface::class, $identifier);
        static::assertSame($expected, $identifier->getValue());
        static::assertSame($negative, $identifier->isNegative());
    }

    /** @return array<string, array{input: string, expected: float, negative: bool}> */
    public static function dpTestTemperatureIdentifier(): array
    {
        $temp = Gs1ApplicationIdentifier::MaximumTemperatureCelsius->value;
        $gtin = Gs1ApplicationIdentifier::Gtin->value.'98410843114508';

        return [
            'Positive, delimited' => [
                'input' => $temp.'000125[FNC1]'.$gtin,
                'expected' => 12.5,
                'negative' => false,
            ],
            'Negative, delimited' => [
                'input' => $temp.'000125-[FNC1]'.$gtin,
                'expected' => -12.5,
                'negative' => true,
            ],
            'Positive, last in the barcode' => [
                'input' => $gtin.$temp.'000200',
                'expected' => 20.0,
                'negative' => false,
            ],
            'Negative, last in the barcode' => [
                'input' => $gtin.$temp.'000200-',
                'expected' => -20.0,
                'negative' => true,
            ],
        ];
    }

    public function testUndelimitedPositiveTemperatureConsumesTheFollowingIdentifier(): void
    {
        $subject = new Decoder();

        // 4330-4333 are variable length, so a positive value must be terminated by the delimiter unless
        // it is last: without one the decoder reads up to the seven character maximum and takes the
        // first digit of the next identifier with it, leaving the rest of the barcode unparseable
        $input = Gs1ApplicationIdentifier::MaximumTemperatureCelsius->value.'000125'
            .Gs1ApplicationIdentifier::Gtin->value.'98410843114508';

        $result = $subject->decode($input);

        static::assertSame(0, $result->getIdentifierCount());
    }

    public function testCountryPrefixedIdentifier(): void
    {
        $subject = new Decoder();

        $input = Gs1ApplicationIdentifier::ShipToPostalCodeWithCountryCode->value.'826NW16XE[FNC1]'
            .Gs1ApplicationIdentifier::Gtin->value.'98410843114508';

        $result = $subject->decode($input);

        static::assertSame(2, $result->getIdentifierCount());

        $identifier = $result->getIdentifier(Gs1ApplicationIdentifier::ShipToPostalCodeWithCountryCode);

        static::assertNotNull($identifier);
        static::assertInstanceOf(CountryPrefixedIdentifierInterface::class, $identifier);
        static::assertSame('826', $identifier->getCountryCode());
        static::assertSame('NW16XE', $identifier->getValue());
    }

    public function testDateTimeIdentifierKeepsTheTimeOfDay(): void
    {
        $subject = new Decoder();

        $input = Gs1ApplicationIdentifier::NotBeforeDeliveryDateTime->value.'2508271430'
            .Gs1ApplicationIdentifier::Gtin->value.'98410843114508';

        $result = $subject->decode($input);

        static::assertSame(2, $result->getIdentifierCount());

        $identifier = $result->getIdentifier(Gs1ApplicationIdentifier::NotBeforeDeliveryDateTime);

        static::assertNotNull($identifier);
        static::assertEquals(new DateTime('2025-08-27 14:30:00'), $identifier->getValue());
    }

    #[DataProvider('dpTestMeasureIdentifier')]
    public function testMeasureIdentifier(string $code, string $englishTitle, float $expected): void
    {
        $identifierCode = Gs1ApplicationIdentifier::tryFrom($code);

        static::assertNotNull($identifierCode, sprintf('AI "%s" is not a known application identifier', $code));

        $subject = new Decoder();

        $result = $subject->decode($code.'1000123');

        static::assertSame(1, $result->getIdentifierCount());

        $identifier = $result->getIdentifier($identifierCode);

        static::assertNotNull($identifier);
        static::assertSame($expected, $identifier->getValue());
        static::assertSame($englishTitle, $identifier->getEnglishTitle());
    }

    /** @return array<string, array{code: string, englishTitle: string, expected: float}> */
    public static function dpTestMeasureIdentifier(): array
    {
        return [
            'AI 311' => [
                'code' => '311',
                'englishTitle' => 'Length or first dimension, metres',
                'expected' => 12.3,
            ],
            'AI 312' => [
                'code' => '312',
                'englishTitle' => 'Width, diameter, or second dimension, metres',
                'expected' => 12.3,
            ],
            'AI 313' => [
                'code' => '313',
                'englishTitle' => 'Depth, thickness, height, or third dimension, metres',
                'expected' => 12.3,
            ],
            'AI 314' => [
                'code' => '314',
                'englishTitle' => 'Area, square metres',
                'expected' => 12.3,
            ],
            'AI 315' => [
                'code' => '315',
                'englishTitle' => 'Net volume, litres',
                'expected' => 12.3,
            ],
            'AI 316' => [
                'code' => '316',
                'englishTitle' => 'Net volume, cubic metres',
                'expected' => 12.3,
            ],
            'AI 321' => [
                'code' => '321',
                'englishTitle' => 'Length or first dimension, inches',
                'expected' => 12.3,
            ],
            'AI 322' => [
                'code' => '322',
                'englishTitle' => 'Length or first dimension, feet',
                'expected' => 12.3,
            ],
            'AI 323' => [
                'code' => '323',
                'englishTitle' => 'Length or first dimension, yards',
                'expected' => 12.3,
            ],
            'AI 324' => [
                'code' => '324',
                'englishTitle' => 'Width, diameter, or second dimension, inches',
                'expected' => 12.3,
            ],
            'AI 325' => [
                'code' => '325',
                'englishTitle' => 'Width, diameter, or second dimension, feet',
                'expected' => 12.3,
            ],
            'AI 326' => [
                'code' => '326',
                'englishTitle' => 'Width, diameter, or second dimension, yards',
                'expected' => 12.3,
            ],
            'AI 327' => [
                'code' => '327',
                'englishTitle' => 'Depth, thickness, height, or third dimension, inches',
                'expected' => 12.3,
            ],
            'AI 328' => [
                'code' => '328',
                'englishTitle' => 'Depth, thickness, height, or third dimension, feet',
                'expected' => 12.3,
            ],
            'AI 329' => [
                'code' => '329',
                'englishTitle' => 'Depth, thickness, height, or third dimension, yards',
                'expected' => 12.3,
            ],
            'AI 331' => [
                'code' => '331',
                'englishTitle' => 'Logistics length or first dimension, metres',
                'expected' => 12.3,
            ],
            'AI 332' => [
                'code' => '332',
                'englishTitle' => 'Logistics width, diameter, or second dimension, metres',
                'expected' => 12.3,
            ],
            'AI 333' => [
                'code' => '333',
                'englishTitle' => 'Logistics depth, thickness, height, or third dimension, metres',
                'expected' => 12.3,
            ],
            'AI 334' => [
                'code' => '334',
                'englishTitle' => 'Logistics area, square metres',
                'expected' => 12.3,
            ],
            'AI 335' => [
                'code' => '335',
                'englishTitle' => 'Logistics volume, litres',
                'expected' => 12.3,
            ],
            'AI 336' => [
                'code' => '336',
                'englishTitle' => 'Logistics volume, cubic metres',
                'expected' => 12.3,
            ],
            'AI 337' => [
                'code' => '337',
                'englishTitle' => 'Logistics kilograms per square metre',
                'expected' => 12.3,
            ],
            'AI 341' => [
                'code' => '341',
                'englishTitle' => 'Logistics length or first dimension, inches',
                'expected' => 12.3,
            ],
            'AI 342' => [
                'code' => '342',
                'englishTitle' => 'Logistics length or first dimension, feet',
                'expected' => 12.3,
            ],
            'AI 343' => [
                'code' => '343',
                'englishTitle' => 'Logistics length or first dimension, yards',
                'expected' => 12.3,
            ],
            'AI 344' => [
                'code' => '344',
                'englishTitle' => 'Logistics width, diameter, or second dimension, inches',
                'expected' => 12.3,
            ],
            'AI 345' => [
                'code' => '345',
                'englishTitle' => 'Logistics width, diameter, or second dimension, feet',
                'expected' => 12.3,
            ],
            'AI 346' => [
                'code' => '346',
                'englishTitle' => 'Logistics width, diameter, or second dimension, yards',
                'expected' => 12.3,
            ],
            'AI 347' => [
                'code' => '347',
                'englishTitle' => 'Logistics depth, thickness, height, or third dimension, inches',
                'expected' => 12.3,
            ],
            'AI 348' => [
                'code' => '348',
                'englishTitle' => 'Logistics depth, thickness, height, or third dimension, feet',
                'expected' => 12.3,
            ],
            'AI 349' => [
                'code' => '349',
                'englishTitle' => 'Logistics depth, thickness, height, or third dimension, yards',
                'expected' => 12.3,
            ],
            'AI 350' => [
                'code' => '350',
                'englishTitle' => 'Area, square inches',
                'expected' => 12.3,
            ],
            'AI 351' => [
                'code' => '351',
                'englishTitle' => 'Area, square feet',
                'expected' => 12.3,
            ],
            'AI 352' => [
                'code' => '352',
                'englishTitle' => 'Area, square yards',
                'expected' => 12.3,
            ],
            'AI 353' => [
                'code' => '353',
                'englishTitle' => 'Logistics area, square inches',
                'expected' => 12.3,
            ],
            'AI 354' => [
                'code' => '354',
                'englishTitle' => 'Logistics area, square feet',
                'expected' => 12.3,
            ],
            'AI 355' => [
                'code' => '355',
                'englishTitle' => 'Logistics area, square yards',
                'expected' => 12.3,
            ],
            'AI 356' => [
                'code' => '356',
                'englishTitle' => 'Net weight, troy ounces',
                'expected' => 12.3,
            ],
            'AI 357' => [
                'code' => '357',
                'englishTitle' => 'Net weight (or volume), ounces',
                'expected' => 12.3,
            ],
            'AI 360' => [
                'code' => '360',
                'englishTitle' => 'Net volume, quarts',
                'expected' => 12.3,
            ],
            'AI 361' => [
                'code' => '361',
                'englishTitle' => 'Net volume, gallons U.S.',
                'expected' => 12.3,
            ],
            'AI 362' => [
                'code' => '362',
                'englishTitle' => 'Logistics volume, quarts',
                'expected' => 12.3,
            ],
            'AI 363' => [
                'code' => '363',
                'englishTitle' => 'Logistics volume, gallons U.S.',
                'expected' => 12.3,
            ],
            'AI 364' => [
                'code' => '364',
                'englishTitle' => 'Net volume, cubic inches',
                'expected' => 12.3,
            ],
            'AI 365' => [
                'code' => '365',
                'englishTitle' => 'Net volume, cubic feet',
                'expected' => 12.3,
            ],
            'AI 366' => [
                'code' => '366',
                'englishTitle' => 'Net volume, cubic yards',
                'expected' => 12.3,
            ],
            'AI 367' => [
                'code' => '367',
                'englishTitle' => 'Logistics volume, cubic inches',
                'expected' => 12.3,
            ],
            'AI 368' => [
                'code' => '368',
                'englishTitle' => 'Logistics volume, cubic feet',
                'expected' => 12.3,
            ],
            'AI 369' => [
                'code' => '369',
                'englishTitle' => 'Logistics volume, cubic yards',
                'expected' => 12.3,
            ],
        ];
    }

    /**
     * The scan stops growing a candidate identifier code at Decoder::MAX_IDENTIFIER_CODE_LENGTH characters.
     * A longer code added to the enum would therefore never be found, so the constant has to keep up.
     */
    public function testTheLongestIdentifierCodeIsNotLongerThanTheScanLookahead(): void
    {
        $longest = 0;

        foreach (Gs1ApplicationIdentifier::cases() as $case) {
            $longest = max($longest, strlen($case->value));
        }

        static::assertSame(
            Decoder::MAX_IDENTIFIER_CODE_LENGTH,
            $longest,
            sprintf(
                'The longest identifier code is %d characters but the scan only looks %d ahead.',
                $longest,
                Decoder::MAX_IDENTIFIER_CODE_LENGTH,
            ),
        );
    }
}
