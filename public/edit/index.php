<?php
    require_once __DIR__ . "/../../includes/db.php";

    $id = $_GET['id'] ?? null;
    if (!$id) die("<br>&#10060; Geen ID opgegeven");

    $stmt2 = $pdo->prepare(
        "SELECT id, `group` from groups");
    $stmt2->execute();
    $groupArray = $stmt2->fetchAll(PDO::FETCH_ASSOC);


    // Opslaan
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $sql = "UPDATE item_id
                SET item_group = :item_group, item_name = :item_name, `location` = :location, `description` = :description
                WHERE id = :id";

        $stmt = $pdo->prepare($sql);
        $stmt->execute([
            ':item_name' => $_POST['item_name'],
            ':location' => $_POST['location'],
            ':description' => $_POST['description'],
            ':item_group' => $_POST['item_group'],
            ':id' => $id
        ]);

        header("Location: ../overview/index.php");
        exit;
    }

    // Data ophalen
    $stmt2 = $pdo->prepare("SELECT * FROM item_id WHERE id = :id");
    $stmt2->execute([':id' => $id]);
    $data = $stmt2->fetch();
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Edit</title>
    <link rel="stylesheet" href="../assets/css/edit.css">
    <?php
        include "../../includes/head.php";
    ?>
</head>
<body>
    <?php
        include "../../includes/header.php";
    ?>

    <main>

        <a href="../overview" id="pageBack">Terug</a>

        <div id="content">

            <h2>Record aanpassen</h2>

            <form method="post">

                Item:<br>
                <input class="inputs" type="text" name="item_name" value="<?= htmlspecialchars($data['item_name']) ?>"><br><br>

                Locatie:<br>
                <input class="inputs" type="text" name="location" value="<?= htmlspecialchars($data['location']) ?>"><br><br>

                Beschrijving:<br>
                <input class="inputs" type="text" name="description" value="<?= htmlspecialchars($data['description']) ?>"><br><br>

                <!--STILL NEEDS GROUP EDITING THROUGH A DROP DOWN MENU -->
                    <select name="item_group" id="item_group">
                        <?php foreach ($groupArray as $groupCounter): ?>
                            <option value="<?php echo $groupCounter['group']; ?>">
                                <?php echo 'Groep: ' . $groupCounter['group']?>
                            </option>
                        <?php endforeach; ?>
                    </select> 

                <div id="buttonDiv">
                    <button id="button" type="submit">Opslaan</button>
                <div>
            </form>

        <div>

    </main>

</body>
</html>