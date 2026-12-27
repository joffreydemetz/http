<?php

declare(strict_types=1);

/**
 * Example 4: every status, by category (1xx to 5xx)
 *
 * @author Joffrey Demetz <joffrey.demetz@gmail.com>
 */

require_once __DIR__ . '/../vendor/autoload.php';

use JDZ\Utils\HttpStatus;

echo "=== Example 4: All Status Categories ===\n\n";

$categories = [1 => 'Informational', 'Success', 'Redirection', 'Client Error', 'Server Error'];

foreach ($categories as $digit => $category) {
    echo "{$digit}xx {$category}:\n";

    foreach (HttpStatus::cases() as $status) {
        if ($digit === intdiv($status->value, 100)) {
            printf("  %d - %s\n", $status->value, $status->getText());
        }
    }

    echo "\n";
}
