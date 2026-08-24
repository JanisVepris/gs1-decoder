# CLAUDE.md

This file provides guidance to Claude Code (claude.ai/code) when working with code in this repository.

## Project

`janisvepris/gs1-decoder` — a zero-dependency PHP library that decodes GS1 barcode strings into typed application identifier (AI) objects. Requires PHP `^8.2`; CI runs `cs`, `stan` and `test` against 8.2, 8.3, 8.4 and 8.5, and PHPStan is pinned to `phpVersion: 80200`, so avoid syntax newer than 8.2 even if the local CLI is newer. `composer.lock` is deliberately not tracked, so each CI job resolves the dev dependencies its own PHP version supports.

Namespace is `Janisvepris\Gs1Decoder\` → `src/`, tests are `Janisvepris\Gs1Decoder\Test\` → `test/`. The entry point is `Decoder\Decoder`.

AI codes are not strings anywhere in the public API: `Enum\Gs1ApplicationIdentifier` (`src/Enum/`) is a string-backed enum holding all 226 supported codes, and it is what `getCode()` returns and what `Barcode` and `IdentifierMap` take as parameters. Two consequences worth knowing before writing code against it:

- PHP arrays cannot be keyed by an enum instance, so the internal arrays in `Barcode` and `AbstractIdentifierMap` are keyed by `$case->value` while their methods take the case. `toArray()` also emits `->value`, keeping the serialized `code` a plain string.
- `Gs1ApplicationIdentifier::Gtin` is fine as a property default, but `Gs1ApplicationIdentifier::Gtin->value` is **fatal on PHP 8.2** inside any constant expression (a `const`, or a property default) — fetching properties in const expressions is 8.3+. `->value` may only appear in method bodies, which is why `IdentifierMap`'s default array lives in the constructor body rather than in a `const`. The local CLI is newer than 8.2, so `composer stan` is the only thing that catches this.

## Commands

```bash
composer install

composer test            # phpunit, both suites
composer cs              # php-cs-fixer, dry-run + diff (CI gate)
composer cs-fix          # php-cs-fixer, apply
composer stan            # phpstan, level 9 over src/ test/ script/
composer generate-ai-list  # regenerate docs/SupportedIdentifiers.md

composer check-all       # cs + stan + test
composer build           # cs-fix + stan + test + generate-ai-list
```

Targeted test runs:

```bash
vendor/bin/phpunit --testsuite unit          # or: integration
vendor/bin/phpunit test/Unit/Util/StrTest.php
vendor/bin/phpunit --filter testSimpleIdentifier
```

PHPUnit is strict: `failOnRisky`, `failOnWarning`, `beStrictAboutOutputDuringTests` and `beStrictAboutCoverageMetadata` are all on, so new tests need `#[CoversClass]`/`#[CoversNothing]`-level coverage metadata when run with coverage and must not emit output.

## Architecture

Decoding is a single left-to-right scan over the barcode string. The string is never modified: `decode()` holds an integer `$position` and the two private helpers take it by reference and advance it, so nothing is copied per character. `Decoder::decode()` (`src/Decoder/Decoder.php`) loops:

1. `findNextIdentifier()` tries the candidate at `$position` one character longer at a time, up to `Decoder::MAX_IDENTIFIER_CODE_LENGTH` (4, the longest code there is), resolves it with `Gs1ApplicationIdentifier::tryFrom()`, and returns a **new instance** of the first class the `IdentifierMap` matches. This means **the shortest matching prefix wins** — a 2-char code shadows every 3-char code starting with it. `310` is only reachable because neither `3` nor `31` is a case. `tryFrom()` is only a pre-filter: the map still decides, so removing a code from the map still stops it decoding — and lets a longer code behind it match instead.
   Nothing matching within those 4 characters returns `null` and ends the scan. The candidate is never re-anchored, so **a single unreadable character strands the entire remainder of the barcode** — the scan cannot resynchronise, and only restarts cleanly after an identifier that did resolve. `DecoderScanBehaviourTest` pins this down; it is a quirk, not a goal, so change it deliberately if at all.
2. For a `DecimalIdentifierInterface`, one extra character is consumed as the decimal position before the value.
3. `getIdentifierValue()` takes the value up to the delimiter (default `[FNC1]`, settable via `setDelimiter()`) or `getLength()` characters, whichever comes first, found with a single `strpos()`. A delimiter at exactly `getLength()` is consumed; one past it is left in place, stranding what follows. For variable-length AIs `getLength()` returns `maxLength`, so an undelimited variable-length AI greedily eats up to `maxLength` characters and will swallow subsequent AIs. An **empty** delimiter matches at every position, so it yields an empty value for every AI and decodes nothing at all.
4. Result is a `Barcode` (`src/Barcode/Barcode.php`) — a map keyed by AI code, so a repeated AI code overwrites the earlier one (last wins).

`Util\Str::shift()` is what the scan used before and is no longer used anywhere in `src/`; it stays because it is public API.

The decoder deliberately does not validate; it decodes what it can and returns partial results. `NotEnoughCharactersException` aborts the scan (`break`, keeping identifiers found so far); any other `Gs1DecoderException` (e.g. an unparseable date) skips that segment and continues. An empty decoded value drops the identifier. All exceptions extend `Exception\Gs1DecoderException` (a `RuntimeException`), and named constructors are the convention for creating them.

### Identifier shapes

Concrete AIs in `src/ApplicationIdentifier/` are thin declarations — a `$code` assigned its `Gs1ApplicationIdentifier` case, a `$englishTitle`, and length properties — extending one of the four abstracts in `Abstract/`. Only `BaseIdentifier` declares `$code`/`$englishTitle` and `getCode()`/`getEnglishTitle()`; do not redeclare them in a subclass, since narrowing a typed property is a fatal error. The four abstracts are:

- `SimpleIdentifier` — `string` value, fixed `$length`
- `DateIdentifier` — `DateTime` value, fixed length 6, parsed as `ymd`; a `DD` of `00` resolves to the last day of the month, and the time is always pushed to `23:59:59.999999`
- `DecimalIdentifier` — `float` value; the value is divided by `10 ** decimalPosition`, and `setValue()` throws if the decimal position was not set first
- `VariableLengthIdentifier` — `string` value, `$minLength`/`$maxLength`
- `VariableLengthDecimalIdentifier` — `float` value that is *also* variable length (the amount AIs `390`/`392`).
  Implementing both `DecimalIdentifierInterface` and `VariableLengthIdentifierInterface` is what makes the
  decoder consume the decimal position and then read to the delimiter or `maxLength`; no decoder change needed.
- `CurrencyAmountIdentifier` — an amount preceded by a 3-digit ISO 4217 currency code (`391`/`393`).
  `getValue()` is the amount, `getCurrencyCode()` the code.
- `CountryPrefixedIdentifier` — a value preceded by a 3-digit ISO 3166 country code (`421`). `getValue()`
  excludes the code, `getCountryCode()` returns it.
- `DateTimeIdentifier` — `YYMMDDHHMM` (`4324`/`4325`). Parsed with `!ymdHi` so seconds and microseconds are
  zeroed rather than taken from the current time; the time is *not* pushed to end-of-day like `DateIdentifier`.
- `TemperatureIdentifier` — `N6+X1` (`4330`-`4333`): six digits with one implied decimal place plus an
  optional trailing `-`. `getValue()` is a signed float, `isNegative()` reports the sign. It extends
  `BaseIdentifier`, not `VariableLengthIdentifier`, because a subclass cannot narrow that class's
  `string $value` to `float`.

- `PrefixedIdentifier` — the shared base for every "prefix plus value" shape: declare `$prefixLength`, name
  the prefix in your own terms, and add it to `toArray()` under a **literal** key (a dynamic key makes the
  documented array shape unprovable at level 9). `$requiresValueAfterPrefix = false` allows an empty
  remainder, which only `8003` needs. `CountryPrefixedIdentifier` (3), `CertificationReferenceIdentifier`
  (2) and `AssetTypePrefixedIdentifier` (14) are its subclasses.
- `ItipIdentifier` — `N14+N2+N2` (`8006`/`8026`): `getValue()` is the whole 18-digit field, with
  `getGtin()` / `getPieceNumber()` / `getTotalPieces()` alongside.
- `ProductionDateTimeIdentifier` — `N8+N..4` (`8008`): only 8, 10 and 12 are valid lengths, since minutes
  and seconds arrive in pairs.
- `LongDateIdentifier` — four-digit-year dates (`7250`/`7251`). Subclasses declare `$dateFormat` (`!Ymd`,
  `!YmdHi`) and `$length`.
- `OptionalTimeDateIdentifier` — `N6..10` (`7011`): bare date runs to end-of-day, date+time kept as given,
  `hasTime()` says which.
- `DateRangeIdentifier` — `N6..12` (`7007`): `getValue()` opens the range at midnight, `getEndDate()` closes
  it at end-of-day, or null. Note the deliberate asymmetry with `DateIdentifier`, which pushes a lone date
  to end-of-day because it closes a deadline rather than opening a range.

Each of these shapes has a `Contract/` interface, and `IdentifierShapeTest::kindOf()` uses those interfaces
to name the kind. Adding a shape means adding an interface, a `kindOf()` branch, and a `payloadFor()` branch
in `EveryIdentifierDecodesTest` — that last one is easy to forget, and the generic decode test will fail
loudly for the new identifier if you do.

`Contract/` interfaces are what the decoder branches on, not the abstracts — a custom AI only needs to implement `ApplicationIdentifierInterface` (plus the decimal/variable-length interfaces to get that behavior).

Because `getCode()` returns an enum case, a custom AI class can only carry a code the enum already lists. Overriding a shipped identifier works; decoding a GS1 code the library does not support yet requires adding a case first — a map entry alone is unreachable, as `tryFrom()` returns `null` before the map is consulted.

### Identifier map

`IdentifierMap\IdentifierMap` hard-codes the default `code => class` array in its constructor, keyed by `Gs1ApplicationIdentifier::X->value`; passing an array to the constructor replaces it entirely. The literal is assigned through a `private static ?array $defaultMap` memo, so it is built once per process and copied into each instance — keep it a by-value assignment, since taking a reference to the memo would let one instance's `addIdentifierClass()` corrupt the default for every later one. `addIdentifierClass()` throws `DuplicateIdentifierCodeException` on an existing code, so overriding a shipped AI means `removeIdentifierClass()` first. The enum and this array are two hand-maintained lists — `IdentifierMapTest::testEveryEnumCaseIsInDefaultMap` is the guard against them drifting apart.

### Docs generation

`docs/SupportedIdentifiers.md` is generated, never hand-edited. `script/GenerateSupportedIdentifierList.php` uses `Util\AiFinder`, which globs `src/ApplicationIdentifier/*.php` (flat, non-recursive) and filters `get_declared_classes()` — so a new AI class must live directly in that directory to appear, and abstracts must stay in `Abstract/`.

## Adding an application identifier

1. Add a case to `Gs1ApplicationIdentifier`, named after the class and keeping the file's grouping and ascending code order.
2. Add the class to `src/ApplicationIdentifier/`, extending the fitting abstract, assigning that case to `$code`.
3. Register it in `IdentifierMap`'s default map — nothing decodes until the code is both a case and in the map.
4. Check the prefix-shadowing rule above against existing codes.
5. Add a row to `IdentifierShapeTest::expectedShapes()` — `testEveryIdentifierHasAnExpectedShape` fails
   until the table and the enum agree.
6. Run `composer generate-ai-list` and commit the regenerated doc.
7. Decode coverage is automatic (see below); add a case to `test/Integration/Decoder/DecoderTest.php` only
   for behavior specific to the new identifier.

## Exhaustive identifier tests

Two suites cover all identifiers at once, both driven off `Gs1ApplicationIdentifier::cases()`, so a new
identifier is picked up without editing them:

- `test/Integration/Decoder/EveryIdentifierDecodesTest.php` decodes each identifier on its own, with a
  trailing sentinel identifier appended to prove it consumed exactly the characters it declares. It builds
  its input *from each identifier's own declaration*, so it cannot detect a declaration that disagrees with
  the GS1 spec — it catches missing map entries, unreachable codes and decoder regressions.
- `test/Unit/ApplicationIdentifier/IdentifierShapeTest.php` closes that gap: `expectedShapes()` is a
  hand-transcribed copy of the GS1 spec (kind, length or min/max per code), so a typo'd `$length` or a
  wrong abstract shows up as a failure. This is the test that caught AI `402` being declared 14 digits
  instead of 17.

## Style

`@PSR12` + `@PhpCsFixer` with `declare_strict_types`, `strict_param`, and non-Yoda conditions; run `composer cs-fix` rather than hand-formatting. `composer cs` runs in CI and fails the build on any diff.
