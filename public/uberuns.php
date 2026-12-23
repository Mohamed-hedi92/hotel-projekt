<?php
declare(strict_types=1);

require '../bootstrap.php';

render_header('uberuns', 'Über Hammamet');
?>
<article class="wrap section text">
    <h1>Über Hammamet</h1>
    <p>Hammamet liegt an der Ostküste Tunesiens, zwischen Tunis und Sousse. Die Stadt ist für ihre langen Sandstrände, ihre Gärten und den Duft von Jasmin bekannt.</p>
    <img src="images/anlage-abend.jpg" alt="Blick über die Hotelanlage zum Meer am Abend">

    <h2>Die Altstadt</h2>
    <p>Die Medina liegt direkt am Meer. In den engen Gassen gibt es kleine Läden, Cafés und die Große Moschee. Von der Festung, der Kasbah, blicken Sie über die Dächer und die Bucht.</p>

    <h2>Kultur und Küche</h2>
    <p>Im Sommer findet das Internationale Festival von Hammamet statt. Auf den Tisch kommen gegrillter Fisch, Couscous, Salate und süßes Gebäck mit Mandeln.</p>

    <h2>Ausflüge</h2>
    <ul>
        <li><strong>Tunis und Karthago:</strong> das Bardo-Museum, die Altstadt und die antiken Ruinen</li>
        <li><strong>Sousse:</strong> die Medina gehört zum UNESCO-Weltkulturerbe</li>
        <li><strong>Kairouan:</strong> die Große Moschee, eine der ältesten in Nordafrika</li>
    </ul>
</article>
<?php render_footer(); ?>
