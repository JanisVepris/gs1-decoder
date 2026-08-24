<?php

declare(strict_types=1);

namespace Janisvepris\Gs1Decoder\Test\Unit\ApplicationIdentifier;

use DateTime;
use Janisvepris\Gs1Decoder\ApplicationIdentifier\Abstract\LongDateIdentifier;
use Janisvepris\Gs1Decoder\ApplicationIdentifier\Contract\LongDateIdentifierInterface;
use Janisvepris\Gs1Decoder\Enum\Gs1ApplicationIdentifier;
use Janisvepris\Gs1Decoder\Exception\Identifier\DateIdentifierException;
use PHPUnit\Framework\TestCase;

/**
 * The person date AIs (7250 YYYYMMDD, 7251 YYYYMMDDHHMM) carry a four digit year, unlike every other
 * date identifier in the package.
 */
class LongDateIdentifierTest extends TestCase
{
    public function testDateOnlyFormat(): void
    {
        $subject = self::subject('!Ymd', 8);
        $subject->setValue('19850317');

        static::assertInstanceOf(LongDateIdentifierInterface::class, $subject);
        static::assertSame(8, $subject->getLength());
        static::assertEquals(new DateTime('1985-03-17 00:00:00'), $subject->getValue());
        static::assertSame('19850317', $subject->getRawValue());
    }

    public function testDateAndTimeFormat(): void
    {
        $subject = self::subject('!YmdHi', 12);
        $subject->setValue('198503170945');

        static::assertSame(12, $subject->getLength());
        static::assertEquals(new DateTime('1985-03-17 09:45:00'), $subject->getValue());
    }

    public function testSecondsAreZeroedRatherThanTakenFromTheCurrentTime(): void
    {
        $subject = self::subject('!Ymd', 8);
        $subject->setValue('20000101');

        static::assertSame('00:00:00.000000', $subject->getValue()->format('H:i:s.u'));
    }

    public function testCenturyIsNotGuessed(): void
    {
        $subject = self::subject('!Ymd', 8);
        $subject->setValue('19010101');

        static::assertSame('1901-01-01', $subject->getValue()->format('Y-m-d'));
    }

    public function testThrowOnUnparseableValue(): void
    {
        $subject = self::subject('!Ymd', 8);

        static::expectException(DateIdentifierException::class);

        $subject->setValue('NOTADATE');
    }

    private static function subject(string $format, int $length): LongDateIdentifier
    {
        return new class($format, $length) extends LongDateIdentifier {
            public function __construct(string $format, int $length)
            {
                $this->code = Gs1ApplicationIdentifier::Gtin;
                $this->dateFormat = $format;
                $this->length = $length;
                $this->englishTitle = 'Test long date';
            }
        };
    }
}
