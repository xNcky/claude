<?php

// Gibt einen Betrag als Euro-Preis zurück, z. B. "1.450.000 €"
function preis_formatieren($betrag)
{
    return number_format($betrag, 0, ',', '.') . ' €';
}

// Berechnet den Endpreis nach Abzug des Rabatts (Rabatt in Prozent)
function endpreis_berechnen($preis, $rabatt)
{
    return $preis - ($preis * $rabatt / 100);
}

// Wandelt einen Text in Kleinbuchstaben um, auch Umlaute (Ä -> ä).
// strtolower() kann keine Umlaute umwandeln, deshalb mb_strtolower().
function kleinschreiben($text)
{
    return mb_strtolower($text, 'UTF-8');
}

// Prüft, ob mindestens einer der Begriffe im Text vorkommt.
function enthaelt_begriff($text, $begriffe)
{
    foreach($begriffe as $begriff)
    {
        if(str_contains($text, $begriff))
        {
            return true;
        }
    }
    return false;
}

// Prüft, ob mindestens eines der Wörter als ganzes Wort im Text vorkommt.
// Anders als str_contains wird "ab" so nicht in "habe" gefunden.
function enthaelt_wort($text, $woerter)
{
    foreach($woerter as $wort)
    {
        // \b = Wortgrenze, u = UTF-8 (wegen Umlauten), preg_quote schützt Sonderzeichen
        if(preg_match('/\b' . preg_quote($wort, '/') . '\b/u', $text))
        {
            return true;
        }
    }
    return false;
}

// Wandelt eine Zahl aus der Eingabe in einen Zahlenwert um,
// z. B. "500.000" -> 500000, "1,5" -> 1.5, "2500" -> 2500
function zahl_umwandeln($zahl)
{
    if(str_contains($zahl, ','))
    {
        // deutsches Format mit Komma: Punkte sind Tausenderpunkte, Komma ist das Dezimalzeichen
        $zahl = str_replace('.', '', $zahl);
        $zahl = str_replace(',', '.', $zahl);
    }
    elseif(preg_match('/^\d{1,3}(\.\d{3})+$/', $zahl))
    {
        // nur Tausenderpunkte, z. B. "1.450.000"
        $zahl = str_replace('.', '', $zahl);
    }
    return (float) $zahl;
}

// Durchsucht die Eingabe nach Zahlen und Kennwörtern und ermittelt daraus die Suchkriterien:
//   - Besatzung: Kennwort wie "Personen" oder "Passagiere" und eine Zahl unter der Besatzungsgrenze (10.000)
//   - Preis:     Kennwort wie "Preis" oder "Budget" und eine Zahl über der Preisgrenze (100.000)
//   - Verfügbarkeit und Rabatt: Kennwörter wie "lieferbar" oder "Rabatt"
// Ob eine Zahl ein Minimum oder Maximum ist, wird an den Wörtern davor erkannt ("unter", "mindestens", ...).
// Ohne solches Wort gilt: Preis = Höchstpreis (Budget), Besatzung = Mindestanzahl (so viele Personen sollen mit).
// Gibt einen Array mit den Kriterien zurück (null bzw. false = Kriterium nicht angegeben).
function suchkriterien_ermitteln($eingabe, $produkte, $config)
{
    $kriterien = array
    (
        'preis_min'      => null,
        'preis_max'      => null,
        'besatzung_min'  => null,
        'besatzung_max'  => null,
        'nur_verfuegbar' => false,
        'nur_rabatt'     => false
    );

    $eingabe = kleinschreiben($eingabe);

    // Kennwörter für die Suche (kleingeschrieben, werden auch als Wortteil gefunden, z. B. "person" in "Personen")
    // Richtungswörter (max/min) müssen als ganzes Wort vorkommen
    $besatzung_woerter = array('besatzung', 'passagier', 'person', 'menschen', 'leute', 'crew', 'mitglieder', 'sitzplätze', 'plätze', 'mann');
    $preis_woerter     = array('preis', 'geld', 'budget', 'kost', 'euro', '€', 'eur', 'teuer', 'günstig', 'bezahl', 'ausgeben', 'mio', 'million', 'tausend');
    $max_woerter       = array('unter', 'bis', 'maximal', 'max', 'höchstens', 'weniger', 'nicht mehr als', 'kleiner', 'günstiger');
    $min_woerter       = array('über', 'ab', 'mindestens', 'min', 'mehr als', 'größer', 'wenigstens', 'zwischen');

    // Verfügbarkeit und Rabatt
    if(enthaelt_begriff($eingabe, array('lieferbar', 'verfügbar', 'vorrätig', 'auf lager', 'sofort')))
    {
        $kriterien['nur_verfuegbar'] = true;
    }
    if(enthaelt_begriff($eingabe, array('rabatt', 'reduziert', 'sonderangebot', 'schnäppchen', 'prozente')))
    {
        $kriterien['nur_rabatt'] = true;
    }

    $sucht_besatzung = enthaelt_begriff($eingabe, $besatzung_woerter);
    $sucht_preis     = enthaelt_begriff($eingabe, $preis_woerter);

    // keine Kennwörter -> Zahlen werden nicht ausgewertet
    if(!$sucht_besatzung && !$sucht_preis)
    {
        return $kriterien;
    }

    // Produktnamen entfernen, damit z. B. die "200" aus "Packesel 200" nicht als Zahl erkannt wird
    foreach($produkte as $produkt)
    {
        $eingabe = str_replace(kleinschreiben($produkt['name']), ' ', $eingabe);
    }

    // Alle Zahlen finden, z. B. "500.000", "1,5 mio", "20 personen"
    // [1] = Zahl, [2] = Einheit (mio, tausend, ...), [3] = das Wort direkt dahinter
    preg_match_all('/(\d+(?:[.,]\d+)*)\s*(milliarden|milliarde|mrd|millionen|million|mio|tausend|tsd|k\b)?\.?\s*(%|\S*)/u',
        $eingabe, $treffer, PREG_SET_ORDER | PREG_OFFSET_CAPTURE);

    $letzte_position = 0;   // Ende der vorherigen Zahl
    foreach($treffer as $zahl_treffer)
    {
        $zahl     = zahl_umwandeln($zahl_treffer[1][0]);
        $einheit  = isset($zahl_treffer[2]) ? $zahl_treffer[2][0] : '';
        $danach   = isset($zahl_treffer[3]) ? $zahl_treffer[3][0] : '';
        $position = $zahl_treffer[0][1];

        // Text zwischen der vorherigen Zahl und dieser Zahl, z. B. "für maximal "
        $davor = substr($eingabe, $letzte_position, $position - $letzte_position);
        $letzte_position = $position + strlen($zahl_treffer[0][0]);

        // Einheiten umrechnen
        if($einheit == 'milliarden' || $einheit == 'milliarde' || $einheit == 'mrd')
        {
            $zahl = $zahl * 1000000000;
        }
        elseif($einheit == 'millionen' || $einheit == 'million' || $einheit == 'mio')
        {
            $zahl = $zahl * 1000000;
        }
        elseif($einheit == 'tausend' || $einheit == 'tsd' || $einheit == 'k')
        {
            $zahl = $zahl * 1000;
        }

        // Prozentangaben und Reichweiten sind weder Preis noch Besatzung
        if($danach == '%' || str_starts_with($danach, 'prozent') || str_starts_with($danach, 'lichtjahr'))
        {
            continue;
        }

        // Richtung bestimmen: 'max', 'min' oder '' (kein Wort davor)
        $richtung = '';
        if(enthaelt_wort($davor, $max_woerter))
        {
            $richtung = 'max';
        }
        elseif(enthaelt_wort($davor, $min_woerter))
        {
            $richtung = 'min';
        }

        if($sucht_besatzung && $zahl < $config['grenze_besatzung'])
        {
            // Besatzung: ohne Wort davor Mindestanzahl; ist schon ein Minimum gesetzt ("zwischen 10 und 50"), dann Maximum
            if($richtung == '')
            {
                $richtung = $kriterien['besatzung_min'] === null ? 'min' : 'max';
            }
            $kriterien['besatzung_' . $richtung] = $zahl;
        }
        elseif($sucht_preis && $zahl > $config['grenze_preis'])
        {
            // Preis: ohne Wort davor Höchstpreis (Budget)
            if($richtung == '')
            {
                $richtung = 'max';
            }
            $kriterien['preis_' . $richtung] = $zahl;
        }
        // alle anderen Zahlen (z. B. 50.000 ohne passendes Kennwort) werden nicht ausgewertet
    }

    return $kriterien;
}

// Prüft, ob in der Eingabe mindestens ein Suchkriterium erkannt wurde.
function kriterien_vorhanden($kriterien)
{
    foreach($kriterien as $wert)
    {
        if($wert !== null && $wert !== false)
        {
            return true;
        }
    }
    return false;
}

// Prüft, ob ein Produkt alle Suchkriterien erfüllt.
// Beim Preis zählt der Endpreis (nach Abzug des Rabatts).
function produkt_passt($produkt, $kriterien)
{
    $endpreis = endpreis_berechnen($produkt['preis'], $produkt['rabatt']);

    if($kriterien['preis_min'] !== null && $endpreis < $kriterien['preis_min'])
    {
        return false;
    }
    if($kriterien['preis_max'] !== null && $endpreis > $kriterien['preis_max'])
    {
        return false;
    }
    if($kriterien['besatzung_min'] !== null && $produkt['besatzung'] < $kriterien['besatzung_min'])
    {
        return false;
    }
    if($kriterien['besatzung_max'] !== null && $produkt['besatzung'] > $kriterien['besatzung_max'])
    {
        return false;
    }
    if($kriterien['nur_verfuegbar'] && !$produkt['verfuegbar'])
    {
        return false;
    }
    if($kriterien['nur_rabatt'] && $produkt['rabatt'] == 0)
    {
        return false;
    }
    return true;
}

// Gibt die erkannten Suchkriterien als Text zurück,
// z. B. "Endpreis höchstens 500.000 €, Besatzung mindestens 4 Personen"
function kriterien_beschreiben($kriterien)
{
    $teile = array();

    if($kriterien['preis_min'] !== null)
    {
        $teile[] = 'Endpreis mindestens ' . preis_formatieren($kriterien['preis_min']);
    }
    if($kriterien['preis_max'] !== null)
    {
        $teile[] = 'Endpreis höchstens ' . preis_formatieren($kriterien['preis_max']);
    }
    if($kriterien['besatzung_min'] !== null)
    {
        $teile[] = 'Besatzung mindestens ' . $kriterien['besatzung_min'] . ' Personen';
    }
    if($kriterien['besatzung_max'] !== null)
    {
        $teile[] = 'Besatzung höchstens ' . $kriterien['besatzung_max'] . ' Personen';
    }
    if($kriterien['nur_verfuegbar'])
    {
        $teile[] = 'sofort lieferbar';
    }
    if($kriterien['nur_rabatt'])
    {
        $teile[] = 'mit Rabatt';
    }

    return implode(', ', $teile);
}

// Durchsucht die Eingabe des Kunden nach Produkten.
// Ein Produkt wird gefunden, wenn in der Eingabe vorkommt:
//   - der Name des Produkts oder einer seiner Suchbegriffe (namentlich genannt) oder
//   - einer der Suchbegriffe seiner Kategorie (z. B. "Kreuzer")
// Mit den Suchkriterien (Preis, Besatzung, ...) wird die Suche eingegrenzt:
//   - namentlich genannte Produkte werden immer aufgenommen, damit das Modell
//     z. B. auf "Kostet die Aurora unter 5 Mio?" mit den echten Daten antworten kann
//   - Produkte aus genannten Kategorien werden nur aufgenommen, wenn sie die Kriterien erfüllen
//   - wurde weder Kategorie noch Produkt genannt, aber es gibt Kriterien, wird im ganzen Sortiment gesucht
// Gibt einen Array mit allen gefundenen Produkten zurück.
function produkte_suchen($eingabe, $produkte, $kategorien, $kriterien)
{
    // Eingabe kleinschreiben, da str_contains Groß- und Kleinschreibung unterscheidet
    $eingabe = kleinschreiben($eingabe);
    $gefundene_produkte = array();

    // Wurde überhaupt eine Kategorie oder ein Produkt genannt?
    $kategorie_genannt = false;
    foreach($kategorien as $kategorie)
    {
        if(enthaelt_begriff($eingabe, $kategorie['suchbegriffe']))
        {
            $kategorie_genannt = true;
        }
    }
    $produkt_genannt = false;
    foreach($produkte as $produkt)
    {
        if(str_contains($eingabe, kleinschreiben($produkt['name'])) || enthaelt_begriff($eingabe, $produkt['suchbegriffe']))
        {
            $produkt_genannt = true;
        }
    }

    foreach($produkte as $produkt)
    {
        // Suche nach dem Produktnamen und den Suchbegriffen des Produkts
        $namentlich = str_contains($eingabe, kleinschreiben($produkt['name']))
            || enthaelt_begriff($eingabe, $produkt['suchbegriffe']);

        // Suche nach den Suchbegriffen der Kategorie
        $kategorie = $kategorien[$produkt['kategorie']];
        $in_kategorie = enthaelt_begriff($eingabe, $kategorie['suchbegriffe']);

        // weder Kategorie noch Produkt genannt, aber Kriterien: alle Produkte kommen in Frage
        if(!$kategorie_genannt && !$produkt_genannt && kriterien_vorhanden($kriterien))
        {
            $in_kategorie = true;
        }

        if($namentlich)
        {
            $gefundene_produkte[] = $produkt;       // namentlich genannt: immer aufnehmen
        }
        elseif($in_kategorie && produkt_passt($produkt, $kriterien))
        {
            $gefundene_produkte[] = $produkt;       // passt zur Kategorie und zu den Kriterien
        }
    }

    return $gefundene_produkte;                     // alle infragekommenden Produkte als Array zurückgeben
}

// Gibt die Daten eines Produkts als eine Textzeile zurück,
// z. B. "- Aurora (Kreuzer): Preis 7.500.000 €, Besatzung 40 Personen, ..."
function produkt_beschreiben($produkt, $kategorien)
{
    $kategoriename = $kategorien[$produkt['kategorie']]['name'];
    $endpreis = endpreis_berechnen($produkt['preis'], $produkt['rabatt']);

    $text = "\n- " . $produkt['name'] . ' (' . $kategoriename . ')'
        . ': Preis ' . preis_formatieren($produkt['preis']);            // Produktname, Kategorie und Preis

    if($produkt['rabatt'] > 0)
    {
        $text .= ', zur Zeit ' . $produkt['rabatt'] . ' % Rabatt'
            . ', Endpreis ' . preis_formatieren($endpreis);              // Falls rabatt: Rabatt und Endpreis
    }

    $text .= ', Besatzung ' . $produkt['besatzung'] . ' Personen'
        . ', Reichweite ' . $produkt['reichweite'] . ' Lichtjahre';

    // ob Lieferbar oder nicht
    if($produkt['verfuegbar'])
    {
        $text .= ', sofort lieferbar.';
    }
    else
    {
        $text .= ', zur Zeit nicht lieferbar.';
    }

    return $text;
}

// Erweitert den System Prompt um die Produktinformationen.
// Wurden Produkte in der Eingabe gefunden, werden diese mit allen Daten angehängt;
// das Sprachmodell entscheidet dann selbst, welche Produkte am besten passen.
// Wurde kein Produkt gefunden, obwohl der Kunde Angaben (Preis, Besatzung, ...) gemacht hat,
// bekommt das Modell die Standardnachricht aus der Konfiguration.
// Wurde kein Produkt gefunden und es gibt keine Angaben, bekommt das Modell nur die Kategorien und fragt nach.
function system_prompt_erweitern($system_prompt, $gefundene_produkte, $kategorien, $kriterien, $config)
{
    // erkannte Suchkriterien mitgeben, damit das Modell weiß, wonach der Kunde sucht
    if(kriterien_vorhanden($kriterien))
    {
        $system_prompt .= "\n\nDer Kunde sucht ein Raumschiff mit folgenden Angaben: " . kriterien_beschreiben($kriterien) . '.';
    }

    if(count($gefundene_produkte) > 0)
    {
        $system_prompt .= "\n\nInformationen zu den Produkten, die zur Frage des Kunden passen:";

        foreach($gefundene_produkte as $produkt)
        {
            $system_prompt .= produkt_beschreiben($produkt, $kategorien);   // Beschreiben des Produkts für das LLM
        }

        $system_prompt .= "\n\nEntscheide anhand dieser Daten, welches Produkt am besten zur Frage des Kunden passt.";
    }
    elseif(kriterien_vorhanden($kriterien))
    {
        // Kunde hat Angaben gemacht, aber kein Raumschiff passt dazu: Standardnachricht vorgeben
        $system_prompt .= "\n\nEs wurde kein Raumschiff gefunden, das zu diesen Angaben passt."
            . ' Antworte dem Kunden genau mit dieser Nachricht: "' . $config['keine_treffer_nachricht'] . '"'
            . ' Nenne keine Modellnamen und keine Preise.';

        return $system_prompt;
    }
    else
    {
        // kein Produkt gefunden: nur die Kategorien mitgeben
        $system_prompt .= "\n\nDer Kunde hat kein bestimmtes Produkt genannt. Unsere Kategorien:";

        foreach($kategorien as $kategorie)
        {
            $system_prompt .= "\n- " . $kategorie['name'] . ': ' . $kategorie['beschreibung'];  // Mitgabe der Kategorie an das LLM
        }

        $system_prompt .= "\n\nNenne keine Modellnamen und keine Preise. Stelle die Kategorien kurz vor"
            . ' und frage den Kunden, wofür er das Raumschiff braucht.';
    }

    // Ergänzende Regeln, damit das Modell keine Daten erfindet
    $system_prompt .= "\n\nNenne Daten genau so, wie sie oben stehen."
        . ' Erfinde keine weiteren Eigenschaften (z. B. Geschwindigkeit oder Ladekapazität) und keine weiteren Modelle.'
        . ' Antworte in höchstens 4 Sätzen.';

    return $system_prompt;
}

// Gibt den Anzeigenamen eines Anbieters mit seinem Modell zurück,
// z. B. "Ollama · gemma3:1b" oder "OpenRouter · nemotron-3.5-super-vl"
function modell_anzeigename($anbieter, $config)
{
    if($anbieter == 'openrouter')
    {
        // "nvidia/nemotron-3.5-super-vl:free" wird zu "nemotron-3.5-super-vl" -> zur Vereinfachung der Anzeige
        $teile = explode('/', $config['openrouter_model']);
        $modell = $teile[count($teile) - 1];
        $modell = str_replace(':free', '', $modell);
        return 'OpenRouter · ' . $modell;
    }

    return 'Ollama · ' . $config['ollama_model'];
}

// API-Anfrage an den lokalen Ollama-Server
function ollama_api_call($payload, $url)
{
    $curl = curl_init();
    curl_setopt($curl, CURLOPT_URL, $url);
    curl_setopt($curl, CURLOPT_POSTFIELDS, json_encode($payload));
    curl_setopt($curl, CURLOPT_HTTPHEADER, array('Content-Type:application/json'));
    curl_setopt($curl, CURLOPT_RETURNTRANSFER, true);
    $result = curl_exec($curl);
    if(curl_errno($curl))
    {
        echo 'Request Error: ' . curl_error($curl);
    }
    curl_close($curl);
    return json_decode($result, true);
}

// API-Anfrage an OpenRouter (https://openrouter.ai)
function openrouter_api_call($payload, $url, $api_key)
{
    $curl = curl_init();
    curl_setopt($curl, CURLOPT_URL, $url);
    curl_setopt($curl, CURLOPT_POSTFIELDS, json_encode($payload));
    curl_setopt($curl, CURLOPT_HTTPHEADER, array('Content-Type:application/json', 'Authorization: Bearer ' . $api_key));
    curl_setopt($curl, CURLOPT_RETURNTRANSFER, true);
    $result = curl_exec($curl);
    if(curl_errno($curl))
    {
        echo 'Request Error: ' . curl_error($curl);
    }
    curl_close($curl);
    return json_decode($result, true);
}
?>
