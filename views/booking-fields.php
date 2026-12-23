<?php
/*
    Felder für eine Buchung. Wird von der Buchungsseite und vom
    Admin-Bereich benutzt. Erwartet $input, $errors und $kategorien.
*/
?>
<?= input_field('email', 'E-Mail', 'email', $input, $errors, ['autocomplete' => 'email', 'maxlength' => 255]) ?>

<div class="field">
    <label for="kategorie">Zimmerkategorie</label>
    <select id="kategorie" name="kategorie" required<?= isset($errors['kategorie']) ? ' aria-invalid="true" aria-describedby="kategorie-fehler"' : '' ?>>
        <option value="">Bitte wählen</option>
        <?php foreach ($kategorien as $kategorie) : ?>
            <option value="<?= e($kategorie['id']) ?>" data-preis="<?= e($kategorie['preis_cent']) ?>"
                <?= (string) $kategorie['id'] === (string) $input['kategorie'] ? 'selected' : '' ?>>
                <?= e($kategorie['name']) ?> (<?= e(format_price($kategorie['preis_cent'])) ?> pro Nacht)
            </option>
        <?php endforeach; ?>
    </select>
    <?= error_for($errors, 'kategorie') ?>
</div>

<div class="field-row">
    <?= input_field('anreise', 'Anreise', 'date', $input, $errors, $min_datum ? ['min' => $min_datum] : []) ?>
    <?= input_field('abreise', 'Abreise', 'date', $input, $errors, $min_datum ? ['min' => $min_datum] : []) ?>
</div>

<div class="field-row">
    <?= input_field('zimmer', 'Zimmer', 'number', $input, $errors, ['min' => 1, 'max' => MAX_ZIMMER]) ?>
    <?= input_field('erwachsene', 'Erwachsene', 'number', $input, $errors, ['min' => 1, 'max' => 40]) ?>
    <?= input_field('kinder', 'Kinder', 'number', $input, $errors, ['min' => 0, 'max' => 40]) ?>
</div>

<p class="price" id="preis" aria-live="polite"></p>
