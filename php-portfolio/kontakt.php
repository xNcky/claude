<?php
/*
 * kontakt.php – Kontakt & Impressum (Controller)
 * Alle Angaben sind fiktiv.
 */

// benötigte Dateien einbinden
require_once 'config/config.php';
require_once 'model/funktionen.php';

// Hinweis für den Editor: diese Variablen werden in den eingebundenen Dateien angelegt
/** @var array $config   Konfiguration aus config/config.php */

// Angaben für die Views
$seitentitel  = 'Kontakt & Impressum';
$aktive_seite = 'kontakt.php';

// Öffnungszeiten als assoziativer Array (Tag => Uhrzeit)
$oeffnungszeiten = array
(
    'Montag – Freitag' => '10:00 – 19:00 Uhr',
    'Samstag'          => '10:00 – 16:00 Uhr',
    'Sonntag'          => 'geschlossen'
);

require 'view/top.php';
require 'view/menue.php';
?>
      <h1>Kontakt</h1>
      <div class="spalten">
        <section>
          <h2>So erreichen Sie uns</h2>
          <p>
            <?php echo htmlspecialchars($config['firmenname']); ?><br>
            Neckarstraße 42<br>
            70372 Stuttgart
          </p>
          <p>
            Telefon: 0711 123456-0<br>
            E-Mail: info@velo-neckar.example
          </p>
        </section>
        <section>
          <h2>Öffnungszeiten</h2>
          <table class="zeiten">
<?php foreach ($oeffnungszeiten as $tag => $uhrzeit): ?>
            <tr><th><?php echo $tag; ?></th><td><?php echo $uhrzeit; ?></td></tr>
<?php endforeach; ?>
          </table>
        </section>
      </div>

      <h1>Impressum</h1>
      <section>
        <p><strong>Angaben gemäß § 5 DDG</strong></p>
        <p>
          <?php echo htmlspecialchars($config['firmenname']); ?><br>
          Neckarstraße 42, 70372 Stuttgart
        </p>
        <p>
          Vertreten durch die Geschäftsführerin: Erika Muster<br>
          Registergericht: Amtsgericht Stuttgart, HRB 000000<br>
          Umsatzsteuer-ID: DE000000000
        </p>
        <p class="hinweis">
          Hinweis: Die Velo Neckar GmbH ist ein fiktives Unternehmen. Diese Website wurde als
          Portfolio-Prüfungsleistung im Modul „Einführung PHP“ an der DHBW Stuttgart erstellt.
          Alle Namen, Adressen und Produkte sind frei erfunden.
        </p>
      </section>
<?php
require 'view/bottom.php';
?>
