<?php
declare(strict_types=1);

/*
    CSRF-Schutz
    ===========

    Jedes Formular enthält ein geheimes Token aus der Session. Fremde Seiten
    kennen es nicht und können deshalb keine Formulare im Namen des
    angemeldeten Benutzers abschicken.
*/

function csrf_token() : string
{
    return session('_csrf') ?? session('_csrf', bin2hex(random_bytes(32)));
}

function csrf_field() : string
{
    return '<input type="hidden" name="_csrf" value="' . e(csrf_token()) . '">';
}

function verify_csrf() : void
{
    if (!hash_equals(csrf_token(), request('_csrf'))) {
        abort(403, 'Das Formular ist abgelaufen. Bitte laden Sie die Seite neu.');
    }
}
