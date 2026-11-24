<?php
/*
 * Unterer Teil aller HTML-Seiten.
 */

/** @var array $config Konfiguration aus config/config.php */
?>
    </main>
    <footer class="fusszeile">
      <div class="inhalt">
        &copy; <?php echo date('Y') . ' ' . htmlspecialchars($config['firmenname']); ?>
        &middot; Fiktives Unternehmen für ein Studienprojekt
        &middot; <a href="kontakt.php">Impressum</a>
      </div>
    </footer>
  </body>
</html>
