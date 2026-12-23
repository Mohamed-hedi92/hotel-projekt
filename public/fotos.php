<?php
declare(strict_types=1);

require '../bootstrap.php';

$fotos = [
    'pool-tag.jpg' => 'Der große Pool am Tag',
    'anlage-abend.jpg' => 'Die Anlage am Abend',
    'terrasse.jpg' => 'Pool und Palmen mit Blick zum Meer',
    'pool-nacht.jpg' => 'Der beleuchtete Pool bei Nacht',
    'lounge.jpg' => 'Die Lounge',
    'dessert.jpg' => 'Süßes vom Buffet',
    'garten-abend.jpg' => 'Sonnenuntergang im Garten',
    'empfang.jpg' => 'Empfang im Spa',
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
