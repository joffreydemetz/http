# Upgrade Guide

## From 2.x to 3.0.0

3.0.0 requires **PHP 8.5**. Until you move, stay on `^2.1`: 2.1.0 runs on PHP 8.2 to 8.6 without a
deprecation and keeps receiving fixes on the `2.1` branch.

### Requirements

- `"php": ">=8.5"`; the test suite moves to PHPUnit 13.

### Strict types

Every file in `src/` declares `strict_types=1`. Your own calls are not affected: strict mode follows
the file that makes the call.

### Removed

- `HttpStatusCode`, `HttpStatusText` and `HttpStatusAlias` (deprecated in 2.1.0). Use `HttpStatus`:
  the README of 2.1 maps each use (`from()`, `fromText()`, `fromAlias()`, `fromName()`, `->value`,
  `->getText()`, `->getAlias()`).

### Changed

- **Reason phrases**: 104 is "Upload Resumption Supported" and 510 "Not Extended", without the
  registry's "(TEMPORARY)" / "(OBSOLETE)" note. Code that compares `getText()` with the old string,
  or passes it to `fromText()`, must use the new one. 413 and 422 keep "Payload Too Large" and
  "Unprocessable Entity".
