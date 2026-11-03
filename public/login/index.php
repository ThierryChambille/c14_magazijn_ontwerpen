<?php
// login.php
// Deze pagina toont het loginformulier én verwerkt de login.
// Als de login klopt -> doorsturen naar dashboard.php

session_start();          // Nodig om later in te loggen via session
require_once "../../includes/db.php";    // PDO verbinding
$error = "";

// Als er op de knop "Inloggen" is gedrukt, komt er een POST-request binnen
if ($_SERVER["REQUEST_METHOD"] === "POST") {

    // 1) Lees de input uit het formulier
    // trim() haalt spaties weg aan begin/eind
    $username = trim($_POST["username"] ?? "");
    $password = $_POST["user_password"] ?? "";
    // 2) Basis validatie (is er iets ingevuld?)
    if ($username === "" || $password === "") {
        $error = "Vul een overeenkomende gebruikersnaam én wachtwoord in.";
    } else {

        // 3) Haal de gebruiker op uit de database met een prepared statement
        // Zo voorkom je SQL-injectie.
        $stmt = $pdo->prepare("SELECT id, email, user_password FROM tb_users WHERE username = :username LIMIT 1");
        $stmt->execute([":username" => $username]);

        $user = $stmt->fetch(); // false if not found

        // 4) Check user exists and password matches
        if ($user && password_verify($password, $user["user_password"])) {

            // 5) Login is gelukt -> zet sessievariabelen
            session_regenerate_id(true);
            $_SESSION["logged_in"] = true;
            $_SESSION["user_id"] = $user["id"];               
            $_SESSION["email"] = $user["email"];
            $_SESSION["login_success"] = "Je bent succesvol ingelogd.";

            // Redirect to the protected page
            $_SESSION["id"] = $user["id"]; // ID from the matching database row
            header("Location: ../uitlenen/index.php");
            exit;

        } else {
            $error = "Onjuiste gebruikersnaam of wachtwoord.";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Vista</title>
    <link rel="stylesheet" href="../assets/css/login.css">
    <?php include_once '../../includes/head.php'?>
</head>
<body>
    <?php include_once '../../includes/header.php'?>

    <main>
        <div class="login_container">
            <h1 id="login" class="login_textcolor loginItems">Login</h1>
                <form action="" method="POST">
                    <h4 for="user_username" class="login_textcolor">Username:</h4>
                    <input type="text" id="user_username" class="loginInputs loginItems" name="username" required>
                    <h4 for="user_password" class="login_textcolor">Password:</h4>
                    <input type="password" id="user_password" class="loginInputs loginItems" name="user_password" required>
                    <input type="submit" id="loginButton" class="loginItems" value="login">
                    <?php if ($error !== ""): ?>
                        <p role="alert"><?php echo htmlspecialchars($error, ENT_QUOTES, "UTF-8"); ?></p>
                    <?php endif; ?>
                </form>
        </div>
    </main>

    <script src="../assets/javascript/script.js"></script>
</body>
</html>