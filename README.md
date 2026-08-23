![GitHub Actions Workflow Status](https://img.shields.io/github/actions/workflow/status/janisvepris/gs1-decoder/php.yml?style=flat-square)
![GitHub Tag](https://img.shields.io/github/v/tag/janisvepris/gs1-decoder?style=flat-square)
[![codecov](https://codecov.io/gh/JanisVepris/gs1-decoder/graph/badge.svg?token=NNNCK69OIU)](https://codecov.io/gh/JanisVepris/gs1-decoder)

# GS1 Barcode decoder

A simple library that decodes GS1 barcodes.
For a full list of supported application identifiers that ship with this package, see [supported identifiers](docs/SupportedIdentifiers.md).

## Instalation

This package requires PHP `^8.2`
```bash
composer require janisvepris/gs1-decoder
```

## Usage

### Decode GS1 barcode
```php
<?php

use Janisvepris\Gs1Decoder\Decoder\Decoder;
use Janisvepris\Gs1Decoder\Enum\Gs1ApplicationIdentifier;

$barcode = '0112345678901234[FNC1]2140928049820384[FNC1]';
$decoder = new Decoder();

$decoded = $decoder->decode($barcode);
$decoded->hasIdentifier(Gs1ApplicationIdentifier::Gtin);
$decoded->getIdentifier(Gs1ApplicationIdentifier::Gtin)->getValue();
```

### Custom application identifier code -> class map
Normally, the decoder gets initialized with a default identifier class map which includes all the identifiers that ship with this package.
You can override it with your own.
```php
<?php

use Janisvepris\Gs1Decoder\ApplicationIdentifier\Gtin;
use Janisvepris\Gs1Decoder\Decoder\Decoder;
use Janisvepris\Gs1Decoder\Enum\Gs1ApplicationIdentifier;
use Janisvepris\Gs1Decoder\IdentifierMap\IdentifierMap;

$barcode = '0112345678901234';

$decoder = new Decoder(new IdentifierMap([
    Gs1ApplicationIdentifier::Gtin->value => Gtin::class,
]));

// or

$decoder = new Decoder();
$decoder->setIdentifierMap(new IdentifierMap([
    Gs1ApplicationIdentifier::Gtin->value => Gtin::class,
]));

$decoded = $decoder->decode($barcode);
```

### Define your own application identifier class
Multiple abstract identifier classes are available for extension:
- `SimpleIdentifier` - `string` value, set length
- `DateIdentifier` - `DateTime` value, set length
- `DecimalIdentifier` - `float` value, set length
- `VariableLengthIdentifier` - `string` value, variable length (min-max)

You can define your own as long as they implement `ApplicationIdentifierInterface`.

Every identifier code is a case of the `Gs1ApplicationIdentifier` enum, so your class declares which code it decodes by
assigning that case:

```php
<?php

use Janisvepris\Gs1Decoder\ApplicationIdentifier\Abstract\SimpleIdentifier;
use Janisvepris\Gs1Decoder\Decoder\Decoder;
use Janisvepris\Gs1Decoder\Enum\Gs1ApplicationIdentifier;
use Janisvepris\Gs1Decoder\IdentifierMap\IdentifierMap;

class MyGtinIdentifier extends SimpleIdentifier
{
    protected Gs1ApplicationIdentifier $code = Gs1ApplicationIdentifier::Gtin;
    protected int $length = 99;
    protected string $englishTitle = 'My awesome title';
}

// Replace the default identifier class map with your own
$decoder = new Decoder(new IdentifierMap([
    Gs1ApplicationIdentifier::Gtin->value => MyGtinIdentifier::class,
]));

// or swap the class out in the default map. `addIdentifierClass()` throws
// `DuplicateIdentifierCodeException` if the code is already mapped, so remove it first
$decoder = new Decoder();
$decoder->getIdentifierMap()
    ->removeIdentifierClass(Gs1ApplicationIdentifier::Gtin)
    ->addIdentifierClass(Gs1ApplicationIdentifier::Gtin, MyGtinIdentifier::class);
```

Because a code is an enum case rather than an arbitrary string, an identifier class can only decode a code the enum
already lists. Decoding a GS1 code this package does not support yet means adding a case to `Gs1ApplicationIdentifier` —
a map entry on its own will not be reached.

---

#### Note
This package does not validate the barcode. It tries to decode it as is.
