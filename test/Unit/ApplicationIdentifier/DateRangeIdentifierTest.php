<?php

declare(strict_types=1);

namespace Janisvepris\Gs1Decoder\Test\Unit\ApplicationIdentifier;

use Janisvepris\Gs1Decoder\ApplicationIdentifier\Abstract\DateRangeIdentifier;
use Janisvepris\Gs1Decoder\ApplicationIdentifier\Contract\DateRangeIdentifierInterface;
use Janisvepris\Gs1Decoder\Enum\Gs1ApplicationIdentifier;
use Janisvepris\Gs1Decoder\Exception\Identifier\DateIdentifierException;
use PHPUnit\Framework\TestCase;

/**
 * AI 7007 is N6..12: a start date, optionally followed by an end date, both YYMMDD.
 */
class DateRangeIdentifierTest extends TestCase
{
    public function testStartDateOnly(): void
    {
        $subject = self::subject();
        $subject->setValue('250827');

        static::assertInstanceOf(DateRangeIdentifierInterface::class, $subject);
        static::assertSame('2025-08-27 00:00:00.000000', $subject->getValue()->format('Y-m-d H:i:s.u'));
        static::assertNull($subject->getEndDate());
        static::assertSame('250827', $subject->getRawValue());
    }

    public function testStartAndEndDate(): void
    {
        $subject = self::subject();
        $subject->setValue('250827250903');

        static::assertSame('2025-08-27 00:00:00.000000', $subject->getValue()->format('Y-m-d H:i:s.u'));

        $end = $subject->getEndDate();

        static::assertNotNull($end);
        static::assertSame('2025-09-03 23:59:59.999999', $end->format('Y-m-d H:i:s.u'));
    }

    public function testRangeSpansTheWholeOfBothDays(): void
    {
        $subject = self::subject();
        $subject->setValue('250827250827');

        $end = $subject->getEndDate();

        static::assertNotNull($end);
        static::assertSame('2025-08-27 00:00:00', $subject->getValue()->format('Y-m-d H:i:s'));
        static::assertSame('2025-08-27 23:59:59', $end->format('Y-m-d H:i:s'));
    }

    public function testLengthRange(): void
    {
        $subject = self::subject();

        static::assertSame(6, $subject->getMinLength());
        static::assertSame(12, $subject->getMaxLength());
    }

    public function testThrowOnLengthThatIsNeitherOneNorTwoDates(): void
    {
        $subject = self::subject();

        static::expectException(DateIdentifierException::class);

        $subject->setValue('25082725');
    }

    public function testThrowOnUnparseableStartDate(): void
    {
        $subject = self::subject();

        static::expectException(DateIdentifierException::class);

        $subject->setValue('NOTADT');
    }

    private static function subject(): DateRangeIdentifier
    {
        return new class extends DateRangeIdentifier {
            protected Gs1ApplicationIdentifier $code = Gs1ApplicationIdentifier::Gtin;
            protected string $englishTitle = 'Test date range';
        };
    }
}
