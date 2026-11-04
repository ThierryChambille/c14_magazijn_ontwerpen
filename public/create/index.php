<?php

    require "../../includes/db.php";
    // =======================================
    // FORM VERWERKING (STUREN NAAR DATABASE)
    // =======================================

    $stmt2 = $pdo->prepare(
        "SELECT id, `group` from groups");
    $stmt2->execute();
    $groupArray = $stmt2->fetchAll(PDO::FETCH_ASSOC);

    $stmt3 = $pdo->query(
    "SELECT id, type_name
     FROM item_types
     ORDER BY type_name"
    );
    $itemTypes = $stmt3->fetchAll(PDO::FETCH_ASSOC);

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $item_name = $_POST['item_name'] ?? '';
        $item_image = $_POST['item_image'] ?? '';
        $item_group = $_POST['item_group'] ?? '';
        $location = $_POST['location'] ?? '';
        $description = $_POST['description'] ?? '';
        $original_condition = $_POST['original_condition'] ?? '';
        $original_condition_photo = $_POST['original_condition_photo'] ?? '';

        if ($item_name && $location && $description && $original_condition) {

            $sql = "
                INSERT INTO item_id (item_name, item_group, item_image, location, description, original_condition, original_condition_photo)
                VALUES (:item_name, :item_group, :item_image, :location, :description, :original_condition, :original_condition_photo)
            ";
            $stmt = $pdo->prepare($sql);
            $stmt->execute([
                ':item_name' => $item_name,
                ':item_image' => $item_image,
                ':item_group' => $item_group,
                ':location' => $location,
                ':description' => $description,
                ':original_condition' => $original_condition,            
                ':original_condition_photo' => $original_condition_photo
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
    <link rel="stylesheet" href="../assets/css/create.css">
    <?php
        include "../../includes/head.php";
    ?>
</head>
<body>
    <?php
        include "../../includes/header.php";
    ?>

<<<<<<< HEAD:public/create/index.php
    <main>
=======
    <?php if (!empty($melding)) echo "<p>$melding</p>"; ?>

    <div class ="form-container">
        <div>
            <h2>Invulformulier</h2>
            <form method="POST" action="create.php">
        
                <div class="input-container">
                    <input type="text" id="item_name" name="item_name" placeholder="Item naam" required>
                </div><br>

                 <select name="item_type_id" id="item_type_id" required>
                    <?php foreach ($itemTypes as $type): ?>
                        <option value="<?= (int) $type['id'] ?>">
                            <?= htmlspecialchars($type['type_name'], ENT_QUOTES, 'UTF-8') ?>
                        </option>
                    <?php endforeach; ?>
                </select>
                <br><br>

                <select name="item_group" id="item_group">
                    <?php foreach ($groupArray as $groupCounter): ?>
                        <option value="<?php echo $groupCounter['group']; ?>">
                            <?php echo 'Groep: ' . $groupCounter['group']?>
                        </option>
                    <?php endforeach; ?>
                </select>

                    <div class="input-container"><br>
                        <input type="text" id="location" name="location" placeholder="Opslag locatie">
                    </div><br>
>>>>>>> 8d904c5cd818766b41e5e5bb95bb305880fc6661:create.php

        <div class="form-container">
                <h2 id="title">Creër een item</h2>
                <form method="POST" action="../create">
            
                    <div class="input-container">
                        <input class="inputs" type="text" id="item_name" name="item_name" placeholder="Item naam" required>
                    </div><br>

                    <select name="item_group" id="item_group">
                        <?php foreach ($groupArray as $groupCounter): ?>
                            <option value="<?php echo $groupCounter['group']; ?>">
                                <?php echo 'Groep: ' . $groupCounter['group']?>
                            </option>
                        <?php endforeach; ?>
                    </select>

                        <div class="input-container"><br>
                            <input class="inputs" type="text" id="location" name="location" placeholder="Opslag locatie">
                        </div><br>

                        <div class="input-container">
                            <input class="inputs" type="text" id="description" name="description" placeholder="Beschrijving" required>
                        </div><br>

                        <div class="input-container">
                            <input class="inputs" type="text" id="original_condition" name="original_condition" placeholder="Orginele staat" required>
                        </div><br>

                        <div class="input-container">
                            <input class="inputs" type="text" id="original_condition_photo" name="original_condition_photo" placeholder="Upload een foto" >
                        </div><br>

                    <button type="submit" id="VerzendBtn">Verzenden</button>

                    <?php if (!empty($melding)) echo "<p>$melding</p>"; ?>
                </form>
        </div>

    </main>

</body>
</html>