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

    return $text;
}


/*
 * Erweitert den System Prompt aus der Konfigurationsdatei um
 *  1) eine kurze Übersicht über das gesamte Sortiment (nur Namen) und
 *  2) die ausführlichen Informationen der gefundenen Produkte.
 * Rückgabe: vollständiger System Prompt als String
 */
function system_prompt_erstellen($basis_prompt, $produkte, $gefundene_produkte, $waehrung)
{
    $prompt = $basis_prompt;

    // 1) Sortimentsübersicht, damit das Modell auf andere Produkte verweisen kann
    $namen = array();
    foreach ($produkte as $produkt)
    {
        $namen[] = $produkt['name'] . ' (' . $produkt['kategorie'] . ')';
    }
    $prompt .= "\n\nDas Sortiment von Velo Neckar umfasst: " . implode(', ', $namen) . '.';

    // 2) ausführliche Informationen zu den Produkten, nach denen gefragt wurde
    if (count($gefundene_produkte) > 0)
    {
        $prompt .= "\n\nDer Kunde fragt nach folgenden Produkten. Hier sind die genauen Produktinformationen:";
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
