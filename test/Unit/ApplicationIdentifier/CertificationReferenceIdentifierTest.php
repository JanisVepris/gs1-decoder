<?php

declare(strict_types=1);

namespace Janisvepris\Gs1Decoder\Test\Unit\ApplicationIdentifier;

use Janisvepris\Gs1Decoder\ApplicationIdentifier\Abstract\CertificationReferenceIdentifier;
use Janisvepris\Gs1Decoder\ApplicationIdentifier\Contract\CertificationReferenceIdentifierInterface;
use Janisvepris\Gs1Decoder\Enum\Gs1ApplicationIdentifier;
use Janisvepris\Gs1Decoder\Exception\Identifier\CertificationReferenceIdentifierException;
use PHPUnit\Framework\TestCase;

/**
 * The certification reference AIs (7230-7239) are X2+X..28: a two character certification scheme
 * identifier followed by the reference issued under that scheme.
 */
class CertificationReferenceIdentifierTest extends TestCase
{
    public function testSchemeIsSplitFromTheReference(): void
    {
        $subject = self::subject();
        $subject->setValue('ECABC123');

        static::assertInstanceOf(CertificationReferenceIdentifierInterface::class, $subject);
        static::assertSame('EC', $subject->getSchemeId());
        static::assertSame('ABC123', $subject->getValue());
        static::assertSame('ECABC123', $subject->getRawValue());
    }

    public function testSingleCharacterReferenceIsAccepted(): void
    {
        $subject = self::subject();
        $subject->setValue('EC7');

        static::assertSame('EC', $subject->getSchemeId());
        static::assertSame('7', $subject->getValue());
    }

    public function testThrowWhenNoReferenceFollowsTheScheme(): void
    {
        $subject = self::subject();

        static::expectException(CertificationReferenceIdentifierException::class);

        $subject->setValue('EC');
    }

    public function testThrowOnSchemeBeforeAValueIsSet(): void
    {
        $subject = self::subject();

        static::expectException(CertificationReferenceIdentifierException::class);

        $subject->getSchemeId();
    }

    public function testToArrayCarriesTheScheme(): void
    {
        $subject = self::subject();
        $subject->setValue('ECABC123');

        static::assertSame([
            'code' => '01',
            'value' => 'ABC123',
            'rawValue' => 'ECABC123',
            'englishTitle' => 'Test certification',
            'schemeId' => 'EC',
        ], $subject->toArray());
    }

    private static function subject(): CertificationReferenceIdentifier
    {
        return new class extends CertificationReferenceIdentifier {
            protected Gs1ApplicationIdentifier $code = Gs1ApplicationIdentifier::Gtin;
            protected string $englishTitle = 'Test certification';
        };
    }
}
