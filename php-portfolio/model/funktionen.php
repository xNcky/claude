<?php
/*
 * Eigene Funktionen
 * -----------------
 * Hilfsfunktionen für Preise, Produktsuche, System Prompt und LLM-Anfragen
 * (OpenRouter oder Ollama).
 */


/*
 * Berechnet den Endpreis eines Produkts nach Abzug des Rabatts.
 * Parameter: $produkt  assoziativer Array eines Produkts
 * Rückgabe:  Endpreis als Zahl (float), auf 2 Nachkommastellen gerundet
 */
function endpreis_berechnen($produkt)
{
    $endpreis = $produkt['preis'] * (100 - $produkt['rabatt']) / 100;
    return round($endpreis, 2);
}


/*
 * Formatiert eine Zahl als Preis im deutschen Format, z. B. 1.299,00 EUR.
 * Parameter: $betrag   Zahl
 *            $waehrung Währungskürzel
 * Rückgabe:  formatierter Preis als String
 */
function preis_formatieren($betrag, $waehrung = 'EUR')
{
    return number_format($betrag, 2, ',', '.') . ' ' . $waehrung;
}


/*
 * Wandelt einen Text in Kleinbuchstaben um (auch Umlaute wie Ä, Ö, Ü).
 * Wird für die Produktsuche benötigt, da str_contains() Groß- und
 * Kleinschreibung unterscheidet.
 */
function in_kleinbuchstaben($text)
{
    if (function_exists('mb_strtolower'))
    {
        return mb_strtolower($text, 'UTF-8');
    }
    return strtolower($text);
}


/*
 * Liefert alle Begriffe, unter denen ein Produkt gefunden werden soll:
 * den vollständigen Namen, die einzelnen Wörter des Namens (ab 4 Zeichen)
 * und die hinterlegten Suchbegriffe.
 * Parameter: $produkt  assoziativer Array eines Produkts
 * Rückgabe:  indizierter Array mit Suchbegriffen
 */
function suchbegriffe_ermitteln($produkt)
{
    $begriffe = array($produkt['name']);

    // einzelne Wörter des Produktnamens, z. B. "Gipfelstürmer" aus "Gipfelstürmer MTB"
    foreach (explode(' ', $produkt['name']) as $wort)
    {
        if (strlen($wort) >= 4)
        {
            $begriffe[] = $wort;
        }
    }

    // zusätzlich hinterlegte Suchbegriffe
    foreach ($produkt['suchbegriffe'] as $suchbegriff)
    {
        $begriffe[] = $suchbegriff;
    }

    return $begriffe;
}


/*
 * Durchsucht die Eingabe des Kunden nach Produktnamen und Suchbegriffen.
 * Parameter: $eingabe   Text aus dem Webformular
 *            $produkte  Array mit allen Produktdaten
 * Rückgabe:  Array mit allen Produkten, die in der Eingabe erwähnt werden
 */
function produkte_suchen($eingabe, $produkte)
{
    $gefundene_produkte = array();
    $eingabe_klein = in_kleinbuchstaben($eingabe);

    foreach ($produkte as $produkt)
    {
        foreach (suchbegriffe_ermitteln($produkt) as $begriff)
        {
            if (str_contains($eingabe_klein, in_kleinbuchstaben($begriff)))
            {
                $gefundene_produkte[] = $produkt;
                break; // Produkt nur einmal aufnehmen
            }
        }
    }

    return $gefundene_produkte;
}


/*
 * Sammelt alle vorkommenden Werte einer Eigenschaft ohne Doppelte,
 * z. B. alle Kategorien oder alle Einsatzbereiche (für die Auswahllisten).
 * Parameter: $produkte     Array mit allen Produktdaten
 *            $eigenschaft  Name der Eigenschaft, z. B. 'kategorie' oder 'einsatz'
 * Rückgabe:  alphabetisch sortierter Array mit den Werten
 */
function werte_sammeln($produkte, $eigenschaft)
{
    $werte = array();
    foreach ($produkte as $produkt)
    {
        // Eigenschaft kann ein einzelner Wert oder ein Array sein (z. B. 'einsatz')
        $liste = is_array($produkt[$eigenschaft]) ? $produkt[$eigenschaft] : array($produkt[$eigenschaft]);
        foreach ($liste as $wert)
        {
            if (!in_array($wert, $werte))
            {
                $werte[] = $wert;
            }
        }
    }
    sort($werte);
    return $werte;
}


/*
 * Liest die Suchkriterien aus dem Filterformular der Produktseite ($_GET).
 * Nur ausgefüllte Felder werden in den Array übernommen.
 * Parameter: $daten  z. B. $_GET
 * Rückgabe:  assoziativer Array mit den Suchkriterien
 */
function kriterien_aus_formular($daten)
{
    $kriterien = array();

    // Textfelder und Auswahllisten
    foreach (array('suchtext', 'kategorie', 'einsatz') as $feld)
    {
        if (isset($daten[$feld]) && trim($daten[$feld]) !== '')
        {
            $kriterien[$feld] = trim($daten[$feld]);
        }
    }

    // Zahlenfelder
    foreach (array('max_preis', 'mitfahrer', 'koerpergroesse', 'max_gewicht', 'min_reichweite', 'min_gaenge') as $feld)
    {
        if (isset($daten[$feld]) && is_numeric($daten[$feld]) && $daten[$feld] > 0)
        {
            $kriterien[$feld] = (float) $daten[$feld];
        }
    }

    // Checkboxen
    foreach (array('elektrisch', 'nur_lieferbar', 'nur_angebote') as $feld)
    {
        if (isset($daten[$feld]))
        {
            $kriterien[$feld] = true;
        }
    }

    return $kriterien;
}


/*
 * Erkennt Suchkriterien in der Frage des Kunden, z. B.
 *   "unter 2.000 Euro"     -> max_preis 2000
 *   "für 2 Kinder"         -> mitfahrer 2
 *   "für zwei Personen"    -> mitfahrer 1 (der Fahrer zählt mit)
 *   "ich bin 1,85 m groß"  -> koerpergroesse 185
 *   "mindestens 80 km"     -> min_reichweite 80 (und elektrisch)
 *   "für den Weg zur Arbeit" -> einsatz Pendeln
 * Parameter: $eingabe  Text aus dem Webformular
 * Rückgabe:  assoziativer Array mit den erkannten Suchkriterien
 */
function kriterien_aus_text($eingabe)
{
    $text = in_kleinbuchstaben($eingabe);
    $kriterien = array();
    $zahlwoerter = array('ein' => 1, 'eine' => 1, 'einem' => 1, 'zwei' => 2, 'drei' => 3, 'vier' => 4);

    // Preisgrenze: "unter 2.000 Euro", "bis zu 800 €", "maximal 1500 EUR"
    if (preg_match('/(unter|bis zu|bis|maximal|max\.?|höchstens)\s*(\d[\d.]*)\s*(euro|eur|€)/u', $text, $treffer))
    {
        $kriterien['max_preis'] = (float) str_replace('.', '', $treffer[2]);
    }

    // Mitfahrer: "2 Kinder", "zwei Personen", "einem Passagier"
    if (preg_match('/\b(\d+|ein|eine|einem|zwei|drei|vier)\s*(personen|person|leute|kinder|kind|mitfahrer|passagiere|passagier)\b/u', $text, $treffer))
    {
        $anzahl = is_numeric($treffer[1]) ? (int) $treffer[1] : $zahlwoerter[$treffer[1]];

        // bei "Personen" ist der Fahrer schon mitgezählt
        if (in_array($treffer[2], array('personen', 'person', 'leute')))
        {
            $anzahl = $anzahl - 1;
        }
        if ($anzahl > 0)
        {
            $kriterien['mitfahrer'] = $anzahl;
        }
    }

    // Körpergröße: "1,85 m" oder "185 cm"
    if (preg_match('/(\d)[,.](\d{2})\s*m\b/u', $text, $treffer))
    {
        $kriterien['koerpergroesse'] = (int) ($treffer[1] . $treffer[2]);
    }
    elseif (preg_match('/(\d{3})\s*cm/u', $text, $treffer))
    {
        $kriterien['koerpergroesse'] = (int) $treffer[1];
    }

    // Gewicht des Fahrrads: "unter 15 kg"
    if (preg_match('/(unter|bis|maximal|max\.?|höchstens)\s*(\d+)\s*kg/u', $text, $treffer))
    {
        $kriterien['max_gewicht'] = (float) $treffer[2];
    }

    // Reichweite: "80 km Reichweite" (gibt es nur bei E-Bikes)
    if (preg_match('/(\d+)\s*km/u', $text, $treffer))
    {
        $kriterien['min_reichweite'] = (float) $treffer[1];
        $kriterien['elektrisch'] = true;
    }

    // Elektromotor gewünscht?
    foreach (array('e-bike', 'ebike', 'elektr', 'pedelec', 'motor', 'akku') as $wort)
    {
        if (str_contains($text, $wort))
        {
            $kriterien['elektrisch'] = true;
        }
    }

    // Einsatzbereich: der erste passende Begriff zählt
    $einsatz_woerter = array
    (
        'Pendeln'   => array('arbeit', 'pendel', 'büro', 'zur schule'),
        'Gelände'   => array('gelände', 'wald', 'berg', 'trail'),
        'Transport' => array('einkauf', 'transport', 'lasten'),
        'Familie'   => array('familie', 'kinder', 'kind '),
        'Touren'    => array('tour', 'reise', 'urlaub', 'ausflug'),
        'Sport'     => array('sport', 'training', 'schnell'),
        'Stadt'     => array('stadt', 'innenstadt')
    );
    foreach ($einsatz_woerter as $einsatz => $woerter)
    {
        foreach ($woerter as $wort)
        {
            if (!isset($kriterien['einsatz']) && str_contains($text, $wort))
            {
                $kriterien['einsatz'] = $einsatz;
            }
        }
    }

    return $kriterien;
}


/*
 * Prüft, ob ein Produkt alle Suchkriterien erfüllt.
 * Parameter: $produkt    assoziativer Array eines Produkts
 *            $kriterien  assoziativer Array mit Suchkriterien
 * Rückgabe:  true, wenn das Produkt passt, sonst false
 */
function produkt_passt($produkt, $kriterien)
{
    if (isset($kriterien['suchtext']))
    {
        // steht der Suchtext im Namen, in den Suchbegriffen oder in der Beschreibung?
        $suchtext = in_kleinbuchstaben($kriterien['suchtext']);
        $treffer  = str_contains(in_kleinbuchstaben($produkt['beschreibung']), $suchtext);
        foreach (suchbegriffe_ermitteln($produkt) as $begriff)
        {
            if (str_contains(in_kleinbuchstaben($begriff), $suchtext))
            {
                $treffer = true;
            }
        }
        if (!$treffer)
        {
            return false;
        }
    }
    if (isset($kriterien['kategorie']) && $produkt['kategorie'] !== $kriterien['kategorie'])
    {
        return false;
    }
    if (isset($kriterien['einsatz']) && !in_array($kriterien['einsatz'], $produkt['einsatz']))
    {
        return false;
    }
    if (isset($kriterien['max_preis']) && endpreis_berechnen($produkt) > $kriterien['max_preis'])
    {
        return false;
    }
    if (isset($kriterien['mitfahrer']) && $produkt['mitfahrer'] < $kriterien['mitfahrer'])
    {
        return false;
    }
    if (isset($kriterien['koerpergroesse'])
        && ($kriterien['koerpergroesse'] < $produkt['groesse_von'] || $kriterien['koerpergroesse'] > $produkt['groesse_bis']))
    {
        return false;
    }
    // Gewicht und Gänge sind nur bei Fahrrädern sinnvoll, nicht beim Zubehör
    if ((isset($kriterien['max_gewicht']) || isset($kriterien['min_gaenge'])) && $produkt['kategorie'] === 'Zubehör')
    {
        return false;
    }
    if (isset($kriterien['max_gewicht']) && $produkt['gewicht'] > $kriterien['max_gewicht'])
    {
        return false;
    }
    if (isset($kriterien['min_reichweite']) && $produkt['reichweite'] < $kriterien['min_reichweite'])
    {
        return false;
    }
    if (isset($kriterien['min_gaenge']) && $produkt['gaenge'] < $kriterien['min_gaenge'])
    {
        return false;
    }
    if (isset($kriterien['elektrisch']) && !$produkt['elektrisch'])
    {
        return false;
    }
    if (isset($kriterien['nur_lieferbar']) && !$produkt['verfuegbar'])
    {
        return false;
    }
    if (isset($kriterien['nur_angebote']) && $produkt['rabatt'] == 0)
    {
        return false;
    }
    return true;
}


/*
 * Liefert alle Produkte, die die Suchkriterien erfüllen.
 * Rückgabe: Array mit den passenden Produkten
 */
function produkte_filtern($produkte, $kriterien)
{
    $passende_produkte = array();
    foreach ($produkte as $produkt)
    {
        if (produkt_passt($produkt, $kriterien))
        {
            $passende_produkte[] = $produkt;
        }
    }
    return $passende_produkte;
}


/*
 * Sortiert die Produkte.
 * Parameter: $produkte    Array mit Produkten
 *            $sortierung  'name', 'preis_auf', 'preis_ab', 'gewicht' oder 'reichweite'
 * Rückgabe:  sortierter Array
 */
function produkte_sortieren($produkte, $sortierung)
{
    usort($produkte, function ($a, $b) use ($sortierung)
    {
        if ($sortierung === 'preis_auf')  return endpreis_berechnen($a) <=> endpreis_berechnen($b);
        if ($sortierung === 'preis_ab')   return endpreis_berechnen($b) <=> endpreis_berechnen($a);
        if ($sortierung === 'gewicht')    return $a['gewicht'] <=> $b['gewicht'];
        if ($sortierung === 'reichweite') return $b['reichweite'] <=> $a['reichweite'];
        return strcmp($a['name'], $b['name']);
    });
    return $produkte;
}


/*
 * Kombiniert Produktsuche und Suchkriterien für den Chatbot:
 *  1) Produkte suchen, die in der Frage genannt werden (Name, Suchbegriffe)
 *  2) Suchkriterien in der Frage erkennen (Preis, Mitfahrer, Körpergröße, ...)
 *  3) gefundene Produkte nach den Kriterien filtern; wurde kein Produkt genannt,
 *     wird das ganze Sortiment gefiltert
 * Rückgabe: Array mit 'produkte' und 'kriterien'
 */
function produkte_finden($eingabe, $produkte)
{
    $gefundene_produkte = produkte_suchen($eingabe, $produkte);
    $kriterien = kriterien_aus_text($eingabe);

    if (count($kriterien) > 0)
    {
        $basis = count($gefundene_produkte) > 0 ? $gefundene_produkte : $produkte;
        $gefiltert = produkte_filtern($basis, $kriterien);

        // passt keines der genannten Produkte, im ganzen Sortiment weitersuchen
        if (count($gefiltert) === 0 && count($gefundene_produkte) > 0)
        {
            $gefiltert = produkte_filtern($produkte, $kriterien);
        }
        $gefundene_produkte = $gefiltert;
    }

    return array
    (
        'produkte'  => $gefundene_produkte,
        'kriterien' => $kriterien
    );
}


/*
 * Beschreibt die Suchkriterien in Worten, z. B. "Preis bis 2.000,00 EUR".
 * Wird im Chatbot angezeigt und an den System Prompt angehängt.
 * Rückgabe: Array mit einem Text pro Kriterium
 */
function kriterien_als_text($kriterien, $waehrung = 'EUR')
{
    $texte = array();
    if (isset($kriterien['suchtext']))       $texte[] = 'Suchbegriff „' . $kriterien['suchtext'] . '“';
    if (isset($kriterien['kategorie']))      $texte[] = 'Kategorie ' . $kriterien['kategorie'];
    if (isset($kriterien['einsatz']))        $texte[] = 'Einsatzbereich ' . $kriterien['einsatz'];
    if (isset($kriterien['max_preis']))      $texte[] = 'Preis bis ' . preis_formatieren($kriterien['max_preis'], $waehrung);
    if (isset($kriterien['mitfahrer']))      $texte[] = 'mindestens ' . $kriterien['mitfahrer'] . ' Mitfahrer';
    if (isset($kriterien['koerpergroesse'])) $texte[] = 'Körpergröße ' . $kriterien['koerpergroesse'] . ' cm';
    if (isset($kriterien['max_gewicht']))    $texte[] = 'Gewicht bis ' . $kriterien['max_gewicht'] . ' kg';
    if (isset($kriterien['min_reichweite'])) $texte[] = 'Reichweite ab ' . $kriterien['min_reichweite'] . ' km';
    if (isset($kriterien['min_gaenge']))     $texte[] = 'mindestens ' . $kriterien['min_gaenge'] . ' Gänge';
    if (isset($kriterien['elektrisch']))     $texte[] = 'mit Elektromotor';
    if (isset($kriterien['nur_lieferbar']))  $texte[] = 'nur sofort lieferbar';
    if (isset($kriterien['nur_angebote']))   $texte[] = 'nur Angebote';
    return $texte;
}


/*
 * Gibt eine Zahl mit Einheit aus oder einen Strich, wenn der Wert 0 ist
 * (z. B. Reichweite bei Fahrrädern ohne Akku).
 */
function wert_anzeigen($wert, $einheit = '')
{
    if ($wert == 0)
    {
        return '–';
    }
    return str_replace('.', ',', (string) $wert) . ($einheit !== '' ? ' ' . $einheit : '');
}


/*
 * Beschreibt ein Produkt als Text für den System Prompt.
 * Parameter: $produkt   assoziativer Array eines Produkts
 *            $waehrung  Währungskürzel
 * Rückgabe:  Produktinformation als einzeiliger String
 */
function produkt_als_text($produkt, $waehrung)
{
    $text = '- ' . $produkt['name'] . ' (Kategorie: ' . $produkt['kategorie'] . '): '
          . $produkt['beschreibung'] . ' Preis: ' . preis_formatieren($produkt['preis'], $waehrung);

    if ($produkt['rabatt'] > 0)
    {
        $text .= ', aktuell ' . $produkt['rabatt'] . ' % Rabatt, also nur '
               . preis_formatieren(endpreis_berechnen($produkt), $waehrung);
    }

    if ($produkt['verfuegbar'])
    {
        $text .= '. Sofort lieferbar.';
    }
    else
    {
        $text .= '. Derzeit nicht vorrätig, kann aber bestellt werden.';
    }

    // technische Daten anhängen (Werte, die 0 sind, werden weggelassen)
    $text .= ' Einsatz: ' . implode(', ', $produkt['einsatz']) . '.';
    $text .= ' Mitfahrer: ' . $produkt['mitfahrer'] . '.';
    $text .= $produkt['elektrisch'] ? ' Mit Elektromotor, Reichweite ' . $produkt['reichweite'] . ' km.' : ' Ohne Motor.';
    $text .= ' Gewicht: ' . wert_anzeigen($produkt['gewicht'], 'kg') . '.';
    if ($produkt['zuladung'] > 0)    $text .= ' Max. Zuladung: ' . $produkt['zuladung'] . ' kg.';
    if ($produkt['gaenge'] > 0)      $text .= ' Gänge: ' . $produkt['gaenge'] . '.';
    if ($produkt['laufrad'] > 0)     $text .= ' Laufräder: ' . $produkt['laufrad'] . ' Zoll.';
    if ($produkt['groesse_bis'] > 0) $text .= ' Passend für Körpergröße ' . $produkt['groesse_von'] . '–' . $produkt['groesse_bis'] . ' cm.';
    $text .= ' Farben: ' . implode(', ', $produkt['farben']) . '.';
    $text .= ' Garantie: ' . $produkt['garantie'] . ' Jahre.';

    return $text;
}


/*
 * Erweitert den System Prompt aus der Konfigurationsdatei um
 *  1) eine kurze Übersicht über das gesamte Sortiment (nur Namen) und
 *  2) die ausführlichen Informationen der gefundenen Produkte.
 * Rückgabe: vollständiger System Prompt als String
 */
function system_prompt_erstellen($basis_prompt, $produkte, $gefundene_produkte, $waehrung, $kriterien = array())
{
    $prompt = $basis_prompt;

    // 1) Sortimentsübersicht, damit das Modell auf andere Produkte verweisen kann
    $namen = array();
    foreach ($produkte as $produkt)
    {
        $namen[] = $produkt['name'] . ' (' . $produkt['kategorie'] . ')';
    }
    $prompt .= "\n\nDas Sortiment von Velo Neckar umfasst: " . implode(', ', $namen) . '.';

    // erkannte Wünsche des Kunden (Preis, Mitfahrer, Körpergröße, ...)
    if (count($kriterien) > 0)
    {
        $prompt .= "\n\nDer Kunde hat folgende Wünsche genannt: " . implode(', ', kriterien_als_text($kriterien, $waehrung)) . '.';
    }

    // 2) ausführliche Informationen zu den Produkten, nach denen gefragt wurde
    if (count($kriterien) > 0 && count($gefundene_produkte) === 0)
    {
        $prompt .= "\n\nKein Produkt im Sortiment erfüllt alle diese Wünsche. Sage das ehrlich und "
                 . 'frage nach, welcher Wunsch am wichtigsten ist.';
    }
    elseif (count($gefundene_produkte) > 0)
    {
        $prompt .= "\n\nDiese Produkte passen zur Frage des Kunden. Hier sind die genauen Produktinformationen:";
        foreach ($gefundene_produkte as $produkt)
        {
            $prompt .= "\n" . produkt_als_text($produkt, $waehrung);
        }
    }
    else
    {
        $prompt .= "\n\nDer Kunde hat kein bestimmtes Produkt genannt. Frage nach, wofür er das Fahrrad "
                 . 'nutzen möchte, und empfiehl passende Produkte aus dem Sortiment.';
    }

    return $prompt;
}


/*
 * Führt eine HTTP-POST-Anfrage mit JSON-Daten per CURL aus.
 * Parameter: $url       URL des API-Endpunkts
 *            $payload   Daten der Anfrage als Array
 *            $header    Array mit HTTP-Headern
 * Rückgabe:  Array mit 'daten' (dekodierte JSON-Antwort) und 'fehler' (String oder null)
 */
function api_anfrage_senden($url, $payload, $header)
{
    $curl = curl_init();
    curl_setopt($curl, CURLOPT_URL, $url);
    curl_setopt($curl, CURLOPT_POSTFIELDS, json_encode($payload));
    curl_setopt($curl, CURLOPT_HTTPHEADER, $header);
    curl_setopt($curl, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($curl, CURLOPT_TIMEOUT, 120); // lokale Modelle können langsam sein
    $ergebnis = curl_exec($curl);

    $fehler = null;
    if (curl_errno($curl))
    {
        $fehler = 'Verbindungsfehler: ' . curl_error($curl);
    }
    // Hinweis: Seit PHP 8.0 wird das CURL-Handle automatisch geschlossen;
    // curl_close() ist daher nicht mehr nötig (ab PHP 8.5 sogar veraltet).

    return array
    (
        'daten'  => json_decode((string) $ergebnis, true),
        'fehler' => $fehler
    );
}


/*
 * Anfrage an einen lokalen Ollama-Server (siehe Vorlesung 4, Folie 18-20).
 * Rückgabe: Array mit 'antwort' und 'fehler'
 */
function ollama_api_call($nachricht, $system_prompt, $config)
{
    $payload = array
    (
        'model'  => $config['llm_model'],
        'system' => $system_prompt,
        'prompt' => $nachricht,
        'stream' => false
    );

    $resultat = api_anfrage_senden($config['ollama_url'], $payload, array('Content-Type: application/json'));

    if ($resultat['fehler'] === null && !isset($resultat['daten']['response']))
    {
        $resultat['fehler'] = isset($resultat['daten']['error'])
            ? 'Ollama-Fehler: ' . $resultat['daten']['error']
            : 'Unerwartete Antwort vom Ollama-Server.';
    }

    return array
    (
        'antwort' => $resultat['fehler'] === null ? $resultat['daten']['response'] : '',
        'fehler'  => $resultat['fehler']
    );
}


/*
 * Anfrage an eine API im "Chat Completions"-Format (OpenAI-kompatibel).
 * Dieses Format verwendet OpenRouter.
 * Parameter: $url             URL des API-Endpunkts
 *            $api_key         persönlicher API-Key
 *            $payload         Daten der Anfrage (Modell, Nachrichten, ...)
 *            $anbieter_name   Name des Anbieters für Fehlermeldungen
 *            $extra_header    zusätzliche HTTP-Header (optional)
 * Rückgabe:  Array mit 'antwort' und 'fehler'
 */
function chat_completions_call($url, $api_key, $payload, $anbieter_name, $extra_header = array())
{
    $header = array
    (
        'Content-Type: application/json',
        'Authorization: Bearer ' . $api_key
    );
    $header = array_merge($header, $extra_header);

    $resultat = api_anfrage_senden($url, $payload, $header);

    if ($resultat['fehler'] === null && !isset($resultat['daten']['choices'][0]['message']['content']))
    {
        $resultat['fehler'] = isset($resultat['daten']['error']['message'])
            ? $anbieter_name . '-Fehler: ' . $resultat['daten']['error']['message']
            : 'Unerwartete Antwort von ' . $anbieter_name . '.';
    }

    return array
    (
        'antwort' => $resultat['fehler'] === null ? trim($resultat['daten']['choices'][0]['message']['content']) : '',
        'fehler'  => $resultat['fehler']
    );
}


/*
 * Erstellt den Nachrichten-Array (System Prompt + Frage des Kunden)
 * für APIs im "Chat Completions"-Format.
 */
function chat_nachrichten_erstellen($nachricht, $system_prompt)
{
    return array
    (
        array
        (
            'role'    => 'system',
            'content' => $system_prompt
        ),
        array
        (
            'role'    => 'user',
            'content' => $nachricht
        )
    );
}


/*
 * Anfrage an die OpenRouter-API (https://openrouter.ai).
 * OpenRouter bietet viele Modelle über eine Schnittstelle an, darunter
 * kostenlose Modelle mit der Endung ":free".
 * Rückgabe: Array mit 'antwort' und 'fehler'
 */
function openrouter_api_call($nachricht, $system_prompt, $config)
{
    $payload = array
    (
        'messages'  => chat_nachrichten_erstellen($nachricht, $system_prompt),
        'model'     => $config['llm_model'],
        // Reasoning ("Nachdenken" vor der Antwort) ein- oder ausschalten
        'reasoning' => array('enabled' => $config['openrouter_reasoning'])
    );

    // optionale Header, mit denen OpenRouter die Anwendung zuordnet
    $extra_header = array
    (
        'X-Title: ' . $config['firmenname'] . ' Chatbot'
    );

    return chat_completions_call($config['openrouter_url'], $config['openrouter_api_key'], $payload, 'OpenRouter', $extra_header);
}


/*
 * Leitet die Anfrage je nach Konfiguration an OpenRouter oder Ollama weiter.
 * Rückgabe: Array mit 'antwort' und 'fehler'
 */
function llm_anfrage($nachricht, $system_prompt, $config)
{
    if ($config['llm_anbieter'] === 'openrouter')
    {
        return openrouter_api_call($nachricht, $system_prompt, $config);
    }
    return ollama_api_call($nachricht, $system_prompt, $config);
}
?>
