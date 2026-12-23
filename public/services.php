<?php
declare(strict_types=1);

require '../bootstrap.php';

$kategorien = all_categories();
$heute = new DateTimeImmutable('today');
$min_datum = $heute->format('Y-m-d');

$input = [
    'email' => '',
    'kategorie' => query('kategorie'),
    'anreise' => '',
    'abreise' => '',
    'zimmer' => '1',
    'erwachsene' => '1',
    'kinder' => '0',
];

if (request_is('post')) {
    verify_csrf();

    foreach (array_keys($input) as $field) {
        $input[$field] = request($field);
    }

    $errors = validate_booking($input, find_category($input['kategorie']), $heute);

    if (!$errors) {
        $id = save_booking($input);

        if ($id === null) {
            $errors['kategorie'] = 'In diesem Zeitraum sind nicht genug Zimmer dieser Kategorie frei.';
        } else {
            $buchung = db_first('SELECT gesamtpreis_cent FROM buchungen WHERE id = ?', [$id]);
            flash("Vielen Dank! Ihre Buchung Nr. $id ist eingetragen. Gesamtpreis: " . format_price($buchung['gesamtpreis_cent']) . '.');
            redirect('services.php');
        }
    }
}

render_header('services', 'Zimmer buchen');
?>
<section class="wrap section form-page">
    <div>
        <h1>Zimmer buchen</h1>
        <form action="services.php" method="post" class="form" data-booking>
            <?= csrf_field() ?>
            <?php require VIEW_PATH . 'booking-fields.php'; ?>
            <button class="button" type="submit">Jetzt buchen</button>
        </form>
    </div>
    <img src="images/zimmer-superior.jpg" alt="Superior-Zimmer mit Terrasse und Meerblick">
</section>
<?php render_footer(); ?>
