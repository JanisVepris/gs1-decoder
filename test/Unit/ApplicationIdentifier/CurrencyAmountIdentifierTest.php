<?php

declare(strict_types=1);

namespace Janisvepris\Gs1Decoder\Test\Unit\ApplicationIdentifier;

use Janisvepris\Gs1Decoder\ApplicationIdentifier\Abstract\CurrencyAmountIdentifier;
use Janisvepris\Gs1Decoder\ApplicationIdentifier\Contract\CurrencyIdentifierInterface;
use Janisvepris\Gs1Decoder\ApplicationIdentifier\Contract\DecimalIdentifierInterface;
use Janisvepris\Gs1Decoder\ApplicationIdentifier\Contract\VariableLengthIdentifierInterface;
use Janisvepris\Gs1Decoder\Enum\Gs1ApplicationIdentifier;
use Janisvepris\Gs1Decoder\Exception\Identifier\CurrencyIdentifierException;
use PHPUnit\Framework\TestCase;

/**
 * The amount-with-currency AIs (391n, 393n) are N3+N..15: a three digit ISO 4217 currency code followed
 * by the amount, where the decimal point position applies to the amount alone.
 */
class CurrencyAmountIdentifierTest extends TestCase
{
    public function testSatisfiesTheDecimalAndVariableLengthContracts(): void
    {
        $subject = self::subject();

        static::assertInstanceOf(DecimalIdentifierInterface::class, $subject);
        static::assertInstanceOf(VariableLengthIdentifierInterface::class, $subject);
        static::assertInstanceOf(CurrencyIdentifierInterface::class, $subject);
    }

    public function testCurrencyCodeIsSplitFromTheAmount(): void
    {
        $subject = self::subject();
        $subject->setDecimalPosition(2);
        $subject->setValue('978123456');

        static::assertSame('978', $subject->getCurrencyCode());
        static::assertSame(1234.56, $subject->getValue());
    }

    public function testRawValueKeepsTheWholeField(): void
    {
        $subject = self::subject();
        $subject->setDecimalPosition(2);
        $subject->setValue('978123456');

        static::assertSame('978123456', $subject->getRawValue());
    }

    public function testSingleDigitAmountIsAccepted(): void
    {
        $subject = self::subject();
        $subject->setDecimalPosition(0);
        $subject->setValue('8267');

        static::assertSame('826', $subject->getCurrencyCode());
        static::assertSame(7.0, $subject->getValue());
    }

    public function testThrowWhenTheFieldCarriesNoAmount(): void
    {
        $subject = self::subject();
        $subject->setDecimalPosition(0);

        static::expectException(CurrencyIdentifierException::class);

        $subject->setValue('978');
    }

    public function testThrowOnCurrencyCodeBeforeAValueIsSet(): void
    {
        $subject = self::subject();

        static::expectException(CurrencyIdentifierException::class);

        $subject->getCurrencyCode();
    }

    public function testToArrayCarriesTheCurrencyCode(): void
    {
        $subject = self::subject();
        $subject->setDecimalPosition(2);
        $subject->setValue('978123456');

        static::assertSame([
            'code' => '01',
            'value' => 1234.56,
            'rawValue' => '978123456',
            'englishTitle' => 'Test amount',
            'decimalPosition' => 2,
            'currencyCode' => '978',
        ], $subject->toArray());
    }

    private static function subject(): CurrencyAmountIdentifier
    {
        return new class extends CurrencyAmountIdentifier {
            protected Gs1ApplicationIdentifier $code = Gs1ApplicationIdentifier::Gtin;
            protected int $minLength = 4;
            protected int $maxLength = 18;
            protected string $englishTitle = 'Test amount';
        };
    }
}
