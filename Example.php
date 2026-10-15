<!-- Example:
    Here's a connection QR frame, for exaple to put the QR into.
    The QR gets echo-ed into this div since the php module is inside of it. that way you can decide
    and manipulate where the QR goes.

    $qr_data is the data to generate the QR with
    qr_color sets the color of the QR modules (Filled in cells)
    Normally these are black, to give you an idea of what I mean with filled in cells.

    This modules currently also uses another include I added in this package, "get_IP_ADDRESS.php"
    that include is not currently present in this file, but when included changes nothing visually,
    it only adds a variable "$IP_ADDRESS" which is the Ip address that the server is hosted on.
-->

<?php include __DIR__ . "/includes/get_IP_ADDRESS.php" ?>
<div id="connectionQRframe">
    <?php
        $qr_data = "http://" . $IP_ADDRESS . ":8888" . $_SERVER["PHP_SELF"];
        $qr_color = [0, 0, 0];
        include __DIR__ . "/includes/qrImage.php";
    ?>
</div>