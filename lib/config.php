<?php
declare(strict_types=1);

/*
    Konfiguration
    =============

    Zugangsdaten stehen nicht im Code, sondern kommen aus Umgebungsvariablen.
    Die Standardwerte passen zu einer frischen XAMPP-Installation.
*/

function env(string $key, string $default = '') : string
{
    $value = getenv($key);

    return $value === false ? $default : $value;
}

function db_config() : array
{
    return [
        'host' => env('DB_HOST', 'localhost'),
        'port' => (int) env('DB_PORT', '3306'),
        'database' => env('DB_NAME', 'royal_hotel'),
        'username' => env('DB_USER', 'root'),
        'password' => env('DB_PASSWORD'),
    ];
}
