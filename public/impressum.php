<?php
declare(strict_types=1);

require '../bootstrap.php';

render_header('impressum', 'Impressum');
?>
<article class="wrap section text">
    <h1>Impressum</h1>
    <p>Diese Seite ist ein Übungsprojekt. Das Royal Hotel ist ein erfundenes Hotel, und alle Angaben hier sind Platzhalter.</p>
    <p>Royal Hotel<br>Musterstraße 1<br>12345 Musterstadt</p>
    <p>Vor einer echten Veröffentlichung muss hier ein vollständiges Impressum stehen.</p>
</article>
<?php render_footer(); ?>
