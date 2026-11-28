<?php
// Konfigurationsdatei
// Alle Daten, die bei der Installation eventuelle angepasst werden müssen
$config = array
(
    // Name des Unternehmens
    'firmenname' => 'Veritas Stellar Corp.', // Speichern des Firmennamens an zentralem Ort im Falle einer Änderung

    // Standardmäßiger LLM-Anbieter
    'llm_anbieter' => 'ollama',

    // Modell je Anbieter
    'openrouter_model' => 'nvidia/nemotron-3.5-super-vl:free',
    'ollama_model'     => 'gemma3:1b',

    // URL der OpenRouter-API und persönlicher API-Key (natürlich nicht vorgegeben)
    'openrouter_url'     => 'https://openrouter.ai/api/v1/chat/completions',
    'openrouter_api_key' => 'HIER-BITTE-IHREN-API-KEY',

    // Reasoning aus aufgrund der niedrigen Komplexität des Projekts
    // false = schnellere Antworten und weniger verbrauchte Tokens
    'openrouter_reasoning' => false,

    // URL des Ollama-API-Endpunkts
    'ollama_url' => 'http://localhost:11434/api/generate',

    // Grenzen für die Zahlensuche im Chatbot:
    // Zahlen unter 'grenze_besatzung' mit Kennwort wie "Personen" -> Suche nach Besatzung
    // Zahlen über 'grenze_preis' mit Kennwort wie "Preis" oder "Budget" -> Suche nach Preis
    'grenze_besatzung' => 10000,
    'grenze_preis'     => 100000,

    // Standardnachricht, wenn kein Raumschiff zu den Angaben des Kunden passt
    'keine_treffer_nachricht' => 'Zu Ihren Angaben haben wir leider kein passendes Raumschiff im Sortiment. '
        . 'Möchten Sie Ihre Angaben, zum Beispiel Budget oder Besatzung, anpassen? Dann suche ich gerne erneut für Sie.',

    // System Prompt: Anweisungen für das Large Language Model
    'system_prompt' => 'Du bist Nova, die Verkaufsassistentin der Veritas Stellar Corp. '
        . 'Die Firma hat ihren Sitz in den VESD (Vereinigte Eigenständige Staaten Deutschlands) '
        . 'und verkauft Raumschiffe: Shuttles, Sternenjäger, Frachtschiffe und Kreuzer. '
        . 'Du versuchst, den Kunden ein passendes Raumschiff zu verkaufen. '
        . 'Du antwortest kurz, freundlich und in deutscher Sprache. '
        . 'Preise in Euro. Du erfindest keine Produkte und keine Daten. '
        . 'Du schreibst normalen Text ohne Formatierungen wie ** oder #.'       
        // Wichtig für Gemma, da dieses Modell of Formattieren zu versucht
);
?>
