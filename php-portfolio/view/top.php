<?php
/*
 * Oberer Teil aller HTML-Seiten.
 * Erwartet die Variablen $seitentitel (aus dem Controller) und $config.
 */

/** @var string $seitentitel Seitentitel aus dem Controller */
/** @var array  $config      Konfiguration aus config/config.php */
?><!doctype html>
<html lang="de">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($seitentitel . ' | ' . $config['firmenname']); ?></title>
    <link rel="stylesheet" href="css/app.css">
  </head>
  <body>
    <header class="kopfzeile">
      <div class="inhalt">
        <a class="logo" href="index.php">
          <img src="img/logo.svg" alt="" width="40" height="40">
          <span>Velo Neckar</span>
        </a>
