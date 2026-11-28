<?php
// Produktübersicht (Controller)
// Die Tabelle wird automatisch aus dem Array $produkte erzeugt.
require 'config/config.php';
require 'model/funktionen.php';
require 'model/produktdaten.php';

$seitentitel = 'Produkte';
$aktive_seite = 'produkte';

// Filter nach Kategorie über GET-Parameter, z. B. produkte.php?kategorie=kreuzer
$filter = '';
if(isset($_GET['kategorie']) && isset($kategorien[$_GET['kategorie']]))
{
    $filter = $_GET['kategorie'];
}

require 'view/top.php';
require 'view/menue.php';
?>

<h1>Unsere Raumschiffe</h1>
<p>Alle Preise in Euro. Rabatte sind im Endpreis bereits abgezogen.</p>

<!-- Filter nach Kategorie -->
<p id="filter">
  <a href="produkte.php" <?php if($filter == '') { echo 'class="aktiv"'; } ?>>Alle</a>
<?php
foreach($kategorien as $schluessel => $kategorie)
{
    echo '<a href="produkte.php?kategorie=' . $schluessel . '"';
    if($filter == $schluessel)
    {
        echo ' class="aktiv"';
    }
    echo '>' . $kategorie['name'] . '</a>';
}   // Anzeige welche Kategorie ausgewählt ist
?>
</p>

<!-- Produkttabelle -->
<table id="produkttabelle">
  <tr>
    <th>Kategorie</th>
    <th>Modell</th>
    <th class="zahl">Besatzung</th>
    <th class="zahl">Reichweite</th>
    <th class="zahl">Preis</th>
    <th class="zahl">Rabatt</th>
    <th class="zahl">Endpreis</th>
    <th>Verfügbarkeit</th>
  </tr>
<?php
foreach($produkte as $produkt)
{
    // Produkte anderer Kategorien überspringen, falls ein Filter gesetzt ist
    if($filter == '' || $produkt['kategorie'] == $filter)
    {
        $kategorie = $kategorien[$produkt['kategorie']];
        $endpreis = endpreis_berechnen($produkt['preis'], $produkt['rabatt']);  // Endpreis berechnen

        // Dynamisches Eintragen der Produkte aus den Produktdaten nach Kategorien
        echo '<tr>';
        echo '<td class="kategorie"><img src="img/' . $kategorie['bild'] . '" width="22" height="22" alt="">' . $kategorie['name'] . '</td>';
        echo '<td><b>' . $produkt['name'] . '</b></td>';
        echo '<td class="zahl">' . $produkt['besatzung'] . '</td>';
        echo '<td class="zahl">' . $produkt['reichweite'] . ' Lj</td>';
        echo '<td class="zahl">' . preis_formatieren($produkt['preis']) . '</td>';

        // falls rabatt in Prozent, falls nicht -
        if($produkt['rabatt'] > 0)
        {
            echo '<td class="zahl">' . $produkt['rabatt'] . ' %</td>';
        }
        else
        {
            echo '<td class="zahl">-</td>';
        }

        // Endpreis in Euro ausgeben
        echo '<td class="zahl"><b>' . preis_formatieren($endpreis) . '</b></td>';

        // Angabe ob Schiff verfügbar oder nicht
        if($produkt['verfuegbar'])
        {
            echo '<td class="lieferbar">lieferbar</td>';
        }
        else
        {
            echo '<td class="ausverkauft">ausverkauft</td>';
        }

        echo '</tr>';
    }
}
?>
</table>

<?php
require 'view/bottom.php';
?>
