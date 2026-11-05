<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);
    // include "../Includes/header.php";
    require "../../includes/db.php";

// if (!isset($_SESSION["id"])) {
//     header("Location: ../login/index.php");
//     exit;
// }



// make a warehouse page
// Filter sort by
    /*
    returned/loaned
    status
    returned by
    student number
    item id
    item name
    item loan number
        filter by individual groups, drop down menu
*/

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
$records = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="nl">
<head>
    <meta charset="UTF-8">
    <title>Overzicht</title>
    <link rel="stylesheet" href="../assets/css/overview.css">
    <?php
      include_once "../../includes/head.php";
    ?>
</head>
<body>
  <?php
    include_once "../../includes/header.php"; 
  ?>

    <main>
        <div class="form-container">
            <table id="myTable">
                <thead>
                    <tr>
                        <th onclick="sortTableNR(0)">Item ID</th>
                        <th onclick="sortTable(1)">Item Naam</th>
                        <th onclick="sortTable(2)">Beschrijving</th>
                        <th onclick="sortTable(3)">Groep</th>
                        <th onclick="sortTable(4)">Leen status</th>
                        <th onclick="sortTable(5)">Locatie</th>
                        <th onclick="sortTableNR(6)">Geleend aan</th>
                        <th onclick="sortTable(7)">Datum Uitlening</th>
                        <th onclick="sortTable(8)">Datum Retour Limiet</th>
                        <th>Wijzigingen</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($records as $row): ?>
                    <tr>
                        <td><?= htmlspecialchars($row['id']) ?></td>
                        <td><?= htmlspecialchars($row['item_name']) ?></td>
                        <td><?= htmlspecialchars($row['description']) ?></td>
                        <td><?= htmlspecialchars($row['item_group']) ?></td>
                        <td><?= htmlspecialchars($row['loan_status']) ?></td>
                        <td><?= htmlspecialchars($row['location']) ?></td>
                        <?php if ($row['loan_status'] === 'Geleend'): ?>
                        <td><?= htmlspecialchars((string) $row['student_id'], ENT_QUOTES, 'UTF-8') ?></td>
                        <td><?= htmlspecialchars((string) $row['datetime_loan'], ENT_QUOTES, 'UTF-8') ?></td>
                        <td><?= htmlspecialchars((string) $row['datetime_returnby'], ENT_QUOTES, 'UTF-8') ?></td>
                        <?php else: ?>
                            <td></td>
                            <td></td>
                            <td></td>
                        <?php endif; ?>
                        <td>
                                <div class="action-links">
                                    <a class="links" href="../edit?id=<?= urlencode((string) $row['id']) ?>"
                                    id="action-links-edit">Edit
                                    </a>
                                    
                                    <a class="links" href="../../functions/delete.php?id=<?= $row['id'] ?>"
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
        </div>
    </main>

    <script src="../assets/javascript/overview.js"></script>
</body>