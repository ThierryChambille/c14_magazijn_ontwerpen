<?php
    require "../../includes/db.php";
    // =======================================
    // FORM VERWERKING (STUREN NAAR DATABASE)
    // =======================================

    $stmt2 = $pdo->prepare(
        "SELECT id, `group` from groups");
    $stmt2->execute();
    $groupArray = $stmt2->fetchAll(PDO::FETCH_ASSOC);


    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $special_notes = $_POST['special_notes'] ?? '';
        $group = $_POST['group'] ?? '';

        if ($special_notes && $group) {

            $sql = "
                INSERT INTO groups (special_notes, `group`)
                VALUES (:special_notes, :group)
            ";
            $stmt = $pdo->prepare($sql);
            $stmt->execute([
                ':special_notes' => $special_notes,
                ':group' => $group,
            ]);

            $melding = "&#9989; Gegevens succesvol opgeslagen!";
        } else {
            $melding = "&#10060; Vul alle velden in.";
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
    <title>Items aanmaken</title>
    <link rel="stylesheet" href="../assets/css/creategroups.css">
    <?php
        include "../../includes/head.php";
    ?>
</head>
<body>
    <?php
        include "../../includes/header.php";
    ?>

    <main>

        <div class ="form-container">
            <h2 id="title">Creër een groep</h2>

            <form method="POST" action="../creategroups">
                
                <div class="input-container">
                    <input class="inputs" type="text" id="group" name="group" placeholder="Groep naam" required>
                </div><br>

                <div class="input-container">
                    <input class="inputs" type="text" id="special_notes" name="special_notes" placeholder="Notities" required>
                </div><br>

                <button type="submit" id="VerzendBtn">Verzenden</button>
            </form>
        </div>

        <?php if (!empty($melding)) echo "<p>$melding</p>"; ?>

    </main>
</body>
</html>