<?php

declare(strict_types=1);

namespace Janisvepris\Gs1Decoder\Test\Unit\IdentifierMap;

use Janisvepris\Gs1Decoder\ApplicationIdentifier\Contract\ApplicationIdentifierInterface;
use Janisvepris\Gs1Decoder\ApplicationIdentifier\Gtin;
use Janisvepris\Gs1Decoder\ApplicationIdentifier\ProductionDate;
use Janisvepris\Gs1Decoder\ApplicationIdentifier\SerialNumber;
use Janisvepris\Gs1Decoder\ApplicationIdentifier\Sscc;
use Janisvepris\Gs1Decoder\Enum\Gs1ApplicationIdentifier;
use Janisvepris\Gs1Decoder\Exception\IdentifierMap\DuplicateIdentifierCodeException;
use Janisvepris\Gs1Decoder\IdentifierMap\IdentifierMap;
use Janisvepris\Gs1Decoder\Util\AiFinder;
use PHPUnit\Framework\TestCase;

class IdentifierMapTest extends TestCase
{
    public function testAllIdentifiersAreInDefaultMap(): void
    {
        $identifierClasses = AiFinder::all();

        $subject = new IdentifierMap();

        foreach ($identifierClasses as $identifierClass) {
            /** @var ApplicationIdentifierInterface $identifier */
            $identifier = new $identifierClass();

            static::assertTrue(
                $subject->hasIdentifierClass($identifier->getCode()),
                sprintf('Identifier class "%s" is not in default map', $identifierClass),
            );
        }

        static::assertSame(count($identifierClasses), $subject->getElementCount());
    }

    public function testEveryEnumCaseIsInDefaultMap(): void
    {
        $subject = new IdentifierMap();

        foreach (Gs1ApplicationIdentifier::cases() as $identifierCode) {
            static::assertTrue(
                $subject->hasIdentifierClass($identifierCode),
                sprintf('Identifier code "%s" is not in default map', $identifierCode->value),
            );
        }

        static::assertSame(count(Gs1ApplicationIdentifier::cases()), $subject->getElementCount());
    }

    public function testInitializeWithCustomMap(): void
    {
        $subject = new IdentifierMap([
            Gs1ApplicationIdentifier::Gtin->value => Gtin::class,
        ]);

        static::assertSame(1, $subject->getElementCount());
        static::assertTrue($subject->hasIdentifierClass(Gs1ApplicationIdentifier::Gtin));
    }

    public function testAddIdentifierClass(): void
    {
        $subject = new IdentifierMap([]);

        $subject->addIdentifierClass(Gs1ApplicationIdentifier::ProductionDate, ProductionDate::class);

        static::assertSame(1, $subject->getElementCount());
        static::assertTrue($subject->hasIdentifierClass(Gs1ApplicationIdentifier::ProductionDate));

        $subject->addIdentifierClass(Gs1ApplicationIdentifier::SerialNumber, SerialNumber::class);

        static::assertSame(2, $subject->getElementCount());
        static::assertTrue($subject->hasIdentifierClass(Gs1ApplicationIdentifier::SerialNumber));
    }

    public function testGetIdentifierClass(): void
    {
        $subject = new IdentifierMap([
            Gs1ApplicationIdentifier::ProductionDate->value => ProductionDate::class,
            Gs1ApplicationIdentifier::SerialNumber->value => SerialNumber::class,
        ]);

        $result = $subject->getIdentifierClass(Gs1ApplicationIdentifier::ProductionDate);

        static::assertSame(ProductionDate::class, $result);

        $result = $subject->getIdentifierClass(Gs1ApplicationIdentifier::SerialNumber);

        static::assertSame(SerialNumber::class, $result);
    }

    public function testGetIdentifierClassReturnsNullWhenNotInMap(): void
    {
        $subject = new IdentifierMap([]);

        static::assertNull($subject->getIdentifierClass(Gs1ApplicationIdentifier::Gtin));
    }

    public function testRemoveIdentifierClass(): void
    {
        $subject = new IdentifierMap([
            Gs1ApplicationIdentifier::ProductionDate->value => ProductionDate::class,
            Gs1ApplicationIdentifier::SerialNumber->value => SerialNumber::class,
        ]);

        $subject->removeIdentifierClass(Gs1ApplicationIdentifier::ProductionDate);

        static::assertSame(1, $subject->getElementCount());
        static::assertFalse($subject->hasIdentifierClass(Gs1ApplicationIdentifier::ProductionDate));

        $subject->removeIdentifierClass(Gs1ApplicationIdentifier::SerialNumber);

        static::assertSame(0, $subject->getElementCount());
        static::assertFalse($subject->hasIdentifierClass(Gs1ApplicationIdentifier::SerialNumber));
    }

    public function testHasIdentifierClassMethod(): void
    {
        $subject = new IdentifierMap([
            Gs1ApplicationIdentifier::Gtin->value => Gtin::class,
            Gs1ApplicationIdentifier::ProductionDate->value => ProductionDate::class,
            Gs1ApplicationIdentifier::SerialNumber->value => SerialNumber::class,
        ]);

        static::assertTrue($subject->hasIdentifierClass(Gs1ApplicationIdentifier::Gtin));
        static::assertTrue($subject->hasIdentifierClass(Gs1ApplicationIdentifier::ProductionDate));
        static::assertTrue($subject->hasIdentifierClass(Gs1ApplicationIdentifier::SerialNumber));
        static::assertFalse($subject->hasIdentifierClass(Gs1ApplicationIdentifier::Sscc));
        static::assertFalse($subject->hasIdentifierClass(Gs1ApplicationIdentifier::NetWeightKg));
    }

    public function testGetElementCount(): void
    {
        $subject = new IdentifierMap([
            Gs1ApplicationIdentifier::Gtin->value => Gtin::class,
            Gs1ApplicationIdentifier::ProductionDate->value => ProductionDate::class,
            Gs1ApplicationIdentifier::SerialNumber->value => SerialNumber::class,
        ]);

        static::assertSame(3, $subject->getElementCount());

        $subject->addIdentifierClass(Gs1ApplicationIdentifier::Sscc, Sscc::class);

        static::assertSame(4, $subject->getElementCount());
    }

    public function testThrowOnDuplicateIdentifierCode(): void
    {
        $subject = new IdentifierMap([]);

        static::expectException(DuplicateIdentifierCodeException::class);

        $subject->addIdentifierClass(Gs1ApplicationIdentifier::Gtin, Gtin::class);
        $subject->addIdentifierClass(Gs1ApplicationIdentifier::Gtin, ProductionDate::class);
    }

    public function testMutatingOneDefaultMapDoesNotAffectAnother(): void
    {
        $first = new IdentifierMap();
        $originalCount = $first->getElementCount();

        $first->removeIdentifierClass(Gs1ApplicationIdentifier::Gtin);
        $first->addIdentifierClass(Gs1ApplicationIdentifier::Gtin, ProductionDate::class);

        $second = new IdentifierMap();

        static::assertSame($originalCount, $second->getElementCount());
        static::assertSame(Gtin::class, $second->getIdentifierClass(Gs1ApplicationIdentifier::Gtin));
        static::assertSame(ProductionDate::class, $first->getIdentifierClass(Gs1ApplicationIdentifier::Gtin));
    }

    public function testADefaultMapBuiltAfterAnotherWasMutatedIsStillComplete(): void
    {
        $mutated = new IdentifierMap();
        $mutated->removeIdentifierClass(Gs1ApplicationIdentifier::Sscc);

        $fresh = new IdentifierMap();

        foreach (Gs1ApplicationIdentifier::cases() as $case) {
            static::assertTrue(
                $fresh->hasIdentifierClass($case),
                sprintf('Identifier code "%s" is missing from a freshly constructed default map', $case->value),
            );
        }
    }
}
