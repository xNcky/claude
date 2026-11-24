<?php
/*
 * Navigationsmenü
 * Die Menüpunkte stehen in einem assoziativen Array (Dateiname => Beschriftung).
 * Die aktuelle Seite ($aktive_seite aus dem Controller) wird hervorgehoben.
 */

/** @var string $aktive_seite Dateiname der aktuellen Seite aus dem Controller */
$menuepunkte = array
(
    'index.php'    => 'Startseite',
    'chatbot.php'  => 'Verkaufsberatung',
    'produkte.php' => 'Produkte',
    'kontakt.php'  => 'Kontakt & Impressum'
);
?>
        <nav class="menue">
          <ul>
<?php foreach ($menuepunkte as $datei => $beschriftung): ?>
            <li><a href="<?php echo $datei; ?>"<?php if ($datei === $aktive_seite) echo ' class="aktiv"'; ?>><?php echo htmlspecialchars($beschriftung); ?></a></li>
<?php endforeach; ?>
          </ul>
        </nav>
      </div>
    </header>
    <main class="inhalt">
