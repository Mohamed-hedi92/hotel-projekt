<?php
declare(strict_types=1);

/*
    Request helpers
    ===============

    request_is('post')   Prüft die HTTP-Methode.
    request('email')     Liest einen Text aus dem Formular ($_POST).
    query('id')          Liest einen Text aus der URL ($_GET).

    Fehlt der Wert oder ist er kein Text (z.B. ein Array), kommt '' zurück.
*/

function request_is(string $method) : bool
{
    return strtolower($_SERVER['REQUEST_METHOD'] ?? 'get') === strtolower($method);
}

function request(string $key) : string
{
    return input_string($_POST, $key);
}

function query(string $key) : string
{
    return input_string($_GET, $key);
}

function input_string(array $input, string $key) : string
{
    $value = $input[$key] ?? '';

    return is_string($value) ? trim($value) : '';
}
