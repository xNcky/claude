<?php
/*
 * Produktdaten
 * ------------
 * Mehrdimensionaler Array mit allen Produkten der Velo Neckar GmbH.
 * Jedes Produkt ist ein assoziativer Array mit folgenden Eigenschaften:
 *   name          Name des Produkts
 *   suchbegriffe  weitere Begriffe, unter denen das Produkt gefunden wird
 *   kategorie     Produktkategorie
 *   preis         Preis in Euro (vor Rabatt)
 *   rabatt        Rabatt in Prozent
 *   verfuegbar    true = sofort lieferbar, false = nicht vorrätig
 *   beschreibung  kurze Produktbeschreibung
 *   bild          Dateiname des Produktbildes im Ordner img/
 */
$produkte = array
(
    array
    (
        'name'         => 'Stadtflitzer 28',
        'suchbegriffe' => array('Stadtrad', 'Citybike', 'City'),
        'kategorie'    => 'Citybike',
        'preis'        => 649.00,
        'rabatt'       => 0,
        'verfuegbar'   => true,
        'beschreibung' => 'Leichtes Alltagsrad mit 7-Gang-Nabenschaltung, Gepäckträger und Nabendynamo.',
        'bild'         => 'stadtflitzer.svg'
    ),
    array
    (
        'name'         => 'Neckarblitz E-City',
        'suchbegriffe' => array('E-Bike', 'Pedelec', 'Elektro'),
        'kategorie'    => 'E-Bike',
        'preis'        => 2499.00,
        'rabatt'       => 10,
        'verfuegbar'   => true,
        'beschreibung' => 'E-Citybike mit Mittelmotor (250 W), 500-Wh-Akku und bis zu 120 km Reichweite.',
        'bild'         => 'neckarblitz.svg'
    ),
    array
    (
        'name'         => 'Gipfelstürmer MTB',
        'suchbegriffe' => array('Mountainbike', 'MTB', 'Gelände', 'Trail'),
        'kategorie'    => 'Mountainbike',
        'preis'        => 1299.00,
        'rabatt'       => 15,
        'verfuegbar'   => true,
        'beschreibung' => 'Hardtail-Mountainbike mit 29-Zoll-Laufrädern, 12-fach-Schaltung und Federgabel (120 mm).',
        'bild'         => 'gipfelstuermer.svg'
    ),
    array
    (
        'name'         => 'Gipfelstürmer E-MTB',
        'suchbegriffe' => array('E-Mountainbike', 'E-MTB', 'Fully'),
        'kategorie'    => 'E-Bike',
        'preis'        => 4299.00,
        'rabatt'       => 0,
        'verfuegbar'   => false,
        'beschreibung' => 'Vollgefedertes E-Mountainbike mit 750-Wh-Akku und 150 mm Federweg.',
        'bild'         => 'gipfelstuermer-e.svg'
    ),
    array
    (
        'name'         => 'Asphaltpfeil Rennrad',
        'suchbegriffe' => array('Rennrad', 'Roadbike', 'Carbon'),
        'kategorie'    => 'Rennrad',
        'preis'        => 1899.00,
        'rabatt'       => 5,
        'verfuegbar'   => true,
        'beschreibung' => 'Carbon-Rennrad mit 8,2 kg Gewicht, Scheibenbremsen und 2x11-Schaltung.',
        'bild'         => 'asphaltpfeil.svg'
    ),
    array
    (
        'name'         => 'Schotterfuchs Gravel',
        'suchbegriffe' => array('Gravelbike', 'Gravel', 'Schotter'),
        'kategorie'    => 'Gravelbike',
        'preis'        => 1499.00,
        'rabatt'       => 0,
        'verfuegbar'   => true,
        'beschreibung' => 'Aluminium-Gravelbike für Straße und Schotter, Reifen bis 45 mm, viele Ösen für Gepäck.',
        'bild'         => 'schotterfuchs.svg'
    ),
    array
    (
        'name'         => 'Lastesel Cargo',
        'suchbegriffe' => array('Lastenrad', 'Cargobike', 'Lastenfahrrad', 'Kindertransport'),
        'kategorie'    => 'Lastenrad',
        'preis'        => 3999.00,
        'rabatt'       => 8,
        'verfuegbar'   => true,
        'beschreibung' => 'Elektrisches Lastenrad mit Transportbox für bis zu zwei Kinder oder 80 kg Zuladung.',
        'bild'         => 'lastesel.svg'
    ),
    array
    (
        'name'         => 'Spatz 20 Kinderrad',
        'suchbegriffe' => array('Kinderrad', 'Kinderfahrrad', 'Kind', 'Kinder'),
        'kategorie'    => 'Kinderrad',
        'preis'        => 349.00,
        'rabatt'       => 0,
        'verfuegbar'   => true,
        'beschreibung' => 'Kinderfahrrad mit 20-Zoll-Rädern für Kinder von 6 bis 8 Jahren, nur 8,5 kg leicht.',
        'bild'         => 'spatz.svg'
    ),
    array
    (
        'name'         => 'Klappmax Faltrad',
        'suchbegriffe' => array('Faltrad', 'Klapprad', 'Pendler'),
        'kategorie'    => 'Faltrad',
        'preis'        => 799.00,
        'rabatt'       => 20,
        'verfuegbar'   => false,
        'beschreibung' => 'Faltrad, in 15 Sekunden zusammengeklappt, ideal für Pendler mit Bus und Bahn.',
        'bild'         => 'klappmax.svg'
    ),
    array
    (
        'name'         => 'Kopfsache Helm',
        'suchbegriffe' => array('Helm', 'Fahrradhelm', 'Kopfschutz'),
        'kategorie'    => 'Zubehör',
        'preis'        => 89.00,
        'rabatt'       => 0,
        'verfuegbar'   => true,
        'beschreibung' => 'Fahrradhelm mit integriertem LED-Rücklicht, Größen S bis L.',
        'bild'         => 'kopfsache.svg'
    ),
    array
    (
        'name'         => 'Bollwerk Faltschloss',
        'suchbegriffe' => array('Schloss', 'Fahrradschloss', 'Diebstahl'),
        'kategorie'    => 'Zubehör',
        'preis'        => 79.00,
        'rabatt'       => 10,
        'verfuegbar'   => true,
        'beschreibung' => 'Faltschloss aus gehärtetem Stahl, 90 cm lang, Sicherheitsstufe 10 von 15.',
        'bild'         => 'bollwerk.svg'
    ),
    array
    (
        'name'         => 'Leuchtturm Lichtset',
        'suchbegriffe' => array('Licht', 'Lampe', 'Beleuchtung', 'Scheinwerfer'),
        'kategorie'    => 'Zubehör',
        'preis'        => 59.00,
        'rabatt'       => 0,
        'verfuegbar'   => true,
        'beschreibung' => 'Akku-Lichtset (Front 70 Lux, Rücklicht) mit StVZO-Zulassung und USB-C-Ladung.',
        'bild'         => 'leuchtturm.svg'
    ),
    array
    (
        'name'         => 'Packesel Gepäcktasche',
        'suchbegriffe' => array('Tasche', 'Gepäcktasche', 'Packtasche', 'Satteltasche'),
        'kategorie'    => 'Zubehör',
        'preis'        => 69.00,
        'rabatt'       => 0,
        'verfuegbar'   => false,
        'beschreibung' => 'Wasserdichte Gepäckträgertasche mit 20 Litern Volumen und Klicksystem.',
        'bild'         => 'packesel.svg'
    )
);
?>
