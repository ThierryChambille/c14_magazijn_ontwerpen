<?php
    require "../../includes/db.php";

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
    <link rel="stylesheet" href="../assets/css/grouplist.css">
    <?php
        include_once "../../includes/head.php";
    ?>
</head>
<body>
    <?php
        include_once "../../includes/header.php";
    ?>

    <main>

        <div id="content">
            <h2 id="title">Groepen overzicht</h2>

            <?php if (empty($records)): ?>
                <p>Geen gegevens gevonden in de database</p>
            <?php else: ?>
                <table>
                    <thead>
                        <tr>
                            <th>Groep</th>
                            <th>Beschrijving</th>
                            <th>wijzigingen</th>
                        </tr>
                    </thead>
                    
                    <tbody>
                        <?php foreach ($records as $row): ?>
                            <tr>
                                <td><?= htmlspecialchars($row['group']) ?></td>
                                <td><?= htmlspecialchars($row['special_notes']) ?></td>
                            
                                <td>
                                    <div class="action-links">
                                        <a class="links" href="../../editgroups.php?id=<?= $row['id'] ?>"
                                            id="action-links-edit">Edit
                                        </a>
                                        
                                        <a class="links" href="../../functions/deletegroups.php?id=<?= $row['id'] ?>"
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

        </div>
    </main>
</body>
</html>