<?php
declare(strict_types=1);

/*
    Legt einen Admin an oder setzt sein Passwort neu:

        php bin/create-admin.php admin@example.com "Vorname"

    Das Passwort wird zufällig erzeugt und nur einmal hier angezeigt.
    Ist die Umgebungsvariable ADMIN_PASSWORD gesetzt, gilt stattdessen dieses.
    In der Datenbank steht nur der Hash.
*/

if (PHP_SAPI !== 'cli') {
    exit(1);
}

require __DIR__ . '/../bootstrap.php';

$email = $argv[1] ?? '';
$name = $argv[2] ?? 'Admin';

if (validate_email($email) !== null) {
    fwrite(STDERR, "Aufruf: php bin/create-admin.php <e-mail> [name]\n");
    exit(1);
}

$vorgabe = env('ADMIN_PASSWORD');
$password = $vorgabe !== '' ? $vorgabe : bin2hex(random_bytes(8));

db_query(
    'INSERT INTO users (name, email, password) VALUES (?, ?, ?)
     ON DUPLICATE KEY UPDATE name = VALUES(name), password = VALUES(password)',
    [$name, $email, password_hash($password, PASSWORD_DEFAULT)]
);

echo "Admin:    $email\n";

if ($vorgabe === '') {
    echo "Passwort: $password\n";
}
