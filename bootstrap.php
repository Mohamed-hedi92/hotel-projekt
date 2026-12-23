<?php
declare(strict_types=1);

/*
    Wird von jeder Seite als Erstes geladen:
    Hilfsfunktionen, Session, Sicherheits-Header und Datenbankverbindung.
*/

const ROOT_PATH = __DIR__ . '/';
const LIB_PATH = ROOT_PATH . 'lib/';
const VIEW_PATH = ROOT_PATH . 'views/';

require_once LIB_PATH . 'config.php';
require_once LIB_PATH . 'session.php';
require_once LIB_PATH . 'request.php';
require_once LIB_PATH . 'response.php';
require_once LIB_PATH . 'authentication.php';
require_once LIB_PATH . 'csrf.php';
require_once LIB_PATH . 'database.php';
require_once LIB_PATH . 'validation.php';
require_once LIB_PATH . 'booking.php';
require_once LIB_PATH . 'photos.php';
require_once LIB_PATH . 'view.php';

date_default_timezone_set('Europe/Berlin');

// Auf der Kommandozeile (bin/, tests/) gibt es weder Session noch Header.
if (PHP_SAPI !== 'cli') {
    send_security_headers();
    start_session();
}

$database = db_connect(db_config());

$errors = [];
