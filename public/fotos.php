<?php
declare(strict_types=1);

require '../bootstrap.php';

$fotos = [
    'hero.jpg' => 'Der große Pool am Tag',
    'anlage-abend.jpg' => 'Die Anlage am Abend',
    'pool-nacht.jpg' => 'Der beleuchtete Pool bei Nacht',
    'terrasse.jpg' => 'Die Sonnenterrasse am späten Abend',
    'lobby.jpg' => 'Die Lobby',
    'lounge.jpg' => 'Die Lounge',
    'buffet.jpg' => 'Vorspeisen vom Buffet',
    'dessert.jpg' => 'Süßes zum Abschluss',
];

render_header('fotos', 'Fotos');
?>
<section class="wrap section">
    <h1>Fotos</h1>
    <div class="gallery">
        <?php foreach ($fotos as $datei => $text) : ?>
            <figure>
                <img src="images/<?= e($datei) ?>" alt="" loading="lazy">
                <figcaption><?= e($text) ?></figcaption>
            </figure>
        <?php endforeach; ?>
    </div>
</section>
<?php render_footer(); ?>
