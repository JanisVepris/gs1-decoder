<?php

declare(strict_types=1);

namespace Janisvepris\Gs1Decoder\Test\Unit\ApplicationIdentifier;

use Janisvepris\Gs1Decoder\ApplicationIdentifier\Abstract\CountryPrefixedIdentifier;
use Janisvepris\Gs1Decoder\ApplicationIdentifier\Contract\CountryPrefixedIdentifierInterface;
use Janisvepris\Gs1Decoder\ApplicationIdentifier\Contract\VariableLengthIdentifierInterface;
use Janisvepris\Gs1Decoder\Enum\Gs1ApplicationIdentifier;
use Janisvepris\Gs1Decoder\Exception\Identifier\CountryPrefixedIdentifierException;
use PHPUnit\Framework\TestCase;

/**
 * AI 421 is N3+X..9: a three digit ISO 3166 country code followed by the postal code.
 */
class CountryPrefixedIdentifierTest extends TestCase
{
    public function testSatisfiesTheVariableLengthContract(): void
    {
        $subject = self::subject();

        static::assertInstanceOf(VariableLengthIdentifierInterface::class, $subject);
        static::assertInstanceOf(CountryPrefixedIdentifierInterface::class, $subject);
    }

    public function testCountryCodeIsSplitFromTheValue(): void
    {
        $subject = self::subject();
        $subject->setValue('826SW1A1AA');

        static::assertSame('826', $subject->getCountryCode());
        static::assertSame('SW1A1AA', $subject->getValue());
        static::assertSame('826SW1A1AA', $subject->getRawValue());
    }

    public function testSingleCharacterValueIsAccepted(): void
    {
        $subject = self::subject();
        $subject->setValue('8401');

        static::assertSame('840', $subject->getCountryCode());
        static::assertSame('1', $subject->getValue());
    }

    public function testLeadingZeroCountryCodeIsPreserved(): void
    {
        $subject = self::subject();
        $subject->setValue('0361234');

        static::assertSame('036', $subject->getCountryCode());
        static::assertSame('1234', $subject->getValue());
    }

    public function testThrowWhenNoValueFollowsTheCountryCode(): void
    {
        $subject = self::subject();

        static::expectException(CountryPrefixedIdentifierException::class);

        $subject->setValue('826');
    }

    public function testThrowOnCountryCodeBeforeAValueIsSet(): void
    {
        $subject = self::subject();

        static::expectException(CountryPrefixedIdentifierException::class);

        $subject->getCountryCode();
    }

    public function testToArrayCarriesTheCountryCode(): void
    {
        $subject = self::subject();
        $subject->setValue('826SW1A1AA');

        static::assertSame([
            'code' => '01',
            'value' => 'SW1A1AA',
            'rawValue' => '826SW1A1AA',
            'englishTitle' => 'Test postal code',
            'countryCode' => '826',
        ], $subject->toArray());
    }

    private static function subject(): CountryPrefixedIdentifier
    {
        return new class extends CountryPrefixedIdentifier {
            protected Gs1ApplicationIdentifier $code = Gs1ApplicationIdentifier::Gtin;
            protected int $minLength = 4;
            protected int $maxLength = 12;
            protected string $englishTitle = 'Test postal code';
        };
    }
}
