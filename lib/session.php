<?php
declare(strict_types=1);

/*
    Session helpers
    ===============

    start_session()          Startet die Session mit sicheren Cookie-Einstellungen.
    session()                Gibt die ganze Session zurück.
    session($key)            Liest einen Wert, null wenn er fehlt.
    session($key, $value)    Speichert einen Wert.
    session($key, null)      Löscht einen Wert.
    flash($message)          Merkt sich eine Meldung für den nächsten Seitenaufruf.
    flash()                  Liest diese Meldung und löscht sie.
*/

function start_session() : void
{
    session_set_cookie_params([
        'httponly' => true,
        'samesite' => 'Lax',
        'secure' => is_https(),
    ]);
    ini_set('session.use_strict_mode', '1');
    session_start();
}

// Hinter einem Proxy (z.B. Render) kommt HTTPS nur über diesen Header an.
function is_https() : bool
{
    return ($_SERVER['HTTPS'] ?? 'off') !== 'off'
        || ($_SERVER['HTTP_X_FORWARDED_PROTO'] ?? '') === 'https';
}

function session(?string $key = null, mixed $value = null) : mixed
{
    if (func_num_args() === 0) {
        return $_SESSION;
    }

    if (func_num_args() === 1) {
        return $_SESSION[$key] ?? null;
    }

    if ($value === null) {
        unset($_SESSION[$key]);
    } else {
        $_SESSION[$key] = $value;
    }

    return $value;
}

function flash(?string $message = null) : ?string
{
    if ($message !== null) {
        return session('_flash', $message);
    }

    $message = session('_flash');
    session('_flash', null);

    return $message;
}
