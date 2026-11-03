<?php
    require "includes/db.php";

    $sql = "SELECT id, `group`, special_notes FROM groups";
    $stmt = $pdo->prepare($sql);
    $stmt->execute();
    $records = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html lang="nl">
<head>
    <meta charset="UTF-8">
    <title>Groepen</title>
    <?php
        include_once "includes/head.php";
    ?>
</head>
<body>
    <?php
        include_once "includes/header.php";
    ?>

    <h2>Groepen overzicht</h2>

    <?php if (empty($records)): ?>
        <p>Geen gegevens gevonden in de database</p>
    <?php else: ?>
        <table>
            <thead>
                <tr>
                    <th>Groep</th>
                    <th>Beschrijving</th>
                </tr>
            </thead>
            
            <tbody>
                <?php foreach ($records as $row): ?>
                    <tr>
                        <td><?= htmlspecialchars($row['group']) ?></td>
                        <td><?= htmlspecialchars($row['special_notes']) ?></td>
                    
                        <td>
                            <div class="action-links">
                                <a href="editgroups.php?id=<?= $row['id'] ?>"
                                    id="action-links-edit">Edit
                                </a>
                                
                                <a href="deletegroups.php?id=<?= $row['id'] ?>"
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