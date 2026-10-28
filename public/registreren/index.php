<?php
    require "../../db.php";

// =======================================
// FORM VERWERKING (STUREN NAAR DATABASE)
// =======================================
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = $_POST['username'] ?? '';
    $password = $_POST['user_password'] ?? '';
    $email = $_POST['email'] ?? '';

    $hash = password_hash($password, PASSWORD_DEFAULT);
    echo "<br>";
    if ($username && $password && $email) {


    try {
        $pdo->beginTransaction();       // zorgt ervoor dat alle queries volledig moeten ingevuld zijn

        $sql = "
            INSERT INTO tb_users (username, user_password, email)
            VALUES (:username, :password, :email)
        ";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([
            ':username' => $username,
            ':password' => $hash,
            ':email' => $email,
        ]);
         
        $pdo->commit();
        $melding = "U hebt een account aangemaakt!";
    } catch(Exception $e) {
        $pdo->RollBack();
        $melding = "Registratie mislukt: " . $e->getMessage();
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
            <form method="POST" action="../registreren" id="form_positioning">
                <h1 id="title">Registreren</h1>
                <h4>Gebruikersnaam</h4>
                <input type="username" id="username" class="inputs" name="username" placeholder="Gebruikersnaam" required>
                <h4>E-mail</h4>
                <input type="email" id="email" class="inputs" name="email" placeholder="Email adres" required>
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