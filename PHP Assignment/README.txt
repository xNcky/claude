=====================================================================
 Veritas Stellar Corp. - Chatbot-Verkaufsassistent
=====================================================================

BESCHREIBUNG
------------
Webseite eines fiktiven Raumschiff-Herstellers aus den VESD (Vereinigte
Eigenständige Staaten Deutschlands) mit einem KI-Chatbot ("Nova"), der
Kundenfragen zu den Produkten beantwortet. Alle Preise sind in Euro. Die Raumschiffe
sind in vier Kategorien eingeteilt: Shuttle, Sternenjäger, Frachtschiff
und Kreuzer (16 Modelle).

Der Chatbot durchsucht die Eingabe des Kunden nach Produktnamen,
Suchbegriffen und Kategorien. Die Daten der gefundenen Produkte werden
an den System Prompt angehängt, damit das Sprachmodell korrekte Preise,
Rabatte und Verfügbarkeiten nennen kann.

WICHTIG: Die Suche erkennt nur Produktnamen und Suchbegriffe (z. B. "Kreuzer",
"Fracht", "Familie"), keine Zahlen. Bei offenen Fragen ohne solche Begriffe,
z. B. "Welches Schiff passt für eine Besatzung von 50 Personen?", stellt der
Chatbot die Kategorien vor und fragt nach. Die Auswahl des passenden Produkts
trifft das Sprachmodell; kleine Modelle wie gemma3:1b können sich dabei irren.
Der Chatbot ist ausgelegt, mit einem Schiffsnamen oder einer Kategorie
gefragt zu werden.

VERWENDUNGSZWECK
----------------
Portfolio-Prüfungsleistung im Modul "Einführung PHP" (DHBW Stuttgart).
Demonstriert PHP-Grundlagen (Arrays, Funktionen, Formulare, include),
eine MVC-artige Verzeichnisstruktur und die Anbindung eines Large
Language Models über eine REST-API mit cURL und JSON.

VORAUSSETZUNGEN
---------------
- Webserver mit PHP, z. B. XAMPP (Apache)
- PHP 8.0 oder neuer (wegen str_contains), getestet mit PHP 8.2
- PHP-Erweiterung curl (in XAMPP standardmäßig aktiv)
- LLM, eine der beiden Varianten:
    a) Ollama (lokal) mit dem Modell gemma3:1b
         ollama pull gemma3:1b
         ollama serve

    b) OpenRouter (Cloud) mit dem kostenlosen Modell
       nvidia/nemotron-3.5-super-vl:free und einem API-Key von
       https://openrouter.ai/keys

       Alternativ sind auch diverse andere Openrouter Modelle möglich,
       durch ersetzen des Modellnamens ('openrouter_model' => 'IHR-MODELL')

PROJEKTDATEIEN
--------------
config/config.php       Konfiguration (Firmenname, LLM-Anbieter, Modell,
                        Server-Adressen, OpenRouter-API-Key, System Prompt)
css/app.css             Gestaltung aller Seiten
img/                    Symbole (SVG) für Logo, Menü und Kategorien
model/funktionen.php    Eigene Funktionen: Produktsuche, Aufbau des
                        System Prompts, API-Aufrufe für Ollama und OpenRouter,
                        Preisformatierung und Rabattberechnung
model/produktdaten.php  Kategorien und 16 Produkte als mehrdimensionale
                        Arrays
view/top.php            Oberer Teil jeder Seite (HTML-Kopf, Logo)
view/menue.php          Navigationsmenü (aktueller Menüpunkt hervorgehoben)
view/bottom.php         Unterer Teil jeder Seite (Fußzeile)
index.php               Startseite mit Kategorie-Übersicht
produkte.php            Tabelle aller Produkte, automatisch aus dem
                        Array erzeugt, filterbar nach Kategorie
chatbot.php             Chatbot-Assistent mit Webformular; sucht Produkte
                        in der Eingabe und fragt Ollama bzw. OpenRouter
kontakt.php             Kontakt und Impressum
README.txt              Diese Datei

INSTALLATION UND KONFIGURATION
------------------------------
1. Den Projektordner in das Verzeichnis htdocs von XAMPP kopieren.
2. Apache in XAMPP starten.
3. config/config.php anpassen:
     'ollama_model'         => Name des Ollama-Modells (Standard: gemma3:1b)
     'ollama_url'           => Adresse des Ollama-Servers
                               (Standard: http://localhost:11434/api/generate)
     'openrouter_model'     => Name des OpenRouter-Modells
     'openrouter_url'       => Adresse der OpenRouter-API
     'openrouter_api_key'   => eigener API-Key (nur bei 'openrouter' nötig)
     'openrouter_reasoning' => true/false: Modell "denkt" vor der Antwort nach
     'system_prompt'        => Grundanweisung für den Chatbot
4. Bei Ollama: "ollama serve" starten und das Modell herunterladen.
5. Im Browser aufrufen, z. B. http://localhost/<Ordnername>/index.php

KI-ERKLÄRUNG
------------------------------
Bei der Erstellung dieses Projekts wurde der KI-Assistent Claude
(Anthropic, über die Anwendung "Claude Code") als Programmierhilfe
eingesetzt.

Eigene Leistung:
- Idee und Konzept: fiktive Firma "Veritas Stellar Corp." aus den VESD,
  Verkauf von Raumschiffen, die vier Kategorien und die Ideen für die Symbole
- Grundgerüst des Projekts (Verzeichnisstruktur, Struktur und Grundlagen aller Seiten)
- Grundgerüst für Suche und Systemprompt-Erweiterung
- Vorgaben zu Design, Layout, Währung und Inhalten
- Testen des Chatbots, Finden von Fehlern (z. B. falsche Empfehlungen
  bei offenen Fragen) und Anstoßen der Verbesserungen
- eigene Anpassungen an Texten, Suchbegriffen und der Konfiguration
  (u. a. Umstellung von Groq auf OpenRouter)
- Formulieren und Verbessern des System Prompts

Wofür die KI hauptsächlich verwendet wurde:
- Ausformulieren der Produktdaten (16 Raumschiffe mit Preisen,
  Rabatten, Besatzung und Reichweite)
- Programmieren der Seiten und Funktionen -> hauptsächlich mit Variablen und Erweiterungen für Funktionen
  Produkttabelle mit Filter, Chatbot-Formular mit Modellauswahl,
  API-Aufrufe für Ollama und OpenRouter
- Produktsuche verbessern
- Gestaltung mit CSS (minimales, helles Design)
- Fehlersuche, Testen der Seiten und Grundgerüst dieser README-Datei

Die KI wurde ausdrücklich angewiesen, sich beim Programmierstil und
Niveau an den Vorlesungsskripten zu orientieren (array(), if/foreach,
htmlentities, cURL-Funktionen wie auf den Folien), damit der Code auch
für mich noch verständlich ist.
Der gesamte Code wurde von mir geprüft, getestet und nachvollzogen.
Die Kommentare sind alle handgeschrieben.

