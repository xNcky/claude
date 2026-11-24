<?php
/*
 * chatbot.php – der Chatbot-Assistent (Controller)
 *
 * Ablauf:
 *  1) Eingabe des Kunden aus dem Webformular lesen
 *  2) Eingabe nach Produktnamen, Suchbegriffen und Suchkriterien durchsuchen
 *     (z. B. Preisgrenze, Anzahl Mitfahrer, Körpergröße, Elektromotor)
 *  3) System Prompt um die Wünsche und die passenden Produkte erweitern
 *  4) Anfrage an das Large Language Model (OpenRouter oder Ollama) senden
 *  5) Frage und Antwort ausgeben
 */

// benötigte Dateien einbinden
require_once 'config/config.php';
require_once 'model/produktdaten.php';
require_once 'model/funktionen.php';

// Hinweis für den Editor: diese Variablen werden in den eingebundenen Dateien angelegt
/** @var array $config   Konfiguration aus config/config.php */
/** @var array $produkte Produktdaten aus model/produktdaten.php */

// Angaben für die Views
$seitentitel  = 'Verkaufsberatung';
$aktive_seite = 'chatbot.php';

// Startwerte
$eingabe            = '';
$antwort            = null;
$fehlermeldung      = null;
$gefundene_produkte = array();
$kriterien          = array();

// Formular wurde abgeschickt
if (isset($_POST['prompt']))
{
    $eingabe = trim($_POST['prompt']);

    if ($eingabe === '')
    {
        $fehlermeldung = 'Bitte geben Sie eine Frage ein.';
    }
    else
    {
        // 2) Produktsuche und Suchkriterien in der Eingabe
        $suche              = produkte_finden($eingabe, $produkte);
        $gefundene_produkte = $suche['produkte'];
        $kriterien          = $suche['kriterien'];

        // 3) System Prompt erweitern
        $system_prompt = system_prompt_erstellen($config['system_prompt'], $produkte, $gefundene_produkte, $config['waehrung'], $kriterien);

        // 4) Anfrage an das LLM
        $ergebnis = llm_anfrage($eingabe, $system_prompt, $config);

        if ($ergebnis['fehler'] !== null)
        {
            $fehlermeldung = $ergebnis['fehler'];
        }
        else
        {
            $antwort = $ergebnis['antwort'];
        }
    }
}

require 'view/top.php';
require 'view/menue.php';
?>
      <h1>Verkaufsberatung</h1>
      <p>
        Hallo, ich bin <strong>Vera</strong>, Ihre digitale Verkaufsberaterin.
        Fragen Sie mich zu unseren Fahrrädern und unserem Zubehör – zum Beispiel:
        „Was kostet das Lastesel Cargo?“, „Habt ihr ein Rennrad unter 2.000 Euro?“ oder
        „Ich suche ein E-Bike für 2 Kinder“.
      </p>

      <form class="chatformular" method="post" action="chatbot.php">
        <label for="prompt">Ihre Frage:</label>
        <div class="eingabezeile">
          <input id="prompt" name="prompt" maxlength="500" autocomplete="off" autofocus
                 value="<?php echo htmlspecialchars($eingabe); ?>"
                 placeholder="z. B. Ich suche ein E-Bike für den Weg zur Arbeit">
          <input type="submit" value="Fragen">
        </div>
        <p class="hinweis">Die Antwort kann je nach Modell einige Sekunden dauern.</p>
      </form>

<?php if ($fehlermeldung !== null): ?>
      <p class="fehler"><?php echo htmlspecialchars($fehlermeldung); ?></p>
<?php endif; ?>

<?php if ($antwort !== null): ?>
      <div class="chatverlauf">
        <div class="nachricht kunde">
          <span class="absender">Sie</span>
          <p><?php echo nl2br(htmlspecialchars($eingabe)); ?></p>
        </div>
        <div class="nachricht bot">
          <span class="absender">Vera</span>
          <p><?php echo nl2br(htmlspecialchars($antwort)); ?></p>
        </div>
      </div>
<?php endif; ?>

<?php if (count($kriterien) > 0): ?>
      <section>
        <h2>Erkannte Suchkriterien</h2>
        <ul class="kriterien">
<?php foreach (kriterien_als_text($kriterien, $config['waehrung']) as $kriterium): ?>
          <li><?php echo htmlspecialchars($kriterium); ?></li>
<?php endforeach; ?>
        </ul>
      </section>
<?php endif; ?>

<?php if (count($gefundene_produkte) > 0): ?>
      <section>
        <h2>Passende Produkte</h2>
        <div class="karten klein">
<?php foreach ($gefundene_produkte as $produkt): ?>
          <article class="karte">
            <img src="img/<?php echo htmlspecialchars($produkt['bild']); ?>" alt="<?php echo htmlspecialchars($produkt['name']); ?>">
            <h3><?php echo htmlspecialchars($produkt['name']); ?></h3>
            <p class="preis"><strong><?php echo preis_formatieren(endpreis_berechnen($produkt), $config['waehrung']); ?></strong></p>
            <p class="hinweis">
              <?php echo htmlspecialchars($produkt['kategorie']); ?>
              &middot; <?php echo $produkt['elektrisch'] ? 'Elektro, ' . $produkt['reichweite'] . ' km' : 'ohne Motor'; ?>
<?php if ($produkt['mitfahrer'] > 0): ?>
              &middot; <?php echo $produkt['mitfahrer']; ?> Mitfahrer
<?php endif; ?>
              &middot; <?php echo $produkt['verfuegbar'] ? 'lieferbar' : 'nicht vorrätig'; ?>
            </p>
          </article>
<?php endforeach; ?>
        </div>
      </section>
<?php endif; ?>
<?php
require 'view/bottom.php';
?>
