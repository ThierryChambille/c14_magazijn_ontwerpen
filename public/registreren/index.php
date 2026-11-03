<?php
    session_start();
    require "../../includes/db.php";

// =======================================
// FORM VERWERKING (STUREN NAAR DATABASE)
// =======================================
$melding = "";
$meldingType = "status";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['user_password'] ?? '';
    $email = trim($_POST['email'] ?? '');

    if ($username === '' || $password === '' || $email === '') {
        $melding = "Vul alle velden in.";
        $meldingType = "alert";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $melding = "Vul een geldig e-mailadres in.";
        $meldingType = "alert";
    } else {
        try {
            $sql = "
                INSERT INTO tb_users (username, user_password, email)
                VALUES (:username, :password, :email)
            ";
            $stmt = $pdo->prepare($sql);
            $stmt->execute([
                ':username' => $username,
                ':password' => password_hash($password, PASSWORD_DEFAULT),
                ':email' => $email,
            ]);

            $melding = "U hebt een account aangemaakt!";
        } catch (PDOException $e) {
            error_log("Account registration failed: " . $e->getMessage());
            $melding = "Registratie mislukt. Controleer of de gebruikersnaam of het e-mailadres al in gebruik is en probeer opnieuw.";
            $meldingType = "alert";
        }
    }
}
// ============================
// FORM VERWERKING EINDE
// ============================

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registreren</title>
    <link rel="stylesheet" href="../assets/css/registration.css">
    <?php
        include "../../includes/head.php";
    ?>
</head>
<body>
    <?php
        include "../../includes/header.php";
    ?>

    <main>
        <div id="registrationContainer">
            <form method="POST" action="" id="form_positioning">
                <h1 id="title">Registreren</h1>
                <?php if ($melding !== ""): ?>
                    <p id="melding" role="<?php echo $meldingType; ?>"><?php echo htmlspecialchars($melding, ENT_QUOTES, 'UTF-8'); ?></p>
                <?php endif; ?>
                <h4>Gebruikersnaam</h4>
                <input type="text" id="username" class="inputs" name="username" placeholder="Gebruikersnaam" value="<?php echo htmlspecialchars($_POST['username'] ?? '', ENT_QUOTES, 'UTF-8'); ?>" required>
                <h4>E-mail</h4>
                <input type="email" id="email" class="inputs" name="email" placeholder="Email adres" value="<?php echo htmlspecialchars($_POST['email'] ?? '', ENT_QUOTES, 'UTF-8'); ?>" required>
                <h4>Password</h4>
                <input type="password" id="password" class="inputs" name="user_password" placeholder="Wachtwoord" required>
                <!--BUTTONS-->
                <div id="buttons">
                    <button type="submit" id="submit" class="headerbuttons">Verzenden</button>
                    <a href="../login" id="inloggenPage" class="headerbuttons">Ga naar inloggen</a>
                </div>
            </form>
        </div>
    </main>
    
    <script src="../assets/javascript/script.js"></script>
</body>
</html>