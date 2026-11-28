<?php
// Kontakt und Impressum (Controller)
require 'config/config.php';

$seitentitel = 'Kontakt';
$aktive_seite = 'kontakt';

require 'view/top.php';
require 'view/menue.php';
?>

<h1>Kontakt</h1>
<div id="spalten">
  <div class="karte">
    <h3>Verkauf und Beratung</h3>
    <p>
      Moontag bis Suntag, 08:00 - 18:00 Uhr<br>
      Telefon: +49 711 000 1234<br>
      E-Mail: verkauf@veritas-stellar.sol
    </p>
  </div>
  <div class="karte">
    <h3>Werft und Auslieferung</h3>
    <p>
      Orbitalwerft Kepler-7, Dock 3<br>
      Abholung nach Terminvereinbarung<br>
      E-Mail: werft@veritas-stellar.sol
    </p>
  </div>
</div>

<h2>Impressum</h2>
<p>
  <?php echo $config['firmenname']; ?><br>
  Sternenallee 42<br>
  70173 Stuttgart<br>
  Vereinigte Eigenständige Staaten Deutschlands (VESD)
</p>
<p>
  Vertreten durch: Dr. Elara Voss (Geschäftsführung)<br>
  Registergericht: Amtsgericht Stuttgart, HRB 000000<br>
  USt-IdNr.: VESD000000000
</p>
<p class="klein">
  Dies ist ein fiktives Unternehmen für ein Studienprojekt an der DHBW Stuttgart.
  Alle Angaben sind frei erfunden.
</p>

<?php
require 'view/bottom.php';
?>
