<?php

declare(strict_types=1);

namespace Janisvepris\Gs1Decoder\Test\Unit\ApplicationIdentifier;

use Janisvepris\Gs1Decoder\ApplicationIdentifier\Abstract\AssetTypePrefixedIdentifier;
use Janisvepris\Gs1Decoder\ApplicationIdentifier\Contract\PrefixedIdentifierInterface;
use Janisvepris\Gs1Decoder\Enum\Gs1ApplicationIdentifier;
use Janisvepris\Gs1Decoder\Exception\Identifier\PrefixedIdentifierException;
use PHPUnit\Framework\TestCase;

/**
 * AI 8003 is N14+X..16: a fourteen digit asset type followed by an optional serial number. Unlike the
 * other prefixed identifiers the part after the prefix may be absent.
 */
class AssetTypePrefixedIdentifierTest extends TestCase
{
    public function testAssetTypeAndSerial(): void
    {
        $subject = self::subject();
        $subject->setValue('01234567890123SERIAL7');

        static::assertInstanceOf(PrefixedIdentifierInterface::class, $subject);
        static::assertSame('01234567890123', $subject->getAssetType());
        static::assertSame('SERIAL7', $subject->getValue());
        static::assertSame('01234567890123SERIAL7', $subject->getRawValue());
    }

    public function testSerialIsOptional(): void
    {
        $subject = self::subject();
        $subject->setValue('01234567890123');

        static::assertSame('01234567890123', $subject->getAssetType());
        static::assertSame('', $subject->getValue());
    }

    public function testThrowWhenTheAssetTypeIsIncomplete(): void
    {
        $subject = self::subject();

        static::expectException(PrefixedIdentifierException::class);

        $subject->setValue('0123456789012');
    }

    public function testToArrayCarriesTheAssetType(): void
    {
        $subject = self::subject();
        $subject->setValue('01234567890123SERIAL7');

        static::assertSame([
            'code' => '01',
            'value' => 'SERIAL7',
            'rawValue' => '01234567890123SERIAL7',
            'englishTitle' => 'Test asset',
            'assetType' => '01234567890123',
        ], $subject->toArray());
    }

    private static function subject(): AssetTypePrefixedIdentifier
    {
        return new class extends AssetTypePrefixedIdentifier {
            protected Gs1ApplicationIdentifier $code = Gs1ApplicationIdentifier::Gtin;
            protected string $englishTitle = 'Test asset';
        };
    }
}
