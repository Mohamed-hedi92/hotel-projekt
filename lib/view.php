<?php
declare(strict_types=1);

/*
    View helpers
    ============

    e($text)                     Bereinigt Text für die HTML-Ausgabe (Schutz vor XSS).
    error_for($errors, 'email')  Fehlermeldung zu einem Feld oder ''.
    render_header($page, $title) Seitenkopf mit Navigation.
    render_footer()              Seitenfuß.
*/

function e(mixed $value) : string
{
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}

function error_for(array $errors, string $field) : string
{
    if (!isset($errors[$field])) {
        return '';
    }

    return '<p class="field-error" id="' . e($field) . '-fehler">' . e($errors[$field]) . '</p>';
}

function format_price(int $cent) : string
{
    return number_format($cent / 100, 2, ',', '.') . ' €';
}

function format_date(string $date) : string
{
    return (new DateTimeImmutable($date))->format('d.m.Y');
}

// Formularfeld mit Beschriftung, bisherigem Wert und Fehlermeldung
function input_field(string $name, string $label, string $type, array $input, array $errors, array $attributes = []) : string
{
    $html = '';

    foreach ($attributes as $key => $value) {
        $html .= ' ' . $key . '="' . e($value) . '"';
    }

    if (isset($errors[$name])) {
        $html .= ' aria-invalid="true" aria-describedby="' . e($name) . '-fehler"';
    }

    return '<div class="field"><label for="' . e($name) . '">' . e($label) . '</label>'
        . '<input type="' . e($type) . '" id="' . e($name) . '" name="' . e($name) . '"'
        . ' value="' . e($input[$name] ?? '') . '" required' . $html . '>'
        . error_for($errors, $name) . '</div>';
}

function render_header(string $page, string $title) : void
{
    require VIEW_PATH . 'header.php';
}

function render_footer() : void
{
    require VIEW_PATH . 'footer.php';
}
