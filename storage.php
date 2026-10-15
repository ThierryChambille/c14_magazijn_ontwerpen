<?php
    require "db.php";

    $sql = "SELECT id, item_name, item_group, `location`, `description`, original_condition_photo FROM item_id";
    $stmt = $pdo->prepare($sql);
    $stmt->execute();
    $records = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html lang="nl">
<head>
    <meta charset="UTF-8">
    <title>Voorraad</title>
</head>
<body>

    <h2>Voorraad overzicht</h2>
    <?php if (empty($records)): ?>
        <p>Geen gegevens gevonden in de database</p>
    <?php else: ?>

    <table>
        <thead>
            <tr>
                <th>Image(verander voor image)</th>
                <th>Item</th>
                <th>Groep</th>
                <th>Locatie</th>
                <th>Beschrijving</th>
            </tr>
        </thead>

        <tbody>
            <?php foreach ($records as $row): ?>
                <tr>
                    <!-- <td><?= htmlspecialchars($row['original_condition_photo']) ?></td> -->
                    <td><?= htmlspecialchars($row['id']) ?></td>
                    <td><?= htmlspecialchars($row['item_name']) ?></td>
                    <td><?= htmlspecialchars($row['item_group']) ?></td>
                    <td><?= htmlspecialchars($row['location']) ?></td>
                    <td><?= htmlspecialchars($row['description']) ?></td>
                    
                    <td>
                        <div class="action-links">
                            <a href="edits.php?id=<?= $row['id'] ?>"
                            id="action-links-edit">Edit
                            </a>
                            
                            <a href="delete.php?id=<?= $row['id'] ?>"
                                id="action-links-delete"
                                onclick="return confirm('Weet je zeker dat je dit record wilt verwijderen?');">
                                Delete
                            </a>
                        </div>
                    </td>

                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
    <?php endif; ?>
</body>
</html>
