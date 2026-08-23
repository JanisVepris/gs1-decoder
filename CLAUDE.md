# CLAUDE.md

This file provides guidance to Claude Code (claude.ai/code) when working with code in this repository.

## Project

`janisvepris/gs1-decoder` — a zero-dependency PHP library that decodes GS1 barcode strings into typed application identifier (AI) objects. Requires PHP `^8.2`; CI runs on 8.2 and PHPStan is pinned to `phpVersion: 80200`, so avoid syntax newer than 8.2 even if the local CLI is newer.

Namespace is `Janisvepris\Gs1Decoder\` → `src/`, tests are `Janisvepris\Gs1Decoder\Test\` → `test/`. Note the README's usage examples use a wrong namespace casing (`JanisVepris\GS1Decoder\Decoder`) — the real entry point is `Janisvepris\Gs1Decoder\Decoder\Decoder`.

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

Decoding is a single destructive left-to-right scan over the barcode string. `Decoder::decode()` (`src/Decoder/Decoder.php`) loops:

1. `findNextIdentifier()` shifts characters one at a time (via `Util\Str::shift()`, which mutates the string by reference) and accumulates them into a candidate code, returning a **new instance** of the first class the `IdentifierMap` matches. This means **the shortest matching prefix wins** — a 2-char code in the map shadows every 3-char code starting with it. `310` is only reachable because neither `3` nor `31` is registered.
2. For a `DecimalIdentifierInterface`, one extra character is consumed as the decimal position before the value.
3. `getIdentifierValue()` consumes characters until it hits the delimiter (default `[FNC1]`, settable via `setDelimiter()`) or `getLength()` characters. For variable-length AIs `getLength()` returns `maxLength`, so an undelimited variable-length AI greedily eats up to `maxLength` characters and will swallow subsequent AIs.
4. Result is a `Barcode` (`src/Barcode/Barcode.php`) — a map keyed by AI code, so a repeated AI code overwrites the earlier one (last wins).

The decoder deliberately does not validate; it decodes what it can and returns partial results. `NotEnoughCharactersException` aborts the scan (`break`, keeping identifiers found so far); any other `Gs1DecoderException` (e.g. an unparseable date) skips that segment and continues. An empty decoded value drops the identifier. All exceptions extend `Exception\Gs1DecoderException` (a `RuntimeException`), and named constructors are the convention for creating them.

### Identifier shapes

Concrete AIs in `src/ApplicationIdentifier/` are thin declarations — a `public const CODE`, a `$code` mirroring it, a `$englishTitle`, and length properties — extending one of the four abstracts in `Abstract/`:

- `SimpleIdentifier` — `string` value, fixed `$length`
- `DateIdentifier` — `DateTime` value, fixed length 6, parsed as `ymd`; a `DD` of `00` resolves to the last day of the month, and the time is always pushed to `23:59:59.999999`
- `DecimalIdentifier` — `float` value; the value is divided by `10 ** decimalPosition`, and `setValue()` throws if the decimal position was not set first
- `VariableLengthIdentifier` — `string` value, `$minLength`/`$maxLength`

`Contract/` interfaces are what the decoder branches on, not the abstracts — a custom AI only needs to implement `ApplicationIdentifierInterface` (plus the decimal/variable-length interfaces to get that behavior).

### Identifier map

`IdentifierMap\IdentifierMap` hard-codes the default `code => class` array in its constructor; passing an array to the constructor replaces it entirely. `addIdentifierClass()` throws `DuplicateIdentifierCodeException` on an existing code, so overriding a shipped AI means `removeIdentifierClass()` first.

### Docs generation

`docs/SupportedIdentifiers.md` is generated, never hand-edited. `script/GenerateSupportedIdentifierList.php` uses `Util\AiFinder`, which globs `src/ApplicationIdentifier/*.php` (flat, non-recursive) and filters `get_declared_classes()` — so a new AI class must live directly in that directory to appear, and abstracts must stay in `Abstract/`.

## Adding an application identifier

1. Add the class to `src/ApplicationIdentifier/`, extending the fitting abstract, with `public const CODE`.
2. Register it in `IdentifierMap`'s default map — a class in the directory is documented but not decoded until it is in the map.
3. Check the prefix-shadowing rule above against existing codes.
4. Run `composer generate-ai-list` and commit the regenerated doc.
5. Cover decoding in `test/Integration/Decoder/DecoderTest.php`; `test/Unit/` mirrors `src/` for per-class behavior.

## Style

`@PSR12` + `@PhpCsFixer` with `declare_strict_types`, `strict_param`, and non-Yoda conditions; run `composer cs-fix` rather than hand-formatting. `composer cs` runs in CI and fails the build on any diff.
