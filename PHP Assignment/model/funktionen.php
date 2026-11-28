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

// Durchsucht die Eingabe des Kunden nach Produkten.
// Ein Produkt wird gefunden, wenn in der Eingabe vorkommt:
//   - der Name des Produkts oder
//   - einer der Suchbegriffe des Produkts oder
//   - einer der Suchbegriffe seiner Kategorie (z. B. "Kreuzer")
// Gibt einen Array mit allen gefundenen Produkten zurück.
function produkte_suchen($eingabe, $produkte, $kategorien)
{
    // Eingabe kleinschreiben, da str_contains Groß- und Kleinschreibung unterscheidet
    $eingabe = strtolower($eingabe);
    $gefundene_produkte = array();

    foreach($produkte as $produkt)
    {
        $gefunden = false;      // Standardmäßig gefunden als false

        // Suche nach dem Produktnamen
        if(str_contains($eingabe, strtolower($produkt['name'])))
        {
            $gefunden = true;      // falls gefunden, dann true und aufnahme ins Array in Zeile 56ff
        }

        // Suche nach den Suchbegriffen des Produkts
        foreach($produkt['suchbegriffe'] as $suchbegriff)
        {
            if(str_contains($eingabe, $suchbegriff))
            {
                $gefunden = true;
            }
        }

        // Suche nach den Suchbegriffen der Kategorie
        $kategorie = $kategorien[$produkt['kategorie']];
        foreach($kategorie['suchbegriffe'] as $suchbegriff)
        {
            if(str_contains($eingabe, $suchbegriff))
            {
                $gefunden = true;
            }
        }

        if($gefunden) {                             // falls gefunden 
            $gefundene_produkte[] = $produkt;       // Aufnahme ins Array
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
// Wurde kein Produkt gefunden, bekommt das Modell nur die Kategorien und fragt nach.
function system_prompt_erweitern($system_prompt, $gefundene_produkte, $kategorien)
{
    if(count($gefundene_produkte) > 0)
    {
        $system_prompt .= "\n\nInformationen zu den Produkten, die zur Frage des Kunden passen:";

        foreach($gefundene_produkte as $produkt)
        {
            $system_prompt .= produkt_beschreiben($produkt, $kategorien);   // Beschreiben des Produkts für das LLM
        }

        $system_prompt .= "\n\nEntscheide anhand dieser Daten, welches Produkt am besten zur Frage des Kunden passt.";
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
