<!doctype html>
<html lang="de">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <!-- Titel der Seite: wird im je nach Seite dynamisch in $seitentitel gesetzt -->
    <title><?php echo $seitentitel . ' - ' . $config['firmenname']; ?></title>
    <link rel="stylesheet" href="css/app.css">
  </head>
  <body>
    <header>
      <div id="kopfbereich">
        <a id="logo" href="index.php">
          <img src="img/ark.svg" width="36" height="36" alt="Logo">
          <?php echo $config['firmenname']; ?>
        </a>
