<?php

declare(strict_types=1);

namespace Janisvepris\Gs1Decoder\Test\Unit\ApplicationIdentifier;

use DateTime;
use Janisvepris\Gs1Decoder\ApplicationIdentifier\Abstract\DateTimeIdentifier;
use Janisvepris\Gs1Decoder\ApplicationIdentifier\Contract\DateIdentifierInterface;
use Janisvepris\Gs1Decoder\Enum\Gs1ApplicationIdentifier;
use Janisvepris\Gs1Decoder\Exception\Identifier\DateIdentifierException;
use PHPUnit\Framework\TestCase;

/**
 * The delivery date/time AIs (4324, 4325) are N10: YYMMDDHHMM. Unlike the date-only identifiers, the
 * time is given in the data and must not be pushed to the end of the day.
 */
class DateTimeIdentifierTest extends TestCase
{
    public function testIsADateIdentifier(): void
    {
        static::assertInstanceOf(DateIdentifierInterface::class, self::subject());
    }

    public function testLengthIsTen(): void
    {
        static::assertSame(10, self::subject()->getLength());
    }

    public function testDateAndTimeAreBothParsed(): void
    {
        $subject = self::subject();
        $subject->setValue('2508271430');

        static::assertEquals(new DateTime('2025-08-27 14:30:00'), $subject->getValue());
        static::assertSame('2508271430', $subject->getRawValue());
    }

    public function testSecondsAndMicrosecondsAreZeroedRatherThanTakenFromTheCurrentTime(): void
    {
        $subject = self::subject();
        $subject->setValue('2501010000');

        static::assertSame('00', $subject->getValue()->format('s'));
        static::assertSame('000000', $subject->getValue()->format('u'));
        static::assertSame('2025-01-01 00:00:00', $subject->getValue()->format('Y-m-d H:i:s'));
    }

    public function testMidnightEndOfDayIsKeptAsGiven(): void
    {
        $subject = self::subject();
        $subject->setValue('2512312359');

        static::assertSame('2025-12-31 23:59:00', $subject->getValue()->format('Y-m-d H:i:s'));
    }

    public function testThrowOnUnparseableValue(): void
    {
        $subject = self::subject();

        static::expectException(DateIdentifierException::class);

        $subject->setValue('NOTADATE00');
    }

    private static function subject(): DateTimeIdentifier
    {
        return new class extends DateTimeIdentifier {
            protected Gs1ApplicationIdentifier $code = Gs1ApplicationIdentifier::Gtin;
            protected string $englishTitle = 'Test date and time';
        };
    }
}
