<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Logout</title>
    <?php
        include "../../includes/head.php";
    ?>
</head>
<body>
</body>
</html>

<?php

    session_start();
    session_destroy();

    echo '<p style="font-size: 50px;">Je bent uitgelogd.</p> <a href="../uitlenen/index.php" id="startpage_btn" style="background-color: white;">Start pagina.</a> <br><br>';


?>
<script>
    function refreshPage(){
    window.location.reload();
} 
</script>