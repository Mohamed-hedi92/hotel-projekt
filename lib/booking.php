<?php
declare(strict_types=1);

/*
    Buchungslogik
    =============

    Preise werden als ganze Cent gerechnet, damit keine Rundungsfehler
    durch Kommazahlen entstehen.
*/

function count_nights(DateTimeImmutable $anreise, DateTimeImmutable $abreise) : int
{
    return (int) $anreise->diff($abreise)->format('%r%a');
}

function total_price(int $preis_cent, int $naechte, int $zimmer) : int
{
    return $preis_cent * $naechte * $zimmer;
}

/*
    Wie viele Zimmer sind in der vollsten Nacht des Zeitraums belegt?

    Es reicht nicht, alle überschneidenden Buchungen zu addieren: Zwei
    Buchungen, die nacheinander liegen, brauchen zusammen nur ein Zimmer.
    Am Abreisetag ist das Zimmer wieder frei.
*/
function peak_occupancy(array $buchungen, DateTimeImmutable $anreise, DateTimeImmutable $abreise) : int
{
    $peak = 0;

    for ($nacht = $anreise; $nacht < $abreise; $nacht = $nacht->modify('+1 day')) {
        $tag = $nacht->format('Y-m-d');
        $belegt = 0;

        foreach ($buchungen as $buchung) {
            if ($buchung['anreise'] <= $tag && $tag < $buchung['abreise']) {
                $belegt += $buchung['zimmer'];
            }
        }

        $peak = max($peak, $belegt);
    }

    return $peak;
}

function all_categories() : array
{
    return db_select('SELECT * FROM zimmerkategorien ORDER BY preis_cent');
}

function find_category(string $id) : ?array
{
    return db_first('SELECT * FROM zimmerkategorien WHERE id = ?', [(int) $id]);
}

function free_rooms(array $kategorie, DateTimeImmutable $anreise, DateTimeImmutable $abreise, int $ohne_buchung = 0) : int
{
    $buchungen = db_select(
        'SELECT anreise, abreise, zimmer FROM buchungen
         WHERE kategorie_id = ? AND anreise < ? AND abreise > ? AND id <> ?',
        [$kategorie['id'], $abreise->format('Y-m-d'), $anreise->format('Y-m-d'), $ohne_buchung]
    );

    return max(0, $kategorie['anzahl_zimmer'] - peak_occupancy($buchungen, $anreise, $abreise));
}

/*
    Speichert eine geprüfte Buchung. Mit $id wird eine bestehende geändert.
    Gibt die Id zurück oder null, wenn nicht genug Zimmer frei sind.

    Die Zeile der Kategorie wird mit FOR UPDATE gesperrt. Buchen zwei Gäste
    gleichzeitig das letzte Zimmer, wartet der zweite und bekommt eine Absage.
*/
function save_booking(array $input, int $id = 0) : ?int
{
    return db_transaction(function () use ($input, $id) {
        $kategorie = db_first(
            'SELECT * FROM zimmerkategorien WHERE id = ? FOR UPDATE',
            [(int) $input['kategorie']]
        );
        $anreise = parse_date($input['anreise']);
        $abreise = parse_date($input['abreise']);
        $zimmer = (int) $input['zimmer'];

        if (free_rooms($kategorie, $anreise, $abreise, $id) < $zimmer) {
            return null;
        }

        $data = [
            'kategorie_id' => $kategorie['id'],
            'email' => $input['email'],
            'anreise' => $input['anreise'],
            'abreise' => $input['abreise'],
            'zimmer' => $zimmer,
            'erwachsene' => (int) $input['erwachsene'],
            'kinder' => (int) $input['kinder'],
            'gesamtpreis_cent' => total_price($kategorie['preis_cent'], count_nights($anreise, $abreise), $zimmer),
        ];

        if ($id === 0) {
            return db_insert('buchungen', $data);
        }

        db_update('buchungen', $id, $data);

        return $id;
    });
}
