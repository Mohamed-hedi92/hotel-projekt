<?php
declare(strict_types=1);

require '../bootstrap.php';

render_header('impressum', 'Impressum');
?>
<article class="wrap section text">
    <h1>Impressum</h1>
    <p>Diese Seite ist ein Übungsprojekt. Das Royal Hotel ist ein erfundenes Hotel, und alle Angaben hier sind Platzhalter.</p>
    <p>Royal Hotel<br>Musterstraße 1<br>12345 Musterstadt</p>
    <p>Bei einem echten Hotel stünde hier ein vollständiges Impressum.</p>

    <h2>Bildnachweise</h2>
    <p>Alle Fotos stammen von Pexels und stehen unter der <a href="https://www.pexels.com/license/">Pexels-Lizenz</a>. Sie zeigen Beispiele und kein echtes Royal Hotel.</p>
    <ul>
        <?php foreach (FOTOS as $datei => [$fotograf, $nummer]) : ?>
            <li><a href="https://www.pexels.com/photo/<?= e($nummer) ?>/"><?= e($datei) ?></a>: <?= e($fotograf) ?></li>
        <?php endforeach; ?>
    </ul>
</article>
<?php render_footer(); ?>
