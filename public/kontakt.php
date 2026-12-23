<?php
declare(strict_types=1);

require '../bootstrap.php';

$input = ['vorname' => '', 'nachname' => '', 'email' => '', 'anliegen' => '', 'nachricht' => ''];

if (request_is('post')) {
    verify_csrf();

    foreach (array_keys($input) as $field) {
        $input[$field] = request($field);
    }

    $errors = validate_message($input);

    if (!$errors) {
        db_insert('nachrichten', $input);
        flash('Vielen Dank! Ihre Nachricht ist bei uns angekommen.');
        redirect('kontakt.php');
    }
}

render_header('kontakt', 'Kontakt');
?>
<section class="wrap section form-page">
    <div>
        <h1>Kontakt</h1>
        <form action="kontakt.php" method="post" class="form">
            <?= csrf_field() ?>
            <div class="field-row">
                <?= input_field('vorname', 'Vorname', 'text', $input, $errors, ['autocomplete' => 'given-name', 'maxlength' => 100]) ?>
                <?= input_field('nachname', 'Nachname', 'text', $input, $errors, ['autocomplete' => 'family-name', 'maxlength' => 100]) ?>
            </div>
            <?= input_field('email', 'E-Mail', 'email', $input, $errors, ['autocomplete' => 'email', 'maxlength' => 255]) ?>

            <div class="field">
                <label for="anliegen">Anliegen</label>
                <select id="anliegen" name="anliegen" required>
                    <option value="">Bitte wählen</option>
                    <?php foreach (ANLIEGEN as $anliegen) : ?>
                        <option<?= $anliegen === $input['anliegen'] ? ' selected' : '' ?>><?= e($anliegen) ?></option>
                    <?php endforeach; ?>
                </select>
                <?= error_for($errors, 'anliegen') ?>
            </div>

            <div class="field">
                <label for="nachricht">Ihre Nachricht</label>
                <textarea id="nachricht" name="nachricht" rows="7" maxlength="2000" required><?= e($input['nachricht']) ?></textarea>
                <?= error_for($errors, 'nachricht') ?>
            </div>

            <button class="button" type="submit">Nachricht senden</button>
        </form>
    </div>
    <img src="images/lobby.jpg" alt="Lobby mit Sesseln und Pflanzen">
</section>
<?php render_footer(); ?>
