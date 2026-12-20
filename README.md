# JDZ HTTP Status

The HTTP status codes as a PHP enum, each with its reason phrase and its Symfony-style name.

## Requirements

- PHP 8.2 or higher (tested on PHP 8.2 to 8.6)

## Installation

```sh
composer require jdz/http
```

## Usage

`JDZ\Utils\HttpStatus` is a backed enum (`int`) of the status codes of the
[IANA registry](https://www.iana.org/assignments/http-status-codes/http-status-codes.xhtml).

```php
use JDZ\Utils\HttpStatus;

$status = HttpStatus::HTTP_404;
echo $status->value;       // 404
echo $status->getText();   // Not Found
echo $status->getAlias();  // HTTP_NOT_FOUND
```

### Finding a status

Each method returns the case, or throws a `\ValueError`; every match is exact (case and spaces count).

```php
HttpStatus::from(404);                   // the code (PHP's own from() / tryFrom())
HttpStatus::fromName('HTTP_404');        // the case name
HttpStatus::fromAlias('HTTP_NOT_FOUND'); // the alias; a case name is accepted too
HttpStatus::fromText('Not Found');       // the reason phrase (since 2.1.0)
```

`fromAlias()` hands what is not an alias to `fromName()`, so the message of an unknown
alias names a case: `JDZ\Utils\HttpStatus::HTTP_NOPE not found`.

### Reason phrases

They follow the registry, except:

- 413 and 422 keep their names from before RFC 9110, as Symfony has them: "Payload Too Large",
  "Unprocessable Entity" (the registry now says "Content Too Large", "Unprocessable Content");
- 418 is "I'm a teapot" (the registry lists it as unused);
- 104 and 510 carry the registry's note: "Upload Resumption Supported (TEMPORARY)",
  "Not Extended (OBSOLETE)". 3.0.0 drops the note.

## Deprecated: `HttpStatusCode`, `HttpStatusText`, `HttpStatusAlias`

The first API (1.x) has one enum per value, the same cases as `HttpStatus`, and converts between
them by case name. It still works in 2.x, is deprecated since 2.1.0 and is removed in 3.0.0:

| 2.x | With `HttpStatus` |
|---|---|
| `HttpStatusCode::HTTP_200->value` | `HttpStatus::HTTP_200->value` |
| `HttpStatusText::HTTP_200->value` | `HttpStatus::HTTP_200->getText()` |
| `HttpStatusAlias::HTTP_200->value` | `HttpStatus::HTTP_200->getAlias()` |
| `HttpStatusCode::fromHttpStatusText(HttpStatusText::from($text))` | `HttpStatus::fromText($text)` |
| `HttpStatusCode::fromHttpStatusAlias(HttpStatusAlias::from($alias))` | `HttpStatus::fromAlias($alias)` |
| `HttpStatusCode::fromName($name)` (and the two others) | `HttpStatus::fromName($name)` |

## Examples

```bash
php examples/1-basic-usage.php
php examples/2-separate-enums.php
php examples/3-comparison.php
php examples/4-api-response.php
php examples/5-dynamic-lookup.php
php examples/6-all-categories.php
php examples/7-from-alias.php
```

1. `1-basic-usage.php` — `HttpStatus`: code, text and alias from one enum.
2. `2-separate-enums.php` — the deprecated `HttpStatusCode` / `HttpStatusText` / `HttpStatusAlias` and their `from*()` conversions.
3. `3-comparison.php` — both APIs side by side, same results.
4. `4-api-response.php` — both APIs in API response classes, with error handling and JSON.
5. `5-dynamic-lookup.php` — `fromName()` at run time, the `ValueError` of an unknown name.
6. `6-all-categories.php` — every status, 1xx to 5xx.
7. `7-from-alias.php` — `fromAlias()`, and its fallback to case names.

## Testing

```sh
composer test
```

## Changelog

See [CHANGELOG.md](CHANGELOG.md); [UPGRADE.md](UPGRADE.md) lists what 3.0.0 changes.

## License

This project is licensed under the MIT License - see the LICENSE file for details.
