<?php
session_start();
$loginSuccess = $_SESSION["login_success"] ?? "";
unset($_SESSION["login_success"]);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Uitlenen</title>
    <link rel="stylesheet" href="../assets/css/rental.css">
    <?php
        include "../../includes/head.php";
    ?>
</head>
<body>
    
    <?php
        include "../../includes/header.php";
    ?>

    <main>

        <div class="loanBox">
            <img class="loanImage" src="../assets/images/rental.png">
            <h2 class="loanName">Kabel</h2>
        </div>

        <div class="loanBox">
            <img class="loanImage" src="../assets/images/rental.png">
            <h2 class="loanName">Kabel</h2>
        </div>

        <div class="loanBox">
            <img class="loanImage" src="../assets/images/rental.png">
            <h2 class="loanName">Kabel</h2>
        </div>

        <div class="loanBox">
            <img class="loanImage" src="../assets/images/rental.png">
            <h2 class="loanName">Kabel</h2>
        </div>

        <div class="loanBox">
            <img class="loanImage" src="../assets/images/rental.png">
            <h2 class="loanName">Kabel</h2>
        </div>

        <div class="loanBox">
            <img class="loanImage" src="../assets/images/rental.png">
            <h2 class="loanName">Kabel</h2>
        </div>

        <div class="loanBox">
            <img class="loanImage" src="../assets/images/rental.png">
            <h2 class="loanName">Kabel</h2>
        </div>

        <div class="loanBox">
            <img class="loanImage" src="../assets/images/rental.png">
            <h2 class="loanName">Kabel</h2>
        </div>

    </main>

    <script src="../assets/javascript/script.js"></script>
    
</body>
</html>