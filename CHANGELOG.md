# Changelog

All notable changes to `jdz/http`. Versions follow [semantic versioning](https://semver.org/).

## 3.0.0 — 2026-12-27

PHP >= 8.5, tested on 8.5 and 8.6. The 2.1 line stays open for fixes on PHP 8.2 to 8.4. How to move:
[UPGRADE.md](UPGRADE.md).

- **Removed**: `HttpStatusCode`, `HttpStatusText` and `HttpStatusAlias`. Use `HttpStatus`.
- **Changed**: 104 reads "Upload Resumption Supported" and 510 "Not Extended", without the registry's
  "(TEMPORARY)" and "(OBSOLETE)" notes, which do not belong in a status line.
- `declare(strict_types=1)`; PHPUnit 13. The two examples about the removed enums are gone, the others
  renumbered.

## 2.1.0 — 2026-12-20

PHP 8.2 to 8.6 compatibility; still `php >=8.2`. Read [UPGRADE.md](UPGRADE.md) for what 3.0.0 changes.

- `HttpStatus::fromText()`: the status of a reason phrase, exact match, a `\ValueError` otherwise. With `from()` and `fromAlias()` it covers what the three value enums were used for.
- **Deprecated**: `HttpStatusCode`, `HttpStatusText` and `HttpStatusAlias` (`@deprecated`, removed in 3.0.0); the README maps each use to `HttpStatus`. No runtime notice: PHP's `#[\Deprecated]` would fire on each case.
- `fromName()` looks the name up among the cases (it read `constant()`, typed `mixed`); same results, same message.
- Docblocks on every method, with the `\ValueError` they throw. The class doc of `HttpStatus` says which reason phrases differ from the IANA registry (413, 418, 422, and the notes of 104 and 510).
- README: requirement line, the lookups (`fromName()`, `fromAlias()` and its fallback, `fromText()`), the reason phrases, the deprecated API and its replacements; the IANA link fixed. Composer description and keywords.
- Development: tests fail on any PHP deprecation; run on PHP 8.2 to 8.6.

## 2.0.2 — 2026-10-10

- **Fixed**: the four status enums hold the same statuses (104 and 418 were missing from three, a `ValueError` on conversion) and agree on 506 and 510.
- Tests: the consistency of the four enums; padding dropped.

## 2.0.1 — 2026-04-09

- PHPUnit 11.

## 2.0.0 — 2025-12-09

- `HttpStatus`: one enum with the code, `getText()`, `getAlias()`, `fromName()`, `fromAlias()`.
- Unit tests, examples, README.

## 1.0.1 — 2025-03-06

- Licence, README, requirements.

## 1.0.0 — 2024-12-13

- `HttpStatusCode`, `HttpStatusText`, `HttpStatusAlias`.
