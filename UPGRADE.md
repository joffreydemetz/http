# Upgrade Guide

## From 2.x to 3.0.0

3.0.0 requires **PHP 8.5** and runs on 8.6. On PHP 8.2 to 8.4, stay on the 2.1 line (`^2.1`): it still gets
fixes. If you only use `HttpStatus`, the two reason phrases below are the only change.

### Removed

`HttpStatusCode`, `HttpStatusText` and `HttpStatusAlias` (deprecated since 2.1.0). `HttpStatus` has it all:

| 2.x | 3.0.0 |
|---|---|
| `HttpStatusCode::HTTP_200->value` | `HttpStatus::HTTP_200->value` |
| `HttpStatusText::HTTP_200->value` | `HttpStatus::HTTP_200->getText()` |
| `HttpStatusAlias::HTTP_200->value` | `HttpStatus::HTTP_200->getAlias()` |
| `HttpStatusText::from($text)` | `HttpStatus::fromText($text)` |
| `HttpStatusAlias::from($alias)` | `HttpStatus::fromAlias($alias)`: takes a case name (`HTTP_404`) too |
| `HttpStatusCode::fromName($name)` (and the two others) | `HttpStatus::fromName($name)` |

A conversion between them (`HttpStatusCode::fromHttpStatusText()`…) is no longer needed: every method gives
the same `HttpStatus`.

### Changed

- **Reason phrases**: 104 is "Upload Resumption Supported" and 510 "Not Extended", without the registry's
  "(TEMPORARY)" and "(OBSOLETE)" notes. Code that compares `getText()` with the old phrase, or passes it to
  `fromText()`, must use the new one.

### Also in 3.0.0

- `declare(strict_types=1)`. It applies to the package's own code: how your code calls it does not
  change.
- PHPUnit 13 for the package's own tests.
