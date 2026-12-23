<?php
declare(strict_types=1);

require '../bootstrap.php';

if (auth_id() !== null) {
    redirect('services-admin.php');
}

$input = ['email' => ''];

if (request_is('post')) {
    verify_csrf();
    $input['email'] = request('email');

    // Das Passwort wird nicht mit request() gelesen, weil trim() es verändern würde.
    $password = $_POST['password'] ?? '';

    if (is_string($password) && attempt_login($input['email'], $password)) {
        redirect('services-admin.php');
    }

    $errors['password'] = 'E-Mail oder Passwort ist falsch.';
}

render_header('login', 'Admin-Login');
?>
<section class="wrap section narrow">
    <h1>Admin-Login</h1>
    <form action="login.php" method="post" class="form">
        <?= csrf_field() ?>
        <?= input_field('email', 'E-Mail', 'email', $input, $errors, ['autocomplete' => 'username']) ?>
        <?= input_field('password', 'Passwort', 'password', [], $errors, ['autocomplete' => 'current-password']) ?>
        <button class="button" type="submit">Anmelden</button>
    </form>
</section>
<?php render_footer(); ?>
