<?php
declare(strict_types=1);

require '../bootstrap.php';

if (request_is('post')) {
    verify_csrf();
    logout();
}

redirect('index.php');
