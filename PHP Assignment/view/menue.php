        <!-- Navigationsmenü: der aktuelle Menüpunkt wird über $aktive_seite hervorgehoben -->
        <nav>
          <ul id="menue">
            <li>
              <a href="index.php" <?php if($aktive_seite == 'index') { echo 'class="aktiv"'; } ?>>        <!-- Link auf Seite mit Marker welche Seite ausgwählt ist -->
                <img src="img/home.svg" width="18" height="18" alt="">Startseite                          <!--      falls aktiv wird Klasse auf aktiv gesetzt -> CSS -->
              </a>
            </li>
            <li>
              <a href="produkte.php" <?php if($aktive_seite == 'produkte') { echo 'class="aktiv"'; } ?>>
                <img src="img/rocket.svg" width="18" height="18" alt="">Produkte
              </a>
            </li>
            <li>
              <a href="chatbot.php" <?php if($aktive_seite == 'chatbot') { echo 'class="aktiv"'; } ?>>
                <img src="img/helper.svg" width="18" height="18" alt="">Beratung
              </a>
            </li>
            <li>
              <a href="kontakt.php" <?php if($aktive_seite == 'kontakt') { echo 'class="aktiv"'; } ?>>
                <img src="img/contact.svg" width="18" height="18" alt="">Kontakt
              </a>
            </li>
          </ul>
        </nav>
      </div>
    </header>
    <main>
