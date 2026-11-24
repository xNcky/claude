<?php
/*
 * produkte.php – Tabelle mit allen Produkten und Filterformular (Controller)
 * Die Tabelle wird automatisch aus dem Array $produkte erzeugt.
 * Die Suchkriterien werden per GET übergeben, z. B. produkte.php?mitfahrer=2
 */

// benötigte Dateien einbinden
require_once 'config/config.php';
require_once 'model/produktdaten.php';
require_once 'model/funktionen.php';

// Hinweis für den Editor: diese Variablen werden in den eingebundenen Dateien angelegt
/** @var array $config   Konfiguration aus config/config.php */
/** @var array $produkte Produktdaten aus model/produktdaten.php */

// Angaben für die Views
$seitentitel  = 'Produkte';
$aktive_seite = 'produkte.php';

// Werte für die Auswahllisten im Filterformular
$kategorien      = werte_sammeln($produkte, 'kategorie');
$einsatzbereiche = werte_sammeln($produkte, 'einsatz');
$sortierungen    = array
(
    'name'       => 'Name (A–Z)',
    'preis_auf'  => 'Preis aufsteigend',
    'preis_ab'   => 'Preis absteigend',
    'gewicht'    => 'Gewicht (leichteste zuerst)',
    'reichweite' => 'Reichweite (größte zuerst)'
);

// Suchkriterien aus dem Formular lesen, Produkte filtern und sortieren
$kriterien  = kriterien_aus_formular($_GET);
$sortierung = isset($_GET['sortierung']) && isset($sortierungen[$_GET['sortierung']]) ? $_GET['sortierung'] : 'name';
$treffer    = produkte_sortieren(produkte_filtern($produkte, $kriterien), $sortierung);

/*
 * Kleine Hilfsfunktion für das Formular: liefert den bisher eingegebenen Wert
 * eines Feldes (oder einen leeren String), damit er nach dem Absenden stehen bleibt.
 */
function feldwert($feld)
{
    return isset($_GET[$feld]) ? htmlspecialchars($_GET[$feld]) : '';
}

require 'view/top.php';
require 'view/menue.php';
?>
      <h1>Unsere Produkte</h1>
      <p>Finden Sie mit den Suchkriterien das passende Rad. Fragen dazu beantwortet Ihnen gerne unsere <a href="chatbot.php">Verkaufsberatung</a>.</p>

      <form class="filter" method="get" action="produkte.php">
        <label>Suchbegriff
          <input type="text" name="suchtext" value="<?php echo feldwert('suchtext'); ?>" placeholder="z. B. Helm">
        </label>
        <label>Kategorie
          <select name="kategorie">
            <option value="">alle</option>
<?php foreach ($kategorien as $kategorie): ?>
            <option<?php if (feldwert('kategorie') === htmlspecialchars($kategorie)) echo ' selected'; ?>><?php echo htmlspecialchars($kategorie); ?></option>
<?php endforeach; ?>
          </select>
        </label>
        <label>Einsatzbereich
          <select name="einsatz">
            <option value="">alle</option>
<?php foreach ($einsatzbereiche as $einsatz): ?>
            <option<?php if (feldwert('einsatz') === htmlspecialchars($einsatz)) echo ' selected'; ?>><?php echo htmlspecialchars($einsatz); ?></option>
<?php endforeach; ?>
          </select>
        </label>
        <label>Preis bis (EUR)
          <input type="number" name="max_preis" min="0" step="50" value="<?php echo feldwert('max_preis'); ?>">
        </label>
        <label>Mitfahrer (mind.)
          <input type="number" name="mitfahrer" min="0" max="4" value="<?php echo feldwert('mitfahrer'); ?>">
        </label>
        <label>Ihre Körpergröße (cm)
          <input type="number" name="koerpergroesse" min="100" max="220" value="<?php echo feldwert('koerpergroesse'); ?>">
        </label>
        <label>Gewicht bis (kg)
          <input type="number" name="max_gewicht" min="0" step="0.5" value="<?php echo feldwert('max_gewicht'); ?>">
        </label>
        <label>Reichweite ab (km)
          <input type="number" name="min_reichweite" min="0" step="10" value="<?php echo feldwert('min_reichweite'); ?>">
        </label>
        <label>Gänge (mind.)
          <input type="number" name="min_gaenge" min="0" value="<?php echo feldwert('min_gaenge'); ?>">
        </label>
        <label>Sortierung
          <select name="sortierung">
<?php foreach ($sortierungen as $wert => $beschriftung): ?>
            <option value="<?php echo $wert; ?>"<?php if ($wert === $sortierung) echo ' selected'; ?>><?php echo $beschriftung; ?></option>
<?php endforeach; ?>
          </select>
        </label>
        <div class="filter-haken">
          <label><input type="checkbox" name="elektrisch"<?php if (isset($kriterien['elektrisch'])) echo ' checked'; ?>> mit Elektromotor</label>
          <label><input type="checkbox" name="nur_lieferbar"<?php if (isset($kriterien['nur_lieferbar'])) echo ' checked'; ?>> nur sofort lieferbar</label>
          <label><input type="checkbox" name="nur_angebote"<?php if (isset($kriterien['nur_angebote'])) echo ' checked'; ?>> nur Angebote</label>
        </div>
        <div class="filter-knoepfe">
          <input type="submit" value="Suchen">
          <a href="produkte.php">Filter zurücksetzen</a>
        </div>
      </form>

      <p>
        <strong><?php echo count($treffer); ?> von <?php echo count($produkte); ?> Produkten</strong>
<?php if (count($kriterien) > 0): ?>
        passen zu: <?php echo htmlspecialchars(implode(', ', kriterien_als_text($kriterien, $config['waehrung']))); ?>
<?php endif; ?>
      </p>

<?php if (count($treffer) === 0): ?>
      <p class="fehler">Leider passt kein Produkt zu allen Suchkriterien. Lassen Sie ein Kriterium weg oder fragen Sie unsere <a href="chatbot.php">Verkaufsberatung</a>.</p>
<?php else: ?>
      <div class="tabelle-rahmen">
        <table class="produkttabelle">
          <thead>
            <tr>
              <th>Bild</th>
              <th>Name</th>
              <th>Kategorie</th>
              <th>Einsatz</th>
              <th>Mitfahrer</th>
              <th>Antrieb</th>
              <th>Gewicht</th>
              <th>Zuladung</th>
              <th>Gänge</th>
              <th>Laufrad</th>
              <th>Körpergröße</th>
              <th>Farben</th>
              <th>Garantie</th>
              <th>Preis</th>
              <th>Endpreis</th>
              <th>Lieferbar</th>
            </tr>
          </thead>
          <tbody>
<?php foreach ($treffer as $produkt): ?>
            <tr>
              <td><img src="img/<?php echo htmlspecialchars($produkt['bild']); ?>" alt="<?php echo htmlspecialchars($produkt['name']); ?>" width="80" height="60"></td>
              <td>
                <strong><?php echo htmlspecialchars($produkt['name']); ?></strong><br>
                <span class="hinweis"><?php echo htmlspecialchars($produkt['beschreibung']); ?></span>
              </td>
              <td><?php echo htmlspecialchars($produkt['kategorie']); ?></td>
              <td><?php echo htmlspecialchars(implode(', ', $produkt['einsatz'])); ?></td>
              <td class="zahl"><?php echo $produkt['mitfahrer']; ?></td>
              <td><?php echo $produkt['elektrisch'] ? 'Elektro, ' . $produkt['reichweite'] . ' km' : 'ohne Motor'; ?></td>
              <td class="zahl"><?php echo wert_anzeigen($produkt['gewicht'], 'kg'); ?></td>
              <td class="zahl"><?php echo wert_anzeigen($produkt['zuladung'], 'kg'); ?></td>
              <td class="zahl"><?php echo wert_anzeigen($produkt['gaenge']); ?></td>
              <td class="zahl"><?php echo wert_anzeigen($produkt['laufrad'], 'Zoll'); ?></td>
              <td class="zahl"><?php echo $produkt['groesse_bis'] > 0 ? $produkt['groesse_von'] . '–' . $produkt['groesse_bis'] . ' cm' : '–'; ?></td>
              <td><?php echo htmlspecialchars(implode(', ', $produkt['farben'])); ?></td>
              <td class="zahl"><?php echo $produkt['garantie']; ?> J.</td>
              <td class="zahl"><?php echo preis_formatieren($produkt['preis'], $config['waehrung']); ?></td>
              <td class="zahl">
                <strong><?php echo preis_formatieren(endpreis_berechnen($produkt), $config['waehrung']); ?></strong>
<?php if ($produkt['rabatt'] > 0): ?>
                <br><span class="rabatt">-<?php echo $produkt['rabatt']; ?> %</span>
<?php endif; ?>
              </td>
              <td>
<?php if ($produkt['verfuegbar']): ?>
                <span class="status ja">lieferbar</span>
<?php else: ?>
                <span class="status nein">nicht vorrätig</span>
<?php endif; ?>
              </td>
            </tr>
<?php endforeach; ?>
          </tbody>
        </table>
      </div>
<?php endif; ?>
<?php
require 'view/bottom.php';
?>
