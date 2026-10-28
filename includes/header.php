<header>
    <div id="mobileHeader">
        <a href="../uitlenen" id="logoLink">
            <img class="headerItems" id="logo" src="../assets/images/logo.png">
        </a>

        <svg xmlns="http://www.w3.org/2000/svg" id="mobileMenuBar" width="48" height="48" fill="currentColor" class="bi bi-list" viewBox="0 0 16 16">
            <path fill-rule="evenodd" d="M2.5 12a.5.5 0 0 1 .5-.5h10a.5.5 0 0 1 0 1H3a.5.5 0 0 1-.5-.5m0-4a.5.5 0 0 1 .5-.5h10a.5.5 0 0 1 0 1H3a.5.5 0 0 1-.5-.5m0-4a.5.5 0 0 1 .5-.5h10a.5.5 0 0 1 0 1H3a.5.5 0 0 1-.5-.5"/>
        </svg>
    </div>

    <nav id="navigation">
        <a href="../uitlenen" class="headerItems headerText" id="rentPage">Uitlenen</a>
        <a href="../geschiedenis" class="headerItems headerText" id="historyPage">Geschiedenis</a>
    </nav>

    <div id="userDropdown">
        <button class="dropbtn">Gebruikers</button>
        <button class="dropbtn"><?php echo !empty($_SESSION["logged_in"]) ? "Account" : "Gebruikers"; ?></button>
            <div class="dropdown-content">
                <?php if (!empty($_SESSION["logged_in"])): ?>
                    <a href="../logout">Uitloggen</a>
                <?php else: ?>
                    <a href="../registreren">Registratie</a>
                    <a href="../login">Inloggen</a>
                <?php endif; ?>
            </div>
    </div>
</header>

        <div class="dropdown-content">
            <a href="../registreren">Registratie</a>
            <a href="../login">Inloggen</a>
            <a href="../logout">Uitloggen</a>
        </div>
    </div>
</header>