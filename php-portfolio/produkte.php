<?php
/*
 * produkte.php – Tabelle mit allen Produkten (Controller)
 * Die Tabelle wird automatisch aus dem Array $produkte erzeugt.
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

require 'view/top.php';
require 'view/menue.php';
?>
      <h1>Unsere Produkte</h1>
      <p>Alle <?php echo count($produkte); ?> Produkte im Überblick. Fragen dazu beantwortet Ihnen gerne unsere <a href="chatbot.php">Verkaufsberatung</a>.</p>

      <div class="tabelle-rahmen">
        <table class="produkttabelle">
          <thead>
            <tr>
              <th>Bild</th>
              <th>Name</th>
              <th>Kategorie</th>
              <th>Beschreibung</th>
              <th>Suchbegriffe</th>
              <th>Preis</th>
              <th>Rabatt</th>
              <th>Endpreis</th>
              <th>Lieferbar</th>
            </tr>
          </thead>
          <tbody>
<?php foreach ($produkte as $produkt): ?>
            <tr>
              <td><img src="img/<?php echo htmlspecialchars($produkt['bild']); ?>" alt="<?php echo htmlspecialchars($produkt['name']); ?>" width="80" height="60"></td>
              <td><strong><?php echo htmlspecialchars($produkt['name']); ?></strong></td>
              <td><?php echo htmlspecialchars($produkt['kategorie']); ?></td>
              <td><?php echo htmlspecialchars($produkt['beschreibung']); ?></td>
              <td><?php echo htmlspecialchars(implode(', ', $produkt['suchbegriffe'])); ?></td>
              <td class="zahl"><?php echo preis_formatieren($produkt['preis'], $config['waehrung']); ?></td>
              <td class="zahl"><?php echo $produkt['rabatt'] > 0 ? $produkt['rabatt'] . ' %' : '–'; ?></td>
              <td class="zahl"><strong><?php echo preis_formatieren(endpreis_berechnen($produkt), $config['waehrung']); ?></strong></td>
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
<?php
require 'view/bottom.php';
?>
