<?php
declare(strict_types=1);

require '../bootstrap.php';

render_header('datenschutz', 'Datenschutz');
?>
<article class="wrap section text">
    <h1>Datenschutz</h1>
    <p>Diese Seite ist ein Übungsprojekt. Bitte geben Sie keine echten persönlichen Daten ein.</p>
    <h2>Welche Daten gespeichert werden</h2>
    <ul>
        <li><strong>Buchung:</strong> E-Mail, Zimmerkategorie, Zeitraum und Anzahl der Gäste</li>
        <li><strong>Kontakt:</strong> Name, E-Mail, Anliegen und Nachricht</li>
    </ul>
    <h2>Cookies und externe Dienste</h2>
    <p>Die Seite setzt nur ein technisch notwendiges Session-Cookie. Schriften, Bilder und Skripte kommen vom eigenen Server.</p>
    <p>Vor einer echten Veröffentlichung muss hier eine vollständige Datenschutzerklärung stehen.</p>
</article>
<?php render_footer(); ?>
