<?php
/*
 * index.php – Homepage (Controller)
 */

// benötigte Dateien einbinden
require_once 'config/config.php';
require_once 'model/produktdaten.php';
require_once 'model/funktionen.php';

// Hinweis für den Editor: diese Variablen werden in den eingebundenen Dateien angelegt
/** @var array $config   Konfiguration aus config/config.php */
/** @var array $produkte Produktdaten aus model/produktdaten.php */

// Angaben für die Views
$seitentitel  = 'Startseite';
$aktive_seite = 'index.php';

// Angebote ermitteln: alle verfügbaren Produkte mit Rabatt
$angebote = array();
foreach ($produkte as $produkt)
{
    if ($produkt['rabatt'] > 0 && $produkt['verfuegbar'])
    {
        $angebote[] = $produkt;
    }
}

// Schnellsuche: Links zur Produktseite mit fertigen Suchkriterien (GET-Parameter => Beschriftung)
$schnellsuche = array
(
    'mitfahrer=1'                    => 'Mit Platz für Mitfahrer',
    'mitfahrer=2&einsatz=Familie'    => 'Für Familien mit 2 Kindern',
    'elektrisch=on'                  => 'Alle E-Bikes',
    'einsatz=Pendeln&max_preis=1000' => 'Pendeln unter 1.000 EUR',
    'einsatz=Gelände'                => 'Für das Gelände',
    'max_gewicht=12'                 => 'Leichte Räder bis 12 kg',
    'nur_angebote=on'                => 'Alle Angebote'
);

require 'view/top.php';
require 'view/menue.php';
?>
      <section class="buehne">
        <h1>Dein Fahrrad. Dein Weg.</h1>
        <p>
          Seit 1998 ist Velo Neckar Ihr Fahrradfachgeschäft in Stuttgart-Bad Cannstatt.
          Ob Stadtrad, E-Bike, Lastenrad oder Rennrad – wir finden das passende Rad für Sie.
        </p>
        <a class="knopf" href="chatbot.php">Jetzt beraten lassen</a>
      </section>

      <section>
        <h2>Schnellsuche</h2>
        <ul class="kriterien">
<?php foreach ($schnellsuche as $link => $beschriftung): ?>
          <li><a href="produkte.php?<?php echo $link; ?>"><?php echo htmlspecialchars($beschriftung); ?></a></li>
<?php endforeach; ?>
        </ul>
      </section>

      <section>
        <h2>Unsere aktuellen Angebote</h2>
        <div class="karten">
<?php foreach ($angebote as $produkt): ?>
          <article class="karte">
            <img src="img/<?php echo htmlspecialchars($produkt['bild']); ?>" alt="<?php echo htmlspecialchars($produkt['name']); ?>">
            <h3><?php echo htmlspecialchars($produkt['name']); ?></h3>
            <p><?php echo htmlspecialchars($produkt['beschreibung']); ?></p>
            <p class="preis">
              <del><?php echo preis_formatieren($produkt['preis'], $config['waehrung']); ?></del>
              <strong><?php echo preis_formatieren(endpreis_berechnen($produkt), $config['waehrung']); ?></strong>
              <span class="rabatt">-<?php echo $produkt['rabatt']; ?> %</span>
            </p>
          </article>
<?php endforeach; ?>
        </div>
      </section>

      <section class="vorteile">
        <div>
          <h3>Persönliche Beratung</h3>
          <p>Im Laden oder online mit unserer digitalen Verkaufsberaterin Vera – rund um die Uhr.</p>
        </div>
        <div>
          <h3>Eigene Werkstatt</h3>
          <p>Inspektion, Reparatur und E-Bike-Service vom Meisterbetrieb, meist am selben Tag.</p>
        </div>
        <div>
          <h3>Probefahrt</h3>
          <p>Alle vorrätigen Räder können Sie ohne Termin auf unserer Teststrecke ausprobieren.</p>
        </div>
      </section>
<?php
require 'view/bottom.php';
?>
