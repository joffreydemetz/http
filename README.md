# JDZ HTTP Status

The HTTP status codes as a PHP enum, each with its reason phrase and its Symfony-style name.

## Requirements

- PHP 8.5 or higher (tested on 8.5 and 8.6); on PHP 8.2 to 8.4, use the 2.1 line (`^2.1`)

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
HttpStatus::fromText('Not Found');       // the reason phrase
```

`fromAlias()` hands what is not an alias to `fromName()`, so the message of an unknown
alias names a case: `JDZ\Utils\HttpStatus::HTTP_NOPE not found`.

### Reason phrases

They follow the registry, except:

- 413 and 422 keep their names from before RFC 9110, as Symfony has them: "Payload Too Large",
  "Unprocessable Entity" (the registry now says "Content Too Large", "Unprocessable Content");
- 418 is "I'm a teapot" (the registry lists it as unused).

The registry's notes on 104 (temporary) and 510 (obsolete) are left out.

## Examples

```bash
php examples/1-basic-usage.php
```

1. `1-basic-usage.php` — the code, reason phrase and alias of a status.
2. `2-api-response.php` — a JSON API response, success and error.
3. `3-dynamic-lookup.php` — `from()`, `fromText()` and `fromName()` at run time, and their `ValueError`.
4. `4-all-categories.php` — every status, 1xx to 5xx.
5. `5-from-alias.php` — `fromAlias()`, and its fallback to case names.

## Testing

```sh
composer test
```

## Changelog

See [CHANGELOG.md](CHANGELOG.md); [UPGRADE.md](UPGRADE.md) shows how to move from 2.x to 3.0.0.

## License

This project is licensed under the MIT License - see the LICENSE file for details.
