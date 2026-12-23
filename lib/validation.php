<?php
declare(strict_types=1);

/*
    Validierung
    ===========

    Jede Funktion gibt ein Array mit Fehlermeldungen zurück.
    Der Key ist der Name des Formularfeldes. Leeres Array = alles gültig.
*/

const MAX_NAECHTE = 30;
const MAX_ZIMMER = 10;

function parse_date(string $value) : ?DateTimeImmutable
{
    $date = DateTimeImmutable::createFromFormat('!Y-m-d', $value);

    // Der Vergleich fängt Daten wie den 31.02. ab, die PHP sonst umrechnet.
    return $date && $date->format('Y-m-d') === $value ? $date : null;
}

function parse_int(string $value, int $min, int $max) : ?int
{
    $number = filter_var($value, FILTER_VALIDATE_INT, [
        'options' => ['min_range' => $min, 'max_range' => $max],
    ]);

    return $number === false ? null : $number;
}

function validate_email(string $email) : ?string
{
    if ($email === '') {
        return 'Bitte geben Sie Ihre E-Mail-Adresse ein.';
    }

    if (strlen($email) > 255 || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        return 'Bitte geben Sie eine gültige E-Mail-Adresse ein.';
    }

    return null;
}

/*
    $kategorie ist die gewählte Zimmerkategorie aus der Datenbank oder null.
    $heute wird übergeben, damit die Funktion ohne echte Uhr testbar ist.
    Bei null (Bearbeiten im Admin-Bereich) darf die Anreise vergangen sein.
*/
function validate_booking(array $input, ?array $kategorie, ?DateTimeImmutable $heute) : array
{
    $errors = [];

    if ($error = validate_email($input['email'])) {
        $errors['email'] = $error;
    }

    if ($kategorie === null) {
        $errors['kategorie'] = 'Bitte wählen Sie eine Zimmerkategorie aus.';
    }

    $anreise = parse_date($input['anreise']);
    $abreise = parse_date($input['abreise']);

    if ($anreise === null) {
        $errors['anreise'] = 'Bitte wählen Sie ein Anreisedatum aus.';
    } elseif ($heute !== null && $anreise < $heute) {
        $errors['anreise'] = 'Die Anreise darf nicht in der Vergangenheit liegen.';
    }

    if ($abreise === null) {
        $errors['abreise'] = 'Bitte wählen Sie ein Abreisedatum aus.';
    } elseif ($anreise !== null && $abreise <= $anreise) {
        $errors['abreise'] = 'Die Abreise muss nach der Anreise liegen.';
    } elseif ($anreise !== null && count_nights($anreise, $abreise) > MAX_NAECHTE) {
        $errors['abreise'] = 'Sie können höchstens ' . MAX_NAECHTE . ' Nächte buchen.';
    }

    $zimmer = parse_int($input['zimmer'], 1, MAX_ZIMMER);
    $erwachsene = parse_int($input['erwachsene'], 1, 40);
    $kinder = parse_int($input['kinder'], 0, 40);

    if ($zimmer === null) {
        $errors['zimmer'] = 'Bitte wählen Sie 1 bis ' . MAX_ZIMMER . ' Zimmer.';
    }

    if ($erwachsene === null) {
        $errors['erwachsene'] = 'Mindestens ein Erwachsener muss anreisen.';
    }

    if ($kinder === null) {
        $errors['kinder'] = 'Bitte geben Sie die Anzahl der Kinder an (0 ist möglich).';
    }

    if ($kategorie && $zimmer && $erwachsene && $kinder !== null) {
        $plaetze = $zimmer * $kategorie['max_personen'];

        if ($erwachsene + $kinder > $plaetze) {
            $errors['zimmer'] = "Für {$zimmer} Zimmer dieser Kategorie sind höchstens {$plaetze} Personen möglich.";
        }
    }

    return $errors;
}

const ANLIEGEN = ['Feedback', 'Frage zur Buchung', 'Sonstiges'];

function validate_message(array $input) : array
{
    $errors = [];

    foreach (['vorname' => 'Ihren Vornamen', 'nachname' => 'Ihren Nachnamen'] as $field => $label) {
        if ($input[$field] === '' || mb_strlen($input[$field]) > 100) {
            $errors[$field] = "Bitte geben Sie $label ein (höchstens 100 Zeichen).";
        }
    }

    if ($error = validate_email($input['email'])) {
        $errors['email'] = $error;
    }

    if (!in_array($input['anliegen'], ANLIEGEN, true)) {
        $errors['anliegen'] = 'Bitte wählen Sie Ihr Anliegen aus.';
    }

    if ($input['nachricht'] === '' || mb_strlen($input['nachricht']) > 2000) {
        $errors['nachricht'] = 'Bitte schreiben Sie uns eine Nachricht (höchstens 2000 Zeichen).';
    }

    return $errors;
}
