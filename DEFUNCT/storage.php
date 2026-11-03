<?php

    require "../includes/db.php";

$stmt = $pdo->query(    
        "SELECT i.id, i.item_name, i.description, i.item_group, i.location, h.student_id, h.datetime_loan, h.datetime_returnby,
    CASE
        WHEN latest.latest_id IS NULL OR h.datetime_return IS NOT NULL 
        THEN 'Beschikbaar' 
        ELSE 'Geleend' 
        END AS loan_status
FROM item_id as i
LEFT JOIN (
        SELECT item_id, MAX(id) AS latest_id
        FROM history
        GROUP BY item_id
    ) AS latest ON latest.item_id = i.id
    LEFT JOIN history AS h ON h.id = latest.latest_id
    ORDER BY i.id
");
    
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
                <th>Image</th>
                <th>Item</th>
                <th>Groep</th>
                <th>Locatie</th>
                <th>Beschrijving</th>
                <th>Geleend aan</th>
                <th>Datum Uitlening</th>
                <th>Datum Retour Limiet</th>
            </tr>
        </thead>

        <tbody>
            <?php foreach ($records as $row): ?>
                <tr>
                    <td><?= htmlspecialchars($row['id']) ?></td>
                    <td><?= htmlspecialchars($row['item_name']) ?></td>
                    <td><?= htmlspecialchars($row['item_group']) ?></td>
                    <td><?= htmlspecialchars($row['location']) ?></td>
                    <td><?= htmlspecialchars($row['description']) ?></td>
                   <td><?= htmlspecialchars($row['student_id'] ?? 'nvt', ENT_QUOTES, 'UTF-8') ?></td>
                    <td><?= htmlspecialchars($row['datetime_loan'] ?? 'nvt', ENT_QUOTES, 'UTF-8') ?></td>
                  <td><?= htmlspecialchars($row['datetime_returnby'] ?? 'nvt', ENT_QUOTES, 'UTF-8') ?></td>                     
                    
                    <td>
                        <div class="action-links">
                            <a href="../edits.php?id=<?= $row['id'] ?>"
                            id="action-links-edit">Edit
                            </a>
                            
                            <a href="../delete.php?id=<?= $row['id'] ?>"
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
