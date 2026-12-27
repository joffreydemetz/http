<?php

declare(strict_types=1);

/**
 * Example 2: an API response
 *
 * The code goes in the status line, the reason phrase in the body.
 *
 * @author Joffrey Demetz <joffrey.demetz@gmail.com>
 */

require_once __DIR__ . '/../vendor/autoload.php';

use JDZ\Utils\HttpStatus;

echo "=== Example 2: API Response ===\n\n";

final readonly class ApiResponse
{
    public function __construct(
        private HttpStatus $status,
        private mixed $data = null,
    ) {}

    public function send(): void
    {
        // in a web request (from the command line the output has started: no header)
        if (!headers_sent()) {
            http_response_code($this->status->value);
        }

        echo json_encode([
            'status' => $this->status->value,
            'message' => $this->status->getText(),
            'data' => $this->data,
        ], JSON_PRETTY_PRINT) . "\n";
    }
}

echo "--- Success ---\n";
(new ApiResponse(HttpStatus::HTTP_200, ['user' => 'John Doe']))->send();

echo "\n--- Error ---\n";
(new ApiResponse(HttpStatus::HTTP_404))->send();
