<?php

declare(strict_types=1);

namespace Janisvepris\Gs1Decoder\Test\Integration\Barcode;

use Janisvepris\Gs1Decoder\Decoder\Decoder;
use Janisvepris\Gs1Decoder\Enum\Gs1ApplicationIdentifier;
use PHPUnit\Framework\TestCase;

class BarcodeTest extends TestCase
{
    public function testToArray(): void
    {
        $gtin = Gs1ApplicationIdentifier::Gtin->value.'12345678901234';
        $netWeight = Gs1ApplicationIdentifier::NetWeightKg->value.'1999999';
        $serialNumber = Gs1ApplicationIdentifier::SerialNumber->value.'13128738[FNC1]';
        $expirationDate = Gs1ApplicationIdentifier::ExpirationDate->value.'210124';

        $input = $gtin.$netWeight.$serialNumber.$expirationDate;

        $subject = (new Decoder())->decode($input);

        $result = $subject->toArray();

        static::assertArrayHasKey('barcode', $result);
        static::assertSame($input, $result['barcode']);

        static::assertArrayHasKey('identifiers', $result);
        static::assertCount(4, $result['identifiers']);
    }
}
