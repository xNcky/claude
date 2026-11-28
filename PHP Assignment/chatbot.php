<?php
require 'config/config.php';
require 'model/funktionen.php';
require 'model/produktdaten.php';

$seitentitel = 'Beratung';      // Seitentitel
$aktive_seite = 'chatbot';      // als aktiv gekennzeichnete Seite

$frage = '';                    // Deklarierung der Frage (Prompt für die KI)
$antwort = '';                  // Deklariereung des Outputs der KI
$gefundene_produkte = array();  // gefundene Produkte aus den Funktionen
$kriterien = array();           // erkannte Suchkriterien (Preis, Besatzung, ...)

// gewählter Anbieter: aus dem Formular, sonst Standardwert aus der Konfiguration
// ollame oder openrouter
$anbieter = $config['llm_anbieter'];    // Standardanbieter aus Config
if(isset($_POST['anbieter']))
{
    if($_POST['anbieter'] == 'ollama' || $_POST['anbieter'] == 'openrouter')        // Festlegen des Anbieters über Bubble unter Eingabefeld
    {
        $anbieter = $_POST['anbieter'];
    }
}

if(isset($_POST['prompt']) && trim($_POST['prompt']) != '')
{
    $frage = trim($_POST['prompt']);                    // Prompt aus dem Formular (eingabe) der später an die KI geht

    // 1) Prompt nach Zahlen und Kennwörtern durchsuchen (Preis, Besatzung, Verfügbarkeit, Rabatt)
    $kriterien = suchkriterien_ermitteln($frage, $produkte, $config);

    // 2) Prompt nach Produktnamen und Suchbegriffen (auch der Kategorien) durchsuchen,
    //    eingegrenzt durch die Suchkriterien aus Schritt 1
    $gefundene_produkte = produkte_suchen($frage, $produkte, $kategorien, $kriterien);

    // 3) System Prompt um die Informationen der gefundenen Produkte erweitern
    //    (oder um die Standardnachricht, falls kein Raumschiff passt)
    $system_prompt = system_prompt_erweitern($config['system_prompt'], $gefundene_produkte, $kategorien, $kriterien, $config);

    // 4) Anfrage an Ollama oder OpenRouter (je nach Auswahl)
    if($anbieter == 'openrouter')       // Logik für Openrouter
    {
        $payload = array
        (
            'messages' => array
            (
                array
                (
                    'role' => 'system',
                    'content' => $system_prompt
                ),
                array
                (
                    'role' => 'user',
                    'content' => $frage
                )
            ),
            'model' => $config['openrouter_model'],
            // Reasoning ("Nachdenken" vor der Antwort) ein- oder ausschalten
            'reasoning' => array('enabled' => $config['openrouter_reasoning'])
        );
        $result = openrouter_api_call($payload, $config['openrouter_url'], $config['openrouter_api_key']);  // Rückgabe von Openrouter

        if(isset($result['choices'][0]['message']['content']))      // wenn Rückgabe sinnvoll ist es die Antwort formattieren
        {
            $antwort = $result['choices'][0]['message']['content'];
        }
        elseif(isset($result['error']['message']))                  // falls Rückgabe ein Error ist
        {
            // Fehlermeldung von OpenRouter anzeigen, z. B. bei fehlendem API-Key
            $antwort = 'Fehler von OpenRouter: ' . $result['error']['message']
                . ' (Bitte den API-Key in config/config.php prüfen.)';
        }
    }
    else        // Logik für Ollama
    {
        $payload = array
        (
            'model' => $config['ollama_model'],
            'system' => $system_prompt,
            'prompt' => $frage,
            'stream' => false,
            // niedrige Temperatur: das Modell antwortet sachlicher und erfindet weniger
            'options' => array('temperature' => 0.2)
        );
        $result = ollama_api_call($payload, $config['ollama_url']);

        if(isset($result['response']))
        {
            $antwort = $result['response'];
        }
    }

    // Markdown-Fettschrift (**text**) entfernen, da sie nicht als HTML angezeigt wird (falls vorhanden)
    $antwort = str_replace('**', '', $antwort);

    // Fehlermeldung, falls keine Antwort kam
    if($antwort == '')
    {
        $antwort = 'Entschuldigung, Nova ist gerade nicht erreichbar. Bitte versuchen Sie es später noch einmal.'; // generische Fehlermeldung 
    }
}

require 'view/top.php';
require 'view/menue.php';
?>

<div id="chat">
  <h1>Verkaufsberatung</h1>
  <p id="chateinleitung">
    Hallo, ich bin <b>Nova</b>, Ihre digitale Verkaufsberaterin. Fragen Sie mich zu unseren
    Raumschiffen - zum Beispiel: "Was kostet der Falke MK-II?"<br>
    Bedenken Sie bitte, dass es sich bei mir um eine künstliche Intelligenz handelt und ich Fehler machen kann.
    Deshalb sollten Sie vor einer Kaufentscheidung immer nachprüfen und gegebenenfalls ihren Berater oder Fachexperten fragen.
  </p>

  <!-- Webformular für die Frage des Kunden -->
  <form method="post" action="chatbot.php" id="chatformular">
    <label for="eingabefeld"><b>Ihre Frage:</b></label>

    <!-- Eingabefeld und Button in einer Zeile -->
    <div id="eingabezeile">
      <input type="text" name="prompt" id="eingabefeld" placeholder="Ihre Frage an Nova ...">
      <input type="submit" name="absendebutton" value="↵ Fragen">
    </div>

    <!-- Hinweis links, Auswahl des Modells rechts -->
    <div id="formularfuss">
      <span class="klein">Die Antwort kann je nach Modell einige Sekunden dauern.</span>
      <select name="anbieter" id="modellauswahl">
        <option value="ollama" <?php if($anbieter == 'ollama') { echo 'selected'; } ?>><?php echo htmlentities(modell_anzeigename('ollama', $config), ); ?></option>
        <option value="openrouter" <?php if($anbieter == 'openrouter') { echo 'selected'; } ?>><?php echo htmlentities(modell_anzeigename('openrouter', $config)); ?></option>
      </select>
    </div>
  </form>

  <!-- Gesprächsverlauf -->
  <div id="verlauf">
<?php
if($frage != '')
{
    // Frage des Kunden
    echo '<div class="nachricht kunde">';
    echo '<div class="absender">Sie</div>';
    echo nl2br(htmlentities($frage));
    echo '</div>';

    // Antwort des Chatbots mit Anzeige des verwendeten Modells
    echo '<div class="nachricht nova">';
    echo '<div class="absender">Nova <span class="modell">' . htmlentities(modell_anzeigename($anbieter, $config)) . '</span></div>';
    echo nl2br(htmlentities($antwort));
    echo '</div>';

    // erkannte Suchkriterien anzeigen
    if(kriterien_vorhanden($kriterien))
    {
        echo '<p class="klein">Erkannte Angaben: ' . htmlentities(kriterien_beschreiben($kriterien)) . '</p>';
    }

    // erkannte Produkte anzeigen
    if(count($gefundene_produkte) > 0)
    {
        echo '<p class="klein">Erkannte Produkte: ';
        $zaehler = 0;
        foreach($gefundene_produkte as $produkt)
        {
            // Komma vor jedem Produkt außer dem ersten
            if($zaehler > 0)
            {
                echo ', ';
            }
            echo $produkt['name'];
            $zaehler++;
        }
        echo '</p>';
    }
}
?>
  </div>
  <br><i><b>Merksatz:</b>Der Human-in-the-loop ist unverzichtbar</i>
</div>

<?php
require 'view/bottom.php';
?>
