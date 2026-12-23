<?php
declare(strict_types=1);

require '../bootstrap.php';

require_login();

$kategorien = all_categories();
$min_datum = null; // Der Admin darf auch laufende und vergangene Buchungen ändern.
$bearbeiten = null;
$input = [];

if (request_is('post')) {
    verify_csrf();

    $id = (int) request('id');
    $bearbeiten = db_first('SELECT * FROM buchungen WHERE id = ?', [$id]);

    if ($bearbeiten === null) {
        flash('Diese Buchung gibt es nicht mehr.');
        redirect('services-admin.php');
    }

    if (request('action') === 'löschen') {
        db_delete('buchungen', $id);
        flash("Buchung Nr. $id wurde gelöscht.");
        redirect('services-admin.php');
    }

    foreach (['email', 'kategorie', 'anreise', 'abreise', 'zimmer', 'erwachsene', 'kinder'] as $field) {
        $input[$field] = request($field);
    }

    $errors = validate_booking($input, find_category($input['kategorie']), null);

    if (!$errors && save_booking($input, $id) === null) {
        $errors['kategorie'] = 'In diesem Zeitraum sind nicht genug Zimmer dieser Kategorie frei.';
    }

    if (!$errors) {
        flash("Buchung Nr. $id wurde gespeichert.");
        redirect('services-admin.php');
    }
} elseif (query('bearbeiten') !== '') {
    $bearbeiten = db_first('SELECT * FROM buchungen WHERE id = ?', [(int) query('bearbeiten')]);

    if ($bearbeiten !== null) {
        $input = [...$bearbeiten, 'kategorie' => $bearbeiten['kategorie_id']];
    }
}

$buchungen = db_select(
    'SELECT b.*, k.name AS kategorie
     FROM buchungen b JOIN zimmerkategorien k ON k.id = b.kategorie_id
     ORDER BY b.anreise, b.id'
);
$nachrichten = db_select('SELECT * FROM nachrichten ORDER BY erstellt_am DESC, id DESC');

render_header('services-admin', 'Admin-Bereich');
?>
<div class="wrap section">
    <h1>Admin-Bereich</h1>

    <?php if ($bearbeiten !== null) : ?>
        <section class="panel">
            <h2>Buchung Nr. <?= e($bearbeiten['id']) ?> bearbeiten</h2>
            <form action="services-admin.php" method="post" class="form" data-booking>
                <?= csrf_field() ?>
                <input type="hidden" name="id" value="<?= e($bearbeiten['id']) ?>">
                <?php require VIEW_PATH . 'booking-fields.php'; ?>
                <button class="button" type="submit" name="action" value="speichern">Änderungen speichern</button>
                <a href="services-admin.php">Abbrechen</a>
            </form>
        </section>
    <?php endif; ?>

    <section>
        <h2>Buchungen (<?= count($buchungen) ?>)</h2>
        <?php if (!$buchungen) : ?>
            <p>Noch keine Buchungen vorhanden.</p>
        <?php else : ?>
            <div class="table-scroll" tabindex="0" role="region" aria-label="Buchungen">
                <table>
                    <thead>
                        <tr><th>Nr.</th><th>E-Mail</th><th>Kategorie</th><th>Anreise</th><th>Abreise</th><th class="num">Zimmer</th><th class="num">Gäste</th><th class="num">Preis</th><th>Aktionen</th></tr>
                    </thead>
                    <tbody>
                        <?php foreach ($buchungen as $buchung) : ?>
                            <tr>
                                <td><?= e($buchung['id']) ?></td>
                                <td><?= e($buchung['email']) ?></td>
                                <td><?= e($buchung['kategorie']) ?></td>
                                <td><?= e(format_date($buchung['anreise'])) ?></td>
                                <td><?= e(format_date($buchung['abreise'])) ?></td>
                                <td class="num"><?= e($buchung['zimmer']) ?></td>
                                <td class="num"><?= e($buchung['erwachsene'] + $buchung['kinder']) ?></td>
                                <td class="num"><?= e(format_price($buchung['gesamtpreis_cent'])) ?></td>
                                <td class="actions">
                                    <a href="services-admin.php?bearbeiten=<?= e($buchung['id']) ?>">Bearbeiten</a>
                                    <form action="services-admin.php" method="post" data-confirm="Buchung Nr. <?= e($buchung['id']) ?> wirklich löschen?">
                                        <?= csrf_field() ?>
                                        <input type="hidden" name="id" value="<?= e($buchung['id']) ?>">
                                        <button class="link-button danger" type="submit" name="action" value="löschen">Löschen</button>
                                    </form>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </section>

    <section>
        <h2>Nachrichten (<?= count($nachrichten) ?>)</h2>
        <?php if (!$nachrichten) : ?>
            <p>Noch keine Nachrichten vorhanden.</p>
        <?php endif; ?>
        <?php foreach ($nachrichten as $nachricht) : ?>
            <article class="message">
                <h3><?= e($nachricht['anliegen']) ?></h3>
                <p class="meta"><?= e($nachricht['vorname'] . ' ' . $nachricht['nachname']) ?>, <?= e($nachricht['email']) ?>, <?= e(format_date($nachricht['erstellt_am'])) ?></p>
                <p><?= nl2br(e($nachricht['nachricht'])) ?></p>
            </article>
        <?php endforeach; ?>
    </section>
</div>
<?php render_footer(); ?>
