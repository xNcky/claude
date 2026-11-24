<?php
/*
 * Produktdaten
 * ------------
 * Mehrdimensionaler Array mit allen Produkten der Velo Neckar GmbH.
 * Jedes Produkt ist ein assoziativer Array mit folgenden Eigenschaften:
 *   name            Name des Produkts
 *   suchbegriffe    weitere Begriffe, unter denen das Produkt gefunden wird
 *   kategorie       Produktkategorie
 *   einsatz         Einsatzbereiche (Stadt, Pendeln, Touren, Sport, Gelände, Familie, Transport)
 *   preis           Preis in Euro (vor Rabatt)
 *   rabatt          Rabatt in Prozent
 *   verfuegbar      true = sofort lieferbar, false = nicht vorrätig
 *   mitfahrer       Anzahl Mitfahrer bzw. Passagiere zusätzlich zum Fahrer (0 = keine)
 *   elektrisch      true = mit Elektromotor
 *   reichweite      Reichweite des Akkus in km (0 = kein Akku)
 *   gewicht         Gewicht in kg
 *   zuladung        maximale Zuladung in kg (Fahrer + Gepäck, 0 = nicht relevant)
 *   gaenge          Anzahl der Gänge (0 = keine Schaltung)
 *   laufrad         Laufradgröße in Zoll (0 = nicht relevant)
 *   groesse_von     passende Körpergröße des Fahrers von ... cm (0 = nicht relevant)
 *   groesse_bis     passende Körpergröße des Fahrers bis ... cm
 *   farben          lieferbare Farben
 *   garantie        Garantie in Jahren
 *   beschreibung    kurze Produktbeschreibung
 *   bild            Dateiname des Produktbildes im Ordner img/
 */
$produkte = array
(
    array
    (
        'name'         => 'Stadtflitzer 28',
        'suchbegriffe' => array('Stadtrad', 'Citybike', 'City'),
        'kategorie'    => 'Citybike',
        'einsatz'      => array('Stadt', 'Pendeln'),
        'preis'        => 649.00,
        'rabatt'       => 0,
        'verfuegbar'   => true,
        'mitfahrer'    => 0,
        'elektrisch'   => false,
        'reichweite'   => 0,
        'gewicht'      => 15.5,
        'zuladung'     => 120,
        'gaenge'       => 7,
        'laufrad'      => 28,
        'groesse_von'  => 160,
        'groesse_bis'  => 195,
        'farben'       => array('Schwarz', 'Weiß', 'Mintgrün'),
        'garantie'     => 2,
        'beschreibung' => 'Leichtes Alltagsrad mit 7-Gang-Nabenschaltung, Gepäckträger und Nabendynamo.',
        'bild'         => 'stadtflitzer.svg'
    ),
    array
    (
        'name'         => 'Neckarblitz E-City',
        'suchbegriffe' => array('E-Bike', 'Pedelec', 'Elektro'),
        'kategorie'    => 'E-Bike',
        'einsatz'      => array('Stadt', 'Pendeln', 'Touren'),
        'preis'        => 2499.00,
        'rabatt'       => 10,
        'verfuegbar'   => true,
        'mitfahrer'    => 0,
        'elektrisch'   => true,
        'reichweite'   => 120,
        'gewicht'      => 24,
        'zuladung'     => 140,
        'gaenge'       => 8,
        'laufrad'      => 28,
        'groesse_von'  => 155,
        'groesse_bis'  => 195,
        'farben'       => array('Anthrazit', 'Dunkelgrün'),
        'garantie'     => 3,
        'beschreibung' => 'E-Citybike mit Mittelmotor (250 W), 500-Wh-Akku und bis zu 120 km Reichweite.',
        'bild'         => 'neckarblitz.svg'
    ),
    array
    (
        'name'         => 'Gipfelstürmer MTB',
        'suchbegriffe' => array('Mountainbike', 'MTB', 'Gelände', 'Trail'),
        'kategorie'    => 'Mountainbike',
        'einsatz'      => array('Gelände', 'Sport'),
        'preis'        => 1299.00,
        'rabatt'       => 15,
        'verfuegbar'   => true,
        'mitfahrer'    => 0,
        'elektrisch'   => false,
        'reichweite'   => 0,
        'gewicht'      => 13.2,
        'zuladung'     => 120,
        'gaenge'       => 12,
        'laufrad'      => 29,
        'groesse_von'  => 165,
        'groesse_bis'  => 200,
        'farben'       => array('Schwarz', 'Orange'),
        'garantie'     => 2,
        'beschreibung' => 'Hardtail-Mountainbike mit 29-Zoll-Laufrädern, 12-fach-Schaltung und Federgabel (120 mm).',
        'bild'         => 'gipfelstuermer.svg'
    ),
    array
    (
        'name'         => 'Gipfelstürmer E-MTB',
        'suchbegriffe' => array('E-Mountainbike', 'E-MTB', 'Fully'),
        'kategorie'    => 'E-Bike',
        'einsatz'      => array('Gelände', 'Sport', 'Touren'),
        'preis'        => 4299.00,
        'rabatt'       => 0,
        'verfuegbar'   => false,
        'mitfahrer'    => 0,
        'elektrisch'   => true,
        'reichweite'   => 90,
        'gewicht'      => 24.8,
        'zuladung'     => 130,
        'gaenge'       => 12,
        'laufrad'      => 29,
        'groesse_von'  => 170,
        'groesse_bis'  => 200,
        'farben'       => array('Schwarz'),
        'garantie'     => 3,
        'beschreibung' => 'Vollgefedertes E-Mountainbike mit 750-Wh-Akku und 150 mm Federweg.',
        'bild'         => 'gipfelstuermer-e.svg'
    ),
    array
    (
        'name'         => 'Asphaltpfeil Rennrad',
        'suchbegriffe' => array('Rennrad', 'Roadbike', 'Carbon'),
        'kategorie'    => 'Rennrad',
        'einsatz'      => array('Sport', 'Touren'),
        'preis'        => 1899.00,
        'rabatt'       => 5,
        'verfuegbar'   => true,
        'mitfahrer'    => 0,
        'elektrisch'   => false,
        'reichweite'   => 0,
        'gewicht'      => 8.2,
        'zuladung'     => 110,
        'gaenge'       => 22,
        'laufrad'      => 28,
        'groesse_von'  => 170,
        'groesse_bis'  => 200,
        'farben'       => array('Rot', 'Schwarz'),
        'garantie'     => 5,
        'beschreibung' => 'Carbon-Rennrad mit 8,2 kg Gewicht, Scheibenbremsen und 2x11-Schaltung.',
        'bild'         => 'asphaltpfeil.svg'
    ),
    array
    (
        'name'         => 'Schotterfuchs Gravel',
        'suchbegriffe' => array('Gravelbike', 'Gravel', 'Schotter'),
        'kategorie'    => 'Gravelbike',
        'einsatz'      => array('Touren', 'Sport', 'Pendeln'),
        'preis'        => 1499.00,
        'rabatt'       => 0,
        'verfuegbar'   => true,
        'mitfahrer'    => 0,
        'elektrisch'   => false,
        'reichweite'   => 0,
        'gewicht'      => 10.4,
        'zuladung'     => 130,
        'gaenge'       => 11,
        'laufrad'      => 28,
        'groesse_von'  => 165,
        'groesse_bis'  => 200,
        'farben'       => array('Sand', 'Olivgrün'),
        'garantie'     => 2,
        'beschreibung' => 'Aluminium-Gravelbike für Straße und Schotter, Reifen bis 45 mm, viele Ösen für Gepäck.',
        'bild'         => 'schotterfuchs.svg'
    ),
    array
    (
        'name'         => 'Lastesel Cargo',
        'suchbegriffe' => array('Lastenrad', 'Cargobike', 'Lastenfahrrad', 'Kindertransport'),
        'kategorie'    => 'Lastenrad',
        'einsatz'      => array('Familie', 'Transport', 'Stadt'),
        'preis'        => 3999.00,
        'rabatt'       => 8,
        'verfuegbar'   => true,
        'mitfahrer'    => 2,
        'elektrisch'   => true,
        'reichweite'   => 70,
        'gewicht'      => 45,
        'zuladung'     => 200,
        'gaenge'       => 5,
        'laufrad'      => 26,
        'groesse_von'  => 155,
        'groesse_bis'  => 195,
        'farben'       => array('Grau', 'Petrol'),
        'garantie'     => 3,
        'beschreibung' => 'Elektrisches Lastenrad mit Transportbox für bis zu zwei Kinder oder 80 kg Zuladung.',
        'bild'         => 'lastesel.svg'
    ),
    array
    (
        'name'         => 'Spatz 20 Kinderrad',
        'suchbegriffe' => array('Kinderrad', 'Kinderfahrrad', 'Kind', 'Kinder'),
        'kategorie'    => 'Kinderrad',
        'einsatz'      => array('Familie', 'Stadt'),
        'preis'        => 349.00,
        'rabatt'       => 0,
        'verfuegbar'   => true,
        'mitfahrer'    => 0,
        'elektrisch'   => false,
        'reichweite'   => 0,
        'gewicht'      => 8.5,
        'zuladung'     => 45,
        'gaenge'       => 3,
        'laufrad'      => 20,
        'groesse_von'  => 115,
        'groesse_bis'  => 135,
        'farben'       => array('Blau', 'Rot', 'Gelb'),
        'garantie'     => 2,
        'beschreibung' => 'Kinderfahrrad mit 20-Zoll-Rädern für Kinder von 6 bis 8 Jahren, nur 8,5 kg leicht.',
        'bild'         => 'spatz.svg'
    ),
    array
    (
        'name'         => 'Klappmax Faltrad',
        'suchbegriffe' => array('Faltrad', 'Klapprad', 'Pendler'),
        'kategorie'    => 'Faltrad',
        'einsatz'      => array('Pendeln', 'Stadt'),
        'preis'        => 799.00,
        'rabatt'       => 20,
        'verfuegbar'   => false,
        'mitfahrer'    => 0,
        'elektrisch'   => false,
        'reichweite'   => 0,
        'gewicht'      => 11.9,
        'zuladung'     => 110,
        'gaenge'       => 6,
        'laufrad'      => 20,
        'groesse_von'  => 150,
        'groesse_bis'  => 190,
        'farben'       => array('Silber', 'Schwarz'),
        'garantie'     => 2,
        'beschreibung' => 'Faltrad, in 15 Sekunden zusammengeklappt, ideal für Pendler mit Bus und Bahn.',
        'bild'         => 'klappmax.svg'
    ),
    array
    (
        'name'         => 'Zweisamkeit Tandem',
        'suchbegriffe' => array('Tandem', 'Zweisitzer', 'Paar'),
        'kategorie'    => 'Tandem',
        'einsatz'      => array('Touren', 'Familie'),
        'preis'        => 2199.00,
        'rabatt'       => 0,
        'verfuegbar'   => true,
        'mitfahrer'    => 1,
        'elektrisch'   => false,
        'reichweite'   => 0,
        'gewicht'      => 21,
        'zuladung'     => 220,
        'gaenge'       => 24,
        'laufrad'      => 28,
        'groesse_von'  => 160,
        'groesse_bis'  => 195,
        'farben'       => array('Blau'),
        'garantie'     => 3,
        'beschreibung' => 'Tandem für zwei Personen mit 24 Gängen, stabilem Stahlrahmen und hydraulischen Scheibenbremsen.',
        'bild'         => 'zweisamkeit.svg'
    ),
    array
    (
        'name'         => 'Dreispitz E-Dreirad',
        'suchbegriffe' => array('Dreirad', 'E-Dreirad', 'Senioren', 'Einkauf'),
        'kategorie'    => 'Dreirad',
        'einsatz'      => array('Stadt', 'Transport'),
        'preis'        => 3699.00,
        'rabatt'       => 0,
        'verfuegbar'   => false,
        'mitfahrer'    => 0,
        'elektrisch'   => true,
        'reichweite'   => 60,
        'gewicht'      => 38,
        'zuladung'     => 160,
        'gaenge'       => 7,
        'laufrad'      => 24,
        'groesse_von'  => 150,
        'groesse_bis'  => 190,
        'farben'       => array('Weiß', 'Bordeaux'),
        'garantie'     => 2,
        'beschreibung' => 'Elektrisches Dreirad mit tiefem Einstieg und großem Einkaufskorb, sicher und kippstabil.',
        'bild'         => 'dreispitz.svg'
    ),
    array
    (
        'name'         => 'Huckepack Kinderanhänger',
        'suchbegriffe' => array('Anhänger', 'Kinderanhänger', 'Fahrradanhänger', 'Buggy'),
        'kategorie'    => 'Zubehör',
        'einsatz'      => array('Familie', 'Transport'),
        'preis'        => 549.00,
        'rabatt'       => 10,
        'verfuegbar'   => true,
        'mitfahrer'    => 2,
        'elektrisch'   => false,
        'reichweite'   => 0,
        'gewicht'      => 13,
        'zuladung'     => 45,
        'gaenge'       => 0,
        'laufrad'      => 20,
        'groesse_von'  => 0,
        'groesse_bis'  => 0,
        'farben'       => array('Gelb', 'Grau'),
        'garantie'     => 2,
        'beschreibung' => 'Kinderanhänger für bis zu zwei Kinder, mit Regenverdeck und Federung, auch als Buggy nutzbar.',
        'bild'         => 'huckepack.svg'
    ),
    array
    (
        'name'         => 'Kopfsache Helm',
        'suchbegriffe' => array('Helm', 'Fahrradhelm', 'Kopfschutz'),
        'kategorie'    => 'Zubehör',
        'einsatz'      => array('Stadt', 'Pendeln', 'Touren'),
        'preis'        => 89.00,
        'rabatt'       => 0,
        'verfuegbar'   => true,
        'mitfahrer'    => 0,
        'elektrisch'   => false,
        'reichweite'   => 0,
        'gewicht'      => 0.35,
        'zuladung'     => 0,
        'gaenge'       => 0,
        'laufrad'      => 0,
        'groesse_von'  => 0,
        'groesse_bis'  => 0,
        'farben'       => array('Weiß', 'Schwarz', 'Neongelb'),
        'garantie'     => 2,
        'beschreibung' => 'Fahrradhelm mit integriertem LED-Rücklicht, Größen S bis L.',
        'bild'         => 'kopfsache.svg'
    ),
    array
    (
        'name'         => 'Bollwerk Faltschloss',
        'suchbegriffe' => array('Schloss', 'Fahrradschloss', 'Diebstahl'),
        'kategorie'    => 'Zubehör',
        'einsatz'      => array('Stadt', 'Pendeln'),
        'preis'        => 79.00,
        'rabatt'       => 10,
        'verfuegbar'   => true,
        'mitfahrer'    => 0,
        'elektrisch'   => false,
        'reichweite'   => 0,
        'gewicht'      => 1.4,
        'zuladung'     => 0,
        'gaenge'       => 0,
        'laufrad'      => 0,
        'groesse_von'  => 0,
        'groesse_bis'  => 0,
        'farben'       => array('Schwarz'),
        'garantie'     => 5,
        'beschreibung' => 'Faltschloss aus gehärtetem Stahl, 90 cm lang, Sicherheitsstufe 10 von 15.',
        'bild'         => 'bollwerk.svg'
    ),
    array
    (
        'name'         => 'Leuchtturm Lichtset',
        'suchbegriffe' => array('Licht', 'Lampe', 'Beleuchtung', 'Scheinwerfer'),
        'kategorie'    => 'Zubehör',
        'einsatz'      => array('Stadt', 'Pendeln', 'Touren'),
        'preis'        => 59.00,
        'rabatt'       => 0,
        'verfuegbar'   => true,
        'mitfahrer'    => 0,
        'elektrisch'   => false,
        'reichweite'   => 0,
        'gewicht'      => 0.2,
        'zuladung'     => 0,
        'gaenge'       => 0,
        'laufrad'      => 0,
        'groesse_von'  => 0,
        'groesse_bis'  => 0,
        'farben'       => array('Schwarz'),
        'garantie'     => 2,
        'beschreibung' => 'Akku-Lichtset (Front 70 Lux, Rücklicht) mit StVZO-Zulassung und USB-C-Ladung.',
        'bild'         => 'leuchtturm.svg'
    ),
    array
    (
        'name'         => 'Packesel Gepäcktasche',
        'suchbegriffe' => array('Tasche', 'Gepäcktasche', 'Packtasche', 'Satteltasche'),
        'kategorie'    => 'Zubehör',
        'einsatz'      => array('Pendeln', 'Touren'),
        'preis'        => 69.00,
        'rabatt'       => 0,
        'verfuegbar'   => false,
        'mitfahrer'    => 0,
        'elektrisch'   => false,
        'reichweite'   => 0,
        'gewicht'      => 1.1,
        'zuladung'     => 0,
        'gaenge'       => 0,
        'laufrad'      => 0,
        'groesse_von'  => 0,
        'groesse_bis'  => 0,
        'farben'       => array('Schwarz', 'Rot'),
        'garantie'     => 2,
        'beschreibung' => 'Wasserdichte Gepäckträgertasche mit 20 Litern Volumen und Klicksystem.',
        'bild'         => 'packesel.svg'
    )
);
?>
