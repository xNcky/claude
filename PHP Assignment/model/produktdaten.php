<?php
// Kategorien der Raumschiffe
// Schlüssel: Kurzname der Kategorie
// Jede Kategorie hat einen Namen, ein Bild, eine Beschreibung und Suchbegriffe.
// Die einzelnen Produkte haben kein eigenes Bild, sondern das Bild ihrer Kategorie.
// Suchbegriffe werden kleingeschrieben.
$kategorien = array
(
    'shuttle' => array
    (
        'name' => 'Shuttle',
        'bild' => 'shuttle.svg',
        'beschreibung' => 'Kleine, wendige Schiffe für Personentransport und kurze Strecken.',
        'suchbegriffe' => array('shuttle', 'passagierschiff', 'personentransport', 'familie', 'urlaub', 'ausflug', 'tourist', 'pendeln', 'taxi', 'privat', 'kurzstrecke', 'einsteiger')
    ),
    'sternenjaeger' => array
    (
        'name' => 'Sternenjäger',
        'bild' => 'starfighter.svg',
        'beschreibung' => 'Schnelle Ein- und Zweisitzer für Eskorte und Abfangeinsätze.',
        'suchbegriffe' => array('sternenjäger', 'jäger', 'jaeger', 'fighter', 'kampf', 'kämpf', 'verteidig', 'schutz', 'eskorte', 'wendig', 'schnell', 'abfang', 'patrouill', 'militär', 'pilot', 'einsitzer', 'zweisitzer')
    ),
    'frachtschiff' => array
    (
        'name' => 'Frachtschiff',
        'bild' => 'freighter.svg',
        'beschreibung' => 'Robuste Transporter für Waren, Rohstoffe und lange Handelsrouten.',
        'suchbegriffe' => array('fracht', 'transport', 'ladung', 'waren', 'güter', 'handel', 'rohstoff', 'lieferung', 'cargo', 'logistik', 'container', 'spedition', 'nutzlast')
    ),
    'kreuzer' => array
    (
        'name' => 'Kreuzer',
        'bild' => 'cruiser.svg',
        'beschreibung' => 'Große Schiffe für Expeditionen, Flottenführung und lange Missionen.',
        'suchbegriffe' => array('kreuzer', 'cruiser', 'flaggschiff', 'expedition', 'erkund', 'entdeck', 'mission', 'flotte', 'langstrecke', 'kommando', 'schlachtschiff', 'großraumschiff')
    )
);

// Produktdaten (mehrdimensionaler Array)
// Eigenschaften je Produkt:
//   name         - Produktname
//   suchbegriffe - weitere Begriffe, nach denen in der Kundeneingabe gesucht wird
//   kategorie    - Schlüssel aus dem Array $kategorien
//   preis        - Preis in Euro
//   rabatt       - Rabatt in Prozent
//   besatzung    - Anzahl der Besatzungsmitglieder
//   reichweite   - Reichweite in Lichtjahren
//   verfuegbar   - true, wenn das Raumschiff sofort lieferbar ist
$produkte = array
(
    // Shuttles
    array
    (
        'name' => 'Lyra S1',
        'suchbegriffe' => array('lyra'),
        'kategorie' => 'shuttle',
        'preis' => 120000,
        'rabatt' => 0,
        'besatzung' => 2,
        'reichweite' => 4,
        'verfuegbar' => true
    ),
    array
    (
        'name' => 'Lyra S2 Comfort',
        'suchbegriffe' => array('lyra', 'comfort'),
        'kategorie' => 'shuttle',
        'preis' => 185000,
        'rabatt' => 10,
        'besatzung' => 2,
        'reichweite' => 6,
        'verfuegbar' => true
    ),
    array
    (
        'name' => 'Pendler 8',
        'suchbegriffe' => array('pendler'),
        'kategorie' => 'shuttle',
        'preis' => 240000,
        'rabatt' => 0,
        'besatzung' => 3,
        'reichweite' => 5,
        'verfuegbar' => false
    ),
    array
    (
        'name' => 'Orbiter Taxi',
        'suchbegriffe' => array('orbiter', 'taxi'),
        'kategorie' => 'shuttle',
        'preis' => 95000,
        'rabatt' => 5,
        'besatzung' => 1,
        'reichweite' => 2,
        'verfuegbar' => true
    ),

    // Sternenjäger
    array
    (
        'name' => 'Falke MK-II',
        'suchbegriffe' => array('falke'),
        'kategorie' => 'sternenjaeger',
        'preis' => 410000,
        'rabatt' => 0,
        'besatzung' => 1,
        'reichweite' => 12,
        'verfuegbar' => true
    ),
    array
    (
        'name' => 'Nachtschwalbe',
        'suchbegriffe' => array('schwalbe', 'tarnung', 'tarnkappe', 'stealth'),
        'kategorie' => 'sternenjaeger',
        'preis' => 560000,
        'rabatt' => 0,
        'besatzung' => 1,
        'reichweite' => 15,
        'verfuegbar' => false
    ),
    array
    (
        'name' => 'Komet Duo',
        'suchbegriffe' => array('komet', 'duo'),
        'kategorie' => 'sternenjaeger',
        'preis' => 480000,
        'rabatt' => 15,
        'besatzung' => 2,
        'reichweite' => 18,
        'verfuegbar' => true
    ),
    array
    (
        'name' => 'Pfeil X',
        'suchbegriffe' => array('pfeil'),
        'kategorie' => 'sternenjaeger',
        'preis' => 350000,
        'rabatt' => 0,
        'besatzung' => 1,
        'reichweite' => 10,
        'verfuegbar' => true
    ),

    // Frachtschiffe
    array
    (
        'name' => 'Packesel 200',
        'suchbegriffe' => array('packesel'),
        'kategorie' => 'frachtschiff',
        'preis' => 890000,
        'rabatt' => 0,
        'besatzung' => 4,
        'reichweite' => 30,
        'verfuegbar' => true
    ),
    array
    (
        'name' => 'Packesel 500 XL',
        'suchbegriffe' => array('packesel'),
        'kategorie' => 'frachtschiff',
        'preis' => 1450000,
        'rabatt' => 5,
        'besatzung' => 6,
        'reichweite' => 35,
        'verfuegbar' => true
    ),
    array
    (
        'name' => 'Karawane',
        'suchbegriffe' => array('karawane', 'konvoi'),
        'kategorie' => 'frachtschiff',
        'preis' => 2100000,
        'rabatt' => 0,
        'besatzung' => 10,
        'reichweite' => 60,
        'verfuegbar' => false
    ),
    array
    (
        'name' => 'Erzträger Titan',
        'suchbegriffe' => array('erzträger', 'titan', 'bergbau'),
        'kategorie' => 'frachtschiff',
        'preis' => 3200000,
        'rabatt' => 10,
        'besatzung' => 14,
        'reichweite' => 45,
        'verfuegbar' => true
    ),

    // Kreuzer
    array
    (
        'name' => 'Aurora',
        'suchbegriffe' => array('aurora'),
        'kategorie' => 'kreuzer',
        'preis' => 7500000,
        'rabatt' => 0,
        'besatzung' => 40,
        'reichweite' => 120,
        'verfuegbar' => true
    ),
    array
    (
        'name' => 'Meridian',
        'suchbegriffe' => array('meridian', 'forschung', 'wissenschaft', 'labor'),
        'kategorie' => 'kreuzer',
        'preis' => 9800000,
        'rabatt' => 5,
        'besatzung' => 55,
        'reichweite' => 200,
        'verfuegbar' => true
    ),
    array
    (
        'name' => 'Bastion',
        'suchbegriffe' => array('bastion', 'festung'),
        'kategorie' => 'kreuzer',
        'preis' => 14500000,
        'rabatt' => 0,
        'besatzung' => 120,
        'reichweite' => 150,
        'verfuegbar' => false
    ),
    array
    (
        'name' => 'Veritas Prime',
        'suchbegriffe' => array('prime'),
        'kategorie' => 'kreuzer',
        'preis' => 22000000,
        'rabatt' => 0,
        'besatzung' => 200,
        'reichweite' => 300,
        'verfuegbar' => true
    )
);
?>
