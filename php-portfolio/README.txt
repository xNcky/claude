===============================================================================
  Velo Neckar – KI-Verkaufsassistent
  Portfolio „Einführung PHP“, DHBW Stuttgart
===============================================================================


1. BESCHREIBUNG DES PROJEKTES
-----------------------------
Dieses Projekt ist die Website der fiktiven Velo Neckar GmbH, eines
Fahrradfachgeschäfts in Stuttgart. Herzstück ist der Chatbot „Vera“, ein
Verkaufsassistent auf Basis eines Large Language Models (LLM), der über ein
Webformular Kundenfragen zu den Produkten des Unternehmens beantwortet.

So funktioniert der Chatbot:
  1) Der Kunde gibt eine Frage in das Webformular ein.
  2) Die Eingabe wird mit str_contains() nach Produktnamen, einzelnen Wörtern
     der Produktnamen und hinterlegten Suchbegriffen durchsucht. Die Suche
     wandelt dazu Eingabe und Suchbegriffe in Kleinbuchstaben um, damit z. B.
     „helm“ auch „Kopfsache Helm“ findet.
  3) Der System Prompt aus der Konfigurationsdatei wird erweitert um
       - eine kurze Übersicht über das ganze Sortiment (Name + Kategorie) und
       - die vollständigen Informationen (Beschreibung, Preis, Rabatt,
         Endpreis, Verfügbarkeit) aller gefundenen Produkte.
  4) Frage und System Prompt werden per CURL an das LLM geschickt
     (standardmäßig online über OpenRouter, alternativ lokal über
     Ollama).
  5) Frage, Antwort und die erkannten Produkte werden angezeigt.

Die Produktdaten (13 Produkte mit je 8 Eigenschaften) liegen in einem
mehrdimensionalen Array. Die Produkttabelle wird automatisch daraus erzeugt.


2. VERWENDUNGSZWECK
-------------------
Das Projekt zeigt, wie man mit PHP einen einfachen, produktbezogenen
Chatbot für den Kundensupport bzw. die Verkaufsberatung eines Online-Shops
umsetzen kann. Es entstand als Prüfungsleistung (Portfolio) im Modul
„Einführung PHP“. Unternehmen, Adressen und Produkte sind frei erfunden.


3. VORAUSSETZUNGEN
------------------
  - PHP 8.0 oder neuer (wegen str_contains()), getestet mit PHP 8.3
  - PHP-Erweiterung „curl“ (für die API-Anfragen)
  - empfohlen: PHP-Erweiterung „mbstring“ (für Umlaute in der Suche;
    ohne mbstring wird automatisch strtolower() verwendet)
  - Webserver mit PHP, z. B. XAMPP/Apache oder der eingebaute
    PHP-Entwicklungsserver
  - EINER der beiden LLM-Anbieter:
      a) OpenRouter (online, Standard), https://openrouter.ai
         verwendetes LLM: nvidia/nemotron-3.5-super-vl:free
         (kostenloses Modell von NVIDIA, benötigt einen API-Key;
         kostenlose Modelle haben ein Limit an Anfragen pro Tag)
      b) Ollama (lokal), https://ollama.com
         verwendetes LLM: gemma3:1b (mehrsprachiges Modell von Google)


4. PROJEKTDATEIEN
-----------------
portfolio/
├── config/
│   └── config.php        Konfigurationsdatei: LLM-Anbieter, Modell, URLs,
│                         API-Key, Reasoning, System Prompt, Firmenname,
│                         Währung
├── css/
│   └── app.css           Gestaltung aller Seiten (Farben, Menü, Tabelle,
│                         Chat-Darstellung, Anpassung an kleine Bildschirme)
├── img/                  Produktbilder (SVG) und Logo
├── model/
│   ├── funktionen.php    eigene Funktionen: Preisberechnung und -formatierung,
│   │                     Produktsuche, Erstellen des System Prompts,
│   │                     API-Anfragen an OpenRouter und Ollama
│   └── produktdaten.php  mehrdimensionaler Array mit 13 Produkten
│                         (Name, Suchbegriffe, Kategorie, Preis, Rabatt,
│                         Verfügbarkeit, Beschreibung, Bild)
├── view/
│   ├── top.php           oberer Teil der HTML-Seiten (Kopf, Logo)
│   ├── menue.php         Navigationsmenü, hebt die aktuelle Seite hervor
│   └── bottom.php        unterer Teil der HTML-Seiten (Fußzeile)
├── chatbot.php           Controller: der Chatbot-Assistent „Vera“
├── index.php             Controller: Homepage mit aktuellen Angeboten
├── kontakt.php           Controller: Kontakt, Öffnungszeiten und Impressum
├── produkte.php          Controller: HTML-Tabelle mit allen Produkten
└── README.txt            diese Datei

Die Controller binden mit require_once bzw. require die Konfiguration, das
Model (Produktdaten, Funktionen) und die Views (top, menue, bottom) ein.


5. INSTALLATION UND KONFIGURATION
---------------------------------
Schritt 1: Dateien kopieren
  Den Ordner „portfolio“ in das Web-Verzeichnis des Webservers kopieren,
  z. B. C:\xampp\htdocs\portfolio
  Alternativ im Ordner „portfolio“ den PHP-Entwicklungsserver starten:
      php -S localhost:8000
  und im Browser http://localhost:8000 aufrufen.

Schritt 2: Einen der beiden LLM-Anbieter einrichten (2a oder 2b)

Schritt 2a: Variante OpenRouter (online, voreingestellt)
  - Unter https://openrouter.ai/keys einen kostenlosen API-Key erzeugen
  - In config/config.php einstellen:
        'llm_anbieter'         => 'openrouter',
        'llm_model'            => 'nvidia/nemotron-3.5-super-vl:free',
        'openrouter_api_key'   => 'IHR-PERSÖNLICHER-API-KEY',
        'openrouter_reasoning' => false,
  - Mit 'openrouter_reasoning' => true denkt das Modell vor der Antwort
    nach; die Antworten dauern dann länger.
  - Andere Modelle von https://openrouter.ai/models können über
    'llm_model' eingetragen werden.

Schritt 2b: Variante Ollama (lokal)
  - Ollama installieren und starten:   ollama serve
  - Modell herunterladen:              ollama pull gemma3:1b
  - Test im Browser: http://localhost:11434 zeigt „Ollama is running“
  - In config/config.php einstellen:
        'llm_anbieter' => 'ollama',
        'llm_model'    => 'gemma3:1b',
        'ollama_url'   => 'http://localhost:11434/api/generate',

Schritt 3: Weitere Einstellungen (optional)
  - 'system_prompt'  Rolle und Verhalten des Chatbots anpassen; die
                     Produktinformationen werden automatisch angehängt
  - 'firmenname'     Name des Unternehmens auf allen Seiten
  - 'waehrung'       Währungskürzel für die Preisangaben

Schritt 4: Produkte anpassen (optional)
  Produkte können in model/produktdaten.php ergänzt oder geändert werden.
  Neue Produktbilder in den Ordner img/ legen und den Dateinamen bei
  'bild' eintragen. Produkttabelle und Chatbot übernehmen die Änderungen
  automatisch.

Hinweis: Kann das LLM nicht erreicht werden (z. B. Ollama nicht gestartet
oder ungültiger API-Key), zeigt der Chatbot eine Fehlermeldung an.
