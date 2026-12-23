<?php
declare(strict_types=1);

require '../bootstrap.php';

$kategorien = all_categories();

render_header('index', 'Startseite');
?>
<section class="hero">
    <div class="wrap">
        <h1>Ihr Urlaub am Mittelmeer</h1>
        <p>Pools, Palmen und der Strand von Yasmine Hammamet gleich nebenan.</p>
        <a class="button" href="services.php">Zimmer buchen</a>
    </div>
</section>

<section class="wrap section">
    <h2>Unsere Zimmer</h2>
    <div class="rooms">
        <?php foreach ($kategorien as $kategorie) : ?>
            <article class="room">
                <img src="images/<?= e($kategorie['bild']) ?>" alt="<?= e($kategorie['name']) ?>" loading="lazy">
                <div>
                    <h3><?= e($kategorie['name']) ?></h3>
                    <p><?= e($kategorie['beschreibung']) ?></p>
                    <p class="room-facts">Bis <?= e($kategorie['max_personen']) ?> <?= $kategorie['max_personen'] === 1 ? 'Person' : 'Personen' ?>,
                        <strong><?= e(format_price($kategorie['preis_cent'])) ?></strong> pro Nacht</p>
                    <a href="services.php?kategorie=<?= e($kategorie['id']) ?>"><?= e($kategorie['name']) ?> buchen</a>
                </div>
            </article>
        <?php endforeach; ?>
    </div>
</section>

<section class="band">
    <div class="wrap split">
        <img src="images/buffet.jpg" alt="Frische Vorspeisen am Buffet" loading="lazy">
        <div>
            <h2>Essen und Entspannen</h2>
            <p>Vier Restaurants und zwei Snackbars servieren regionale Spezialitäten, Meeresfrüchte und italienische Küche. Danach wartet das Spa mit Massagen und Behandlungen.</p>
            <dl class="hours">
                <dt>Mittagessen</dt><dd>12:00 bis 13:30 Uhr</dd>
                <dt>Abendessen</dt><dd>19:30 bis 20:30 Uhr</dd>
            </dl>
            <p>Für den Abend empfehlen wir eine Reservierung.</p>
        </div>
    </div>
</section>

<section class="wrap section split">
    <div>
        <h2>Feiern und Tagen</h2>
        <p>Unsere Konferenzräume bieten Platz für Besprechungen, Vorträge und Familienfeiern. Schreiben Sie uns, was Sie planen.</p>
        <a href="kontakt.php">Kontakt aufnehmen</a>
    </div>
    <img src="images/konferenz.jpg" alt="Konferenzraum mit Stuhlreihen" loading="lazy">
</section>
<?php render_footer(); ?>
