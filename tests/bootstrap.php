<?php
declare(strict_types=1);

// Die Tests löschen Buchungen. Deshalb laufen sie nur in einer eigenen
// Datenbank, deren Name auf "_test" endet.
if (!str_ends_with((string) getenv('DB_NAME'), '_test')) {
    fwrite(STDERR, "Bitte DB_NAME auf eine Testdatenbank setzen, z.B. royal_hotel_test.\n");
    exit(1);
}

require __DIR__ . '/../vendor/autoload.php';
require __DIR__ . '/../bootstrap.php';

$GLOBALS['database'] = $database;
