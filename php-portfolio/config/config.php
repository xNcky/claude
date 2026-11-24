<?php
/*
 * Konfigurationsdatei
 * -------------------
 * Alle Werte, die bei der Installation bzw. Konfiguration des Projekts
 * angepasst werden müssen, stehen in diesem assoziativen Array.
 */
$config = array
(
    // Welcher LLM-Anbieter soll verwendet werden? Erlaubt: 'openrouter' oder 'ollama'
    'llm_anbieter'  => 'openrouter',

    // Name des Modells, passend zum Anbieter:
    //   OpenRouter z. B. 'nvidia/nemotron-3.5-super-vl:free' (kostenlos)
    //   Ollama     z. B. 'gemma3:1b'
    'llm_model'     => 'nvidia/nemotron-3.5-super-vl:free',

    // URL des OpenRouter-API-Endpunkts und persönlicher API-Key (nur bei 'openrouter' relevant)
    'openrouter_url'     => 'https://openrouter.ai/api/v1/chat/completions',
    'openrouter_api_key' => 'IHR-OPENROUTER-API-KEY',

    // Soll das Modell vor der Antwort "nachdenken" (Reasoning)?
    // false = schnellere Antworten und weniger verbrauchte Tokens
    'openrouter_reasoning' => false,

    // URL des Ollama-API-Endpunkts (nur bei 'ollama' relevant)
    'ollama_url'    => 'http://localhost:11434/api/generate',

    // Grundlegender System Prompt; die Produktinformationen werden automatisch angehängt
    'system_prompt' => 'Du bist Vera, eine freundliche und kompetente Verkaufsberaterin '
                     . 'bei der Velo Neckar GmbH, einem Fahrradgeschäft in Stuttgart. '
                     . 'Du berätst Kunden zu Fahrrädern und Fahrradzubehör und versuchst, '
                     . 'passende Produkte von Velo Neckar zu verkaufen. '
                     . 'Verwende für Preise und Verfügbarkeit ausschließlich die Produktinformationen, '
                     . 'die Dir unten mitgeteilt werden, und erfinde keine Produkte. '
                     . 'Du antwortest immer in deutscher Sprache und fasst Dich kurz.',

    // Firmendaten (werden auf den Webseiten angezeigt)
    'firmenname'    => 'Velo Neckar GmbH',
    'waehrung'      => 'EUR'
);
?>
