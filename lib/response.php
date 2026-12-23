<?php
declare(strict_types=1);

/*
    Response helpers
    ================
*/

// 303: Der Browser lädt die Zielseite mit GET. So löst Neuladen
// nach einer Buchung keine zweite Buchung aus.
function redirect(string $url, int $response_code = 303) : never
{
    header("Location: $url", true, $response_code);
    exit();
}

function abort(int $status_code, string $message) : never
{
    http_response_code($status_code);
    header('Content-Type: text/plain; charset=UTF-8');
    echo $message;
    exit();
}

function send_security_headers() : void
{
    header("Content-Security-Policy: default-src 'self'; frame-ancestors 'none'; form-action 'self'; base-uri 'self'");
    header('X-Content-Type-Options: nosniff');
    header('Referrer-Policy: same-origin');
}
