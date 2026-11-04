<?php
    require "../includes/db.php";

    $id = $_GET['id'] ?? null;
    if (!$id) die("<br>&#10060; Geen ID opgegeven");

    // Opslaan
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $sql = "UPDATE groups
                SET `group` = :group, special_notes = :special_notes
                WHERE id = :id";

        $stmt = $pdo->prepare($sql);
        $stmt->execute([
            ':group' => $_POST['group'],
            ':special_notes' => $_POST['special_notes'],
            ':id' => $id
        ]);

        header("Location: ../public/grouplist");
        exit;
    }

    // Data ophalen
    $stmt2 = $pdo->prepare("SELECT * FROM groups WHERE id = :id");
    $stmt2->execute([':id' => $id]);
    $data = $stmt2->fetch();
?>
<!DOCTYPE html>
<html>
<head><meta charset="UTF-8"><title>Edit</title></head>
<body>

<h2>Record aanpassen</h2>

<form method="post">
    Groep:<br>
    <input type="text" name="group" value="<?= htmlspecialchars($data['group']) ?> "><br><br>

    Beschrijving:<br>
    <input type="text" name="special_notes" value="<?= htmlspecialchars($data['special_notes']) ?>"><br><br>


    <button type="submit">Opslaan</button>
</form>

</body>
</html>
