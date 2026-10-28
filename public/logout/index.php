<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Logout</title>
    <link rel="stylesheet" href="../assets/css/logout.css">
    <?php
        include "../../includes/head.php";
    ?>
</head>
<body>

    <?php
        include "../../includes/header.php";
    ?>

    <main>
        
        <?php

            session_start();
            session_destroy();

            echo '<div id="box">
                    <p id="text">Je bent uitgelogd!</p>
                    <a href="../uitlenen/index.php" id="startpageBtn">Ga naar de start pagina.</a>
                 </div>';

        ?>

    </main>

    <script>
            function refreshPage(){
            window.location.reload();
        } 
    </script>

    <script src="../assets/javascript/script.js"></script>

</body>
</html>