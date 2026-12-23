<?php
$navigation = [
    'index' => 'Startseite',
    'uberuns' => 'Über Hammamet',
    'fotos' => 'Fotos',
    'kontakt' => 'Kontakt',
];

if (auth_id() !== null) {
    $navigation['services-admin'] = 'Admin-Bereich';
}
?>
<!doctype html>
<html lang="de">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="Royal Hotel Hammamet: Zimmer am Mittelmeer ansehen und buchen.">
    <meta name="robots" content="noindex">
    <title><?= e($title) ?> | Royal Hotel</title>
    <link rel="icon" href="images/favicon.svg" type="image/svg+xml">
    <link rel="stylesheet" href="css/style.css">
    <script src="js/app.js" defer></script>
</head>
<body>
<a class="skip-link" href="#inhalt">Zum Inhalt springen</a>
<p class="demo-note"><strong>Demo:</strong> Dieses Hotel ist erfunden. Bitte keine echten Daten eingeben.</p>
<header class="site-header">
    <div class="wrap">
        <a class="brand" href="index.php">Royal Hotel <span>Hammamet</span></a>
        <button class="nav-toggle" type="button" aria-expanded="false" aria-controls="navigation">Menü</button>
        <nav id="navigation" aria-label="Hauptnavigation">
            <?php foreach ($navigation as $key => $label) : ?>
                <a href="<?= e($key) ?>.php"<?= $page === $key ? ' aria-current="page"' : '' ?>><?= e($label) ?></a>
            <?php endforeach; ?>
            <?php if (auth_id() !== null) : ?>
                <form action="logout.php" method="post">
                    <?= csrf_field() ?>
                    <button class="link-button" type="submit">Abmelden</button>
                </form>
            <?php endif; ?>
            <a class="button" href="services.php"<?= $page === 'services' ? ' aria-current="page"' : '' ?>>Zimmer buchen</a>
        </nav>
    </div>
</header>
<main id="inhalt">
<?php if ($message = flash()) : ?>
    <div class="wrap"><p class="notice" role="status"><?= e($message) ?></p></div>
<?php endif; ?>
