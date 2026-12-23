<?php
declare(strict_types=1);

/*
    Authentication helpers
    ======================

    attempt_login($email, $password)   Prüft die Daten und meldet an.
    login($user) / logout()            Meldet an bzw. ab.
    auth_id()                          Id des angemeldeten Benutzers oder null.
    require_login()                    Schützt eine Seite vor Gästen.
*/

// Hash eines zufälligen Wertes: Damit dauert die Prüfung bei unbekannter
// E-Mail genauso lange und verrät nicht, welche Adressen existieren.
const DUMMY_HASH = '$2y$10$oCzhbJjCMmRGSAa9u6Fn/e3dFPedvJ6.kRX6g2MOZMIgr7zu5JVg.';

function attempt_login(string $email, string $password) : bool
{
    $user = db_first('SELECT id, name, password FROM users WHERE email = ?', [$email]);

    if (!password_verify($password, $user['password'] ?? DUMMY_HASH) || !$user) {
        return false;
    }

    login($user);

    return true;
}

function login(array $user) : void
{
    // Neue Session-Id nach dem Login (gegen Session Fixation)
    session_regenerate_id(true);
    session('_user', ['id' => $user['id'], 'name' => $user['name']]);
}

function logout() : void
{
    session('_user', null);
    session('_csrf', null);
    session_regenerate_id(true);
}

function auth_id() : ?int
{
    return session('_user')['id'] ?? null;
}

function require_login() : void
{
    if (auth_id() === null) {
        redirect('login.php');
    }
}
