<?php

declare(strict_types=1);

namespace Janisvepris\Gs1Decoder\Test\Unit\ApplicationIdentifier;

use Janisvepris\Gs1Decoder\ApplicationIdentifier\Abstract\OptionalTimeDateIdentifier;
use Janisvepris\Gs1Decoder\ApplicationIdentifier\Contract\OptionalTimeDateIdentifierInterface;
use Janisvepris\Gs1Decoder\Enum\Gs1ApplicationIdentifier;
use Janisvepris\Gs1Decoder\Exception\Identifier\DateIdentifierException;
use PHPUnit\Framework\TestCase;

/**
 * AI 7011 is N6..10: YYMMDD, optionally followed by HHMM.
 */
class OptionalTimeDateIdentifierTest extends TestCase
{
    public function testDateOnlyRunsToTheEndOfTheDay(): void
    {
        $subject = self::subject();
        $subject->setValue('250827');

        static::assertInstanceOf(OptionalTimeDateIdentifierInterface::class, $subject);
        static::assertSame('2025-08-27 23:59:59.999999', $subject->getValue()->format('Y-m-d H:i:s.u'));
        static::assertFalse($subject->hasTime());
    }

    public function testTimeIsKeptWhenGiven(): void
    {
        $subject = self::subject();
        $subject->setValue('2508271430');

        static::assertSame('2025-08-27 14:30:00.000000', $subject->getValue()->format('Y-m-d H:i:s.u'));
        static::assertTrue($subject->hasTime());
    }

    public function testLengthRange(): void
    {
        $subject = self::subject();

        static::assertSame(6, $subject->getMinLength());
        static::assertSame(10, $subject->getMaxLength());
    }

    public function testThrowOnLengthThatIsNeitherDateNorDateAndTime(): void
    {
        $subject = self::subject();

        static::expectException(DateIdentifierException::class);

        $subject->setValue('25082714');
    }

    public function testThrowOnUnparseableValue(): void
    {
        $subject = self::subject();

        static::expectException(DateIdentifierException::class);

        $subject->setValue('NOTADT');
    }

    private static function subject(): OptionalTimeDateIdentifier
    {
        return new class extends OptionalTimeDateIdentifier {
            protected Gs1ApplicationIdentifier $code = Gs1ApplicationIdentifier::Gtin;
            protected string $englishTitle = 'Test optional time date';
        };
    }
}
