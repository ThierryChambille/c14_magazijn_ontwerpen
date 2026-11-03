<?php
  include "../../includes/db.php";
session_start();

if (!isset($_SESSION["id"])) {
    header("Location: ../login/index.php");
    exit;
}

  $perPage = 25;
  $page = max(1, (int) ($_GET['page'] ?? 1));

  $countStmt = $pdo->query(
      "SELECT COUNT(*)
      FROM item_id AS i
      JOIN history AS h ON h.item_id = i.id"
  );
  $totalRecords = (int) $countStmt->fetchColumn();
  $totalPages = max(1, (int) ceil($totalRecords / $perPage));
  $page = min($page, $totalPages);
  $offset = ($page - 1) * $perPage;

  $stmt = $pdo->prepare(
      "SELECT
          i.id, i.item_name, i.description, i.item_group, i.location,
          h.student_id, h.datetime_loan, h.datetime_return,
          h.datetime_returnby, h.return_condition
      FROM item_id AS i
      JOIN history AS h ON h.item_id = i.id
      ORDER BY h.datetime_loan DESC, h.id DESC
      LIMIT :limit OFFSET :offset"
  );
  $stmt->bindValue(':limit', $perPage, PDO::PARAM_INT);
  $stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
  $stmt->execute();
  $records = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="nl">
<head>
    <meta charset="UTF-8">
    <title>Geschiedenis</title>
    </head>
    <link rel="stylesheet" href="../assets/css/history.css">
    <?php
      include_once "../../includes/head.php";
    ?>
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
                <th onclick="sortTable(4)">Locatie</th>
                <th onclick="sortTableNR(5)">Geleend aan</th>
                <th onclick="sortTable(6)">Datum Uitlening</th>
                <th onclick="sortTable(7)">Datum Retour Limiet</th>
                <th onclick="sortTable(8)">Datum Retour</th>
                <th onclick="sortTable(9)">Retour Conditie</th>
              </tr>
          </thead>

          <tbody>
              <?php foreach ($records as $row): ?>
              <tr id="table">
                  <td class="tableColumn" id="id"><?= htmlspecialchars($row['id']) ?></td>
                  <td class="tableColumn" id="itemName"><?= htmlspecialchars($row['item_name']) ?></td>
                  <td class="tableColumn" id="description"><?= htmlspecialchars($row['description']) ?></td>
                  <td class="tableColumn" id="itemGroup"><?= htmlspecialchars($row['item_group']) ?></td>
                  <td class="tableColumn" id="location"><?= htmlspecialchars($row['location']) ?></td>
                  <td class="tableColumn" id="studentId"><?= htmlspecialchars($row['student_id'] ?? 'nvt', ENT_QUOTES, 'UTF-8') ?></td>
                  <td class="tableColumn" id="datetimeLoan"><?= htmlspecialchars($row['datetime_loan'] ?? 'nvt', ENT_QUOTES, 'UTF-8') ?></td>
                  <td class="tableColumn" id="datetimeReturnby"><?= htmlspecialchars($row['datetime_returnby'] ?? 'nvt', ENT_QUOTES, 'UTF-8') ?></td>
                  <td class="tableColumn" id="datetimeReturn"><?= htmlspecialchars($row['datetime_return'] ?? 'nvt', ENT_QUOTES, 'UTF-8') ?></td>
                  <td class="tableColumn" id="returnCondition"><?= htmlspecialchars($row['return_condition'] ?? 'nvt', ENT_QUOTES, 'UTF-8') ?></td>
              </tr>
              <?php endforeach; ?>
          </tbody>
      </table>
          <!-- </a> -->
    </div>

    <nav id="pagination" aria-label="Paginering">
        <?php if ($page > 1): ?>
            <a class="links" href="?page=<?= $page - 1 ?>">Vorige</a>
        <?php endif; ?>

        <span>Pagina <?= $page ?> van de <?= $totalPages ?></span>

        <?php if ($page < $totalPages): ?>
            <a class="links" href="?page=<?= $page + 1 ?>">Volgende</a>
        <?php endif; ?>
    </nav>
  </main>

  <script src="../assets/javascript/history.js"></script>
</body>