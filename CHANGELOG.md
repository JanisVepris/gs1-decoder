# Changelog

All notable changes to this project are documented in this file.

The format is based on [Keep a Changelog](https://keepachangelog.com/en/1.1.0/),
and this project adheres to [Semantic Versioning](https://semver.org/spec/v2.0.0.html).
Releases before `2.0.0` predate this file; see the [git tags](https://github.com/JanisVepris/gs1-decoder/tags).

## [2.0.0] - 2026-08-23

Application identifier codes are no longer plain strings. Every code is now a case of the
`Gs1ApplicationIdentifier` enum, which is what the decoder, the barcode and the identifier map speak.

### Added

- `Janisvepris\Gs1Decoder\Enum\Gs1ApplicationIdentifier` — a string-backed enum holding all supported
  application identifier codes.
- `Decoder::MAX_IDENTIFIER_CODE_LENGTH`, the number of characters the scan looks ahead when resolving an
  identifier code. An identifier code longer than this could never be found, which
  `DecoderTest::testTheLongestIdentifierCodeIsNotLongerThanTheScanLookahead` guards against.
- Support for AI `426`, country covering full process chain, as `CountryCoveringFullProcessChain`
  (fixed length 3).
- Support for AI `427`, country subdivision of origin code, as `CountrySubdivisionOfOrigin`
  (alphanumeric, variable length 1-3).
- Support for 34 further measure AIs in the `33nn`-`36nn` ranges: logistic length, width, depth, area and
  volume in metric units (`331`-`337`) and imperial units (`341`-`349`); trade and logistic areas together
  with troy-ounce and ounce weights (`350`-`357`); and trade and logistic volumes (`360`-`369`). All are
  decimal identifiers, so the digit following the code is the decimal point position. Cases carrying a
  `Logistics` prefix distinguish these from their trade counterparts in the `31nn`/`32nn` ranges.
- Support for the remaining 34 AIs, completing the GS1 application identifier set: `8001`-`8014`,
  `8017`-`8020`, `8026`, `8030`, `8110`-`8112`, `8200` and `90`-`99`.
- `Abstract\ItipIdentifier` and `Contract\ItipIdentifierInterface` for the individual trade item piece
  AIs (`8006`, `8026`, `N14+N2+N2`). `getValue()` is the whole eighteen digit field; `getGtin()`,
  `getPieceNumber()` and `getTotalPieces()` expose the parts, and `toArray()` gains keys for each.
- `Abstract\AssetTypePrefixedIdentifier` for the GRAI (`8003`, `N14+X..16`). `getAssetType()` returns the
  fourteen digit asset type and `getValue()` the serial, which is an empty string when absent.
- `Abstract\ProductionDateTimeIdentifier` and `Contract\ProductionDateTimeIdentifierInterface` for the
  production date and time (`8008`, `N8+N..4`): `YYMMDDHH` with optional minutes and then seconds.
- Support for all 56 AIs beginning with `7`: `7001`-`7011` (NSN, meat cut classification, expiration
  date and time, active potency, catch area, first freeze date, harvest date, aquatic species, fishing
  gear type, production method, test by date), `7020`-`7023` (refurbishment lot, functional status,
  revision status, GIAI of an assembly), `7030`-`7039` processor approval numbers, `7040` UIC extension,
  `710`-`716` national healthcare reimbursement numbers, `7230`-`7239` certification references,
  `7240`-`7242` (protocol ID, AIDC media type, VCN) and `7250`-`7259` person identifiers. The `7nn` range
  is now complete.
- `Abstract\CertificationReferenceIdentifier` and `Contract\CertificationReferenceIdentifierInterface`
  for `X2+X..28` references (`7230`-`7239`). `getSchemeId()` returns the two character scheme, `getValue()`
  the reference, and `toArray()` gains a `schemeId` key.
- `Abstract\LongDateIdentifier` and `Contract\LongDateIdentifierInterface` for dates with a four digit
  year (`7250` YYYYMMDD, `7251` YYYYMMDDHHMM). Subclasses declare the format; the time is kept as given
  rather than pushed to the end of the day.
- `Abstract\OptionalTimeDateIdentifier` and `Contract\OptionalTimeDateIdentifierInterface` for `N6..10`
  (`7011`): a bare date runs to the end of the day, a date with a time is kept as given, and `hasTime()`
  reports which was supplied.
- `Abstract\DateRangeIdentifier` and `Contract\DateRangeIdentifierInterface` for `N6..12` (`7007`).
  `getValue()` is the start of the range and opens at midnight, `getEndDate()` is the end and closes at
  the end of its day, or null when only a start date was given.
- Support for the 34 remaining AIs beginning with `4`: `401` GINC, `420` and `421` ship-to postal codes,
  the full `4300`-`4326` shipping and return address block (company, contact, address, suburb, locality,
  region, country code, telephone, GEO location, service description, the dangerous goods / authority to
  leave / signature required flags, the not-before and not-after delivery date-times and the release date),
  and the `4330`-`4333` minimum and maximum temperatures. The `4nn` range is now complete.
- `Abstract\CountryPrefixedIdentifier` and `Contract\CountryPrefixedIdentifierInterface` for values
  preceded by a three digit ISO 3166 country code (`421`). `getValue()` returns the value without the
  country code, `getCountryCode()` returns the code, and `toArray()` gains a `countryCode` key.
- `Abstract\DateTimeIdentifier` and `Contract\DateTimeIdentifierInterface` for `YYMMDDHHMM` identifiers
  (`4324`, `4325`). The time comes from the data, so unlike `DateIdentifier` it is kept as given rather
  than pushed to the end of the day; seconds and microseconds are zeroed.
- `Abstract\TemperatureIdentifier` and `Contract\TemperatureIdentifierInterface` for the `N6+X1`
  temperatures (`4330`-`4333`). `getValue()` returns a signed float with the one implied decimal place
  applied, `isNegative()` reports the trailing sign character, and `toArray()` gains a `negative` key.
- Support for the 8 remaining AIs beginning with `3`: `30` variable count of items and `37` count of trade
  items (both `N..8`), the amount payable AIs `390` and `392` (`N..15`), `391` and `393` (`N3+N..15`, an ISO
  4217 currency code followed by the amount), `394` coupon percentage discount (`N4`) and `395` amount
  payable per unit of measure (`N6`). The `3nn` range is now complete.
- `Abstract\VariableLengthDecimalIdentifier` for identifiers that carry both a decimal point position and a
  variable length, which no previous abstract covered.
- `Abstract\CurrencyAmountIdentifier` and `Contract\CurrencyIdentifierInterface` for amounts preceded by an
  ISO 4217 currency code. `getValue()` returns the amount as a float and `getCurrencyCode()` returns the
  three digit code; `toArray()` gains a `currencyCode` key. A field with no amount after the currency code
  throws `CurrencyIdentifierException`, which the decoder skips like any other malformed field.
- Support for the 10 remaining AIs beginning with `2`, all variable length: `235` third party controlled
  serialised GTIN extension (TPX), `240` additional product identification, `241` customer part number,
  `242` Made-to-Order variation number, `243` packaging component number, `250` secondary serial number,
  `251` reference to source entity, `253` GDTI, `254` GLN extension component and `255` GCN. Together with
  the existing `20`, `21` and `22`, the `2nn` range is now complete.
- Support for 15 trade measure AIs in the `31nn`/`32nn` ranges: length, width, depth, area and net volume
  in metric units (`311`-`316`), and length, width and depth in imperial units (`321`-`329`). These are the
  trade counterparts of the logistics measures above and carry no prefix, so `311` is
  `LengthMetres`/"Length or first dimension, metres" against `331`'s `LogisticsLengthMetres`/"Logistics
  length or first dimension, metres". The `31nn`-`36nn` measure ranges are now complete.

### Changed

- **Breaking:** `ApplicationIdentifierInterface::getCode()` returns `Gs1ApplicationIdentifier` instead of `string`.
- **Breaking:** `Barcode::getIdentifier()` and `Barcode::hasIdentifier()` take a `Gs1ApplicationIdentifier`.
- **Breaking:** every `IdentifierMapInterface` method takes a `Gs1ApplicationIdentifier`. A map passed to
  `IdentifierMap::__construct()` is still keyed by the code string, now written as
  `Gs1ApplicationIdentifier::Gtin->value`.
- **Breaking:** identifier classes declare their code as `protected Gs1ApplicationIdentifier $code`.
- **Breaking:** the prefix splitting shared by AIs 421, 7030-7039, 7230-7239 and 8003 moved into
  `Abstract\PrefixedIdentifier`, and the per-shape `CountryPrefixedIdentifierException` and
  `CertificationReferenceIdentifierException` were replaced by a single `PrefixedIdentifierException`.
  The domain accessors (`getCountryCode()`, `getSchemeId()`, `getAssetType()`) and the `toArray()` keys
  are unchanged.
- **Breaking:** every logistics measure identifier is prefixed with `Logistics`, in both the class/case
  name and the English title. This renames AI `330` from `GrossWeightKg` to `LogisticsWeightKg` and AI `340`
  from `GrossWeightPounds` to `LogisticsWeightPounds`, whose titles become "Logistics weight, kilograms"
  and "Logistics weight, pounds".
- **Breaking:** a custom identifier class can only carry a code the enum lists. The decoder resolves each
  candidate with `Gs1ApplicationIdentifier::tryFrom()` before consulting the map, so decoding an unlisted
  code now requires adding a case to the enum.

`Barcode::toArray()` still emits codes as strings, so serialized output and `docs/SupportedIdentifiers.md`
are unaffected.

```php
// before
$decoded->getIdentifier(Gtin::CODE)->getValue();

// after
$decoded->getIdentifier(Gs1ApplicationIdentifier::Gtin)->getValue();
```

- The decoder scans with an integer cursor over the barcode instead of repeatedly shifting characters off
  the front of it, and resolves an identifier code by looking no further ahead than the longest code there
  is. Decoding is roughly three times faster for a typical barcode and no longer slows down disproportionately
  on long input; a barcode whose first characters are unreadable is rejected outright rather than after
  walking the whole string. What decodes is unchanged.
- `IdentifierMap` builds its default map once per process rather than once per instance, making
  `new Decoder()` effectively free. A map is still copied into each instance, so mutating one instance's map
  leaves every other instance untouched.

Both changes together, measured on an Apple M4 under PHP 8.5 with OPcache enabled, best of five runs. The
ratios held across PHP configurations; the absolute figures will not match other hardware.

|                                                 |    before |    after |       |
|-------------------------------------------------|----------:|---------:|------:|
| GTIN only, 16 characters                        |   4.54 µs |  1.19 µs |  3.8x |
| GTIN, lot, expiry and serial, 53 characters     |  14.17 µs |  5.02 µs |  2.8x |
| eleven AIs on a logistics label, 173 characters |  44.16 µs | 14.30 µs |  3.1x |
| unreadable leading characters, 216 characters   |  42.57 µs |  0.58 µs |   73x |
| `new IdentifierMap()`                           |   4.80 µs |  0.10 µs |   49x |
| `new Decoder()`                                 |   4.87 µs |  0.16 µs |   30x |
| 100 barcodes, a new `Decoder` for each          |   1908 µs |   511 µs |  3.7x |

The first four rows reuse one decoder, so they isolate the scan itself. The next two are construction alone,
and the last is the worst case of the two combined: constructing a decoder per barcode, as decoding a single
barcode in isolation does.

Cost per character also no longer climbs with the length of the input. It was 0.27 µs at 1,600 characters
rising to 1.23 µs at 102,400, and is now 0.060 µs rising only to 0.109 µs. Real barcodes are far shorter than
that, so this last part matters only for pathological input.

### Removed

- **Breaking:** the `CODE` constant on all 33 identifier classes. Use the matching enum case:
  `Gtin::CODE` becomes `Gs1ApplicationIdentifier::Gtin`, or `Gs1ApplicationIdentifier::Gtin->value` where
  the raw string is needed.
- Redundant `$code`/`$englishTitle` properties and `getCode()`/`getEnglishTitle()` methods on
  `SimpleIdentifier` and `VariableLengthIdentifier`; all four are inherited from `BaseIdentifier`.

### Fixed

- `Util\AiFinder::all()` scanned every declared class, so a concrete identifier declared outside
  `src/ApplicationIdentifier/` — a test double or an anonymous subclass — was reported as a supported
  identifier and would have been written into `docs/SupportedIdentifiers.md`. It now returns only the
  identifiers declared in that directory.
- `docs/SupportedIdentifiers.md` was sorted with `<=>`, which compares numeric strings as numbers and so
  placed AI `30` between `22` and `235`. Codes now sort as digit strings, matching the GS1 AI table, where
  `30` follows `255` and `37` follows `369`.
- AI `402` (GSIN) was declared as 14 digits instead of the 17 the GS1 General Specifications require, so a
  real GSIN was silently truncated and its last three digits were left to be mis-parsed as a further
  identifier. Present since `1.0.0`.
- README examples referenced a wrong namespace (`JanisVepris\GS1Decoder\Decoder`) and showed an
  `addIdentifierClass()` call against the default map that would throw `DuplicateIdentifierCodeException`.

[2.0.0]: https://github.com/JanisVepris/gs1-decoder/compare/1.1.3...2.0.0
