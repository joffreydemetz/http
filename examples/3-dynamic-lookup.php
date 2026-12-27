<?php

declare(strict_types=1);

/**
 * Example 3: finding a status at run time
 *
 * By code, by reason phrase and by case name; what is not found throws a ValueError.
 *
 * @author Joffrey Demetz <joffrey.demetz@gmail.com>
 */

require_once __DIR__ . '/../vendor/autoload.php';

use JDZ\Utils\HttpStatus;

echo "=== Example 3: Dynamic Lookup ===\n\n";

$lookups = [
    'from(404)' => static fn(): HttpStatus => HttpStatus::from(404),
    "fromText('Not Found')" => static fn(): HttpStatus => HttpStatus::fromText('Not Found'),
    "fromName('HTTP_404')" => static fn(): HttpStatus => HttpStatus::fromName('HTTP_404'),
    'from(999)' => static fn(): HttpStatus => HttpStatus::from(999),
    "fromText('Nope')" => static fn(): HttpStatus => HttpStatus::fromText('Nope'),
    "fromName('HTTP_999')" => static fn(): HttpStatus => HttpStatus::fromName('HTTP_999'),
];

foreach ($lookups as $call => $lookup) {
    try {
        $status = $lookup();
        echo "✓ {$call}: {$status->value} - {$status->getText()}\n";
    } catch (\ValueError $e) {
        echo "✗ {$call}: {$e->getMessage()}\n";
    }
}
