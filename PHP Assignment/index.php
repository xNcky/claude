<?php
// Startseite
require 'config/config.php';
require 'model/produktdaten.php';

$seitentitel = 'Startseite';
$aktive_seite = 'index';

require 'view/top.php';
require 'view/menue.php';
?>

<!-- Einleitung -->
<div id="einleitung">
  <p class="vorzeile">Raumschiffbau aus den VESD seit 2187</p>
  <h1>Schiffe, die ankommen.</h1>
  <p>
    Die <?php echo $config['firmenname']; ?> baut in ihrer Werft in Stuttgart Raumschiffe
    für jede Strecke - vom Orbit-Taxi bis zum Expeditionskreuzer.
    Alle Schiffe werden in den Vereinigten Eigenständigen Staaten Deutschlands (VESD)
    entwickelt, gebaut und getestet.
  </p>
  <p>
    <a class="knopf" href="produkte.php">Alle Raumschiffe ansehen</a>
    <a class="knopf hell" href="chatbot.php">Beratung starten</a>
  </p>
</div>

<!-- Kategorien -->
<h2>Unsere Kategorien</h2>
<div id="kacheln">
<?php
// Für jede Kategorie die Anzahl und dazugehörige Kachel ausgeben
foreach($kategorien as $schluessel => $kategorie)
{
    // Anzahl der Raumschiffe in dieser Kategorie zählen
    $anzahl = 0;
    foreach($produkte as $produkt)
    {
        if($produkt['kategorie'] == $schluessel)
        {
            $anzahl++;
        }
    }

    // Kacheln als Variabler PHP Code um kompaktheit zu gewährleisten
    echo '<a class="kachel" href="produkte.php?kategorie=' . $schluessel . '">';
    echo '<img src="img/' . $kategorie['bild'] . '" width="48" height="48" alt="' . $kategorie['name'] . '">';      
    echo '<h3>' . $kategorie['name'] . '</h3>';
    echo '<p>' . $kategorie['beschreibung'] . '</p>';
    echo '<p class="klein">' . $anzahl . ' Modelle</p>';
    echo '</a>';
}
?>
</div>

<?php
require 'view/bottom.php';
?>
