<?php
declare(strict_types=1);

/*
    Füllt die Datenbank mit erfundenen Buchungen und Nachrichten:

        php bin/seed-demo.php

    Die Daten liegen immer in den nächsten Wochen. Das Luxus Zimmer ist
    von Tag 7 bis 10 ausgebucht, damit man die Absage ausprobieren kann.
*/

if (PHP_SAPI !== 'cli') {
    exit(1);
}

require __DIR__ . '/../bootstrap.php';

if (db_first('SELECT id FROM buchungen LIMIT 1')) {
    fwrite(STDERR, "Es gibt schon Buchungen. Es wurde nichts geändert.\n");
    exit(1);
}

$kategorien = array_column(all_categories(), 'id', 'name');
$tag = fn (int $tage) => (new DateTimeImmutable("today +$tage days"))->format('Y-m-d');

$buchungen = [
    // Gast, Kategorie, Anreise in Tagen, Abreise in Tagen, Zimmer, Erwachsene, Kinder
    ['anna', 'Doppelzimmer', 2, 6, 1, 2, 0],
    ['yusuf', 'Einzelzimmer', 3, 5, 1, 1, 0],
    ['familie.berger', 'Luxus Zimmer', 7, 10, 2, 4, 3],
    ['sofia', 'Luxus Zimmer', 7, 10, 1, 2, 1],
    ['karim', 'Superior Meerblick', 12, 19, 1, 2, 1],
    ['lena', 'Doppelzimmer', 21, 28, 2, 4, 0],
];

foreach ($buchungen as [$gast, $kategorie, $von, $bis, $zimmer, $erwachsene, $kinder]) {
    save_booking([
        'email' => "$gast@example.com",
        'kategorie' => $kategorien[$kategorie],
        'anreise' => $tag($von),
        'abreise' => $tag($bis),
        'zimmer' => $zimmer,
        'erwachsene' => $erwachsene,
        'kinder' => $kinder,
    ]);
}

db_insert('nachrichten', [
    'vorname' => 'Anna',
    'nachname' => 'Beispiel',
    'email' => 'anna@example.com',
    'anliegen' => 'Frage zur Buchung',
    'nachricht' => 'Können wir am Abreisetag das Gepäck noch bis zum Nachmittag bei Ihnen lassen?',
]);
db_insert('nachrichten', [
    'vorname' => 'Karim',
    'nachname' => 'Muster',
    'email' => 'karim@example.com',
    'anliegen' => 'Feedback',
    'nachricht' => 'Die Buchung war einfach. Wir freuen uns auf den Urlaub!',
]);

echo "Beispieldaten angelegt.\n";
