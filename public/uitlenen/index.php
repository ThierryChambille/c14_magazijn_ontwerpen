<?php
session_start();
if (isset($_SESSION["login_success"])) {
    $message = $_SESSION["login_success"];
    unset($_SESSION["login_success"]); // Show it only once
}
$loginSuccess = $_SESSION["login_success"] ?? "";
unset($_SESSION["login_success"]);

require "../../includes/db.php";

$stmt = $pdo->query(
    "SELECT
        i.id,
        i.item_name,
        i.description,
        CASE
            WHEN latest.latest_id IS NULL OR h.datetime_return IS NOT NULL THEN 1
            ELSE 0
        END AS is_available
    FROM item_id AS i
    LEFT JOIN (
        SELECT item_id, MAX(id) AS latest_id
        FROM history
        GROUP BY item_id
    ) AS latest ON latest.item_id = i.id
    LEFT JOIN history AS h ON h.id = latest.latest_id
    ORDER BY i.item_name
");

$items = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="nl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Uitlenen</title>
    <link rel="stylesheet" href="../assets/css/rental.css">
    <?php include "../../includes/head.php"; ?>
</head>
<body>

    <?php include "../../includes/header.php"; ?>

    <main>
        <?php if ($loginSuccess !== ""): ?>
            <p class="loginSuccess">
                <?= htmlspecialchars($loginSuccess, ENT_QUOTES, "UTF-8") ?>
            </p>
        <?php endif; ?>

            <?php if (isset($message)): ?>
    <script>
        alert(<?= json_encode($message) ?>);
    </script>
<?php endif; ?>


        <?php if (empty($items)): ?>
            <p>Er zijn nog geen items geregistreerd.</p>
        <?php else: ?>
            <?php foreach ($items as $item): ?>
                <?php if ((int) $item["is_available"] === 1): ?>
                    <a
                        class="loanBox"
                        href="borrow.php?id=<?= (int) $item["id"] ?>"
                        style="text-decoration: none;"
                    >
                        <img
                            class="loanImage"
                            src="../assets/images/rental.png"
                            alt=""
                        >
                        <h2 class="loanName">
                            <?= htmlspecialchars($item["item_name"], ENT_QUOTES, "UTF-8") ?>
                        </h2>

                        <?php if (!empty($item["description"])): ?>
                            <p class="loanName">
                                <?= htmlspecialchars($item["description"], ENT_QUOTES, "UTF-8") ?>
                            </p>
                        <?php endif; ?>

                        <p class="loanName">Beschikbaar — klik om te lenen</p>
                    </a>
                <?php else: ?>
                    <div class="loanBox loaned">
                        <img
                            class="loanImage"
                            src="../assets/images/rental.png"
                            alt=""
                        >
                        <h2 class="loanName">
                            <?= htmlspecialchars($item["item_name"], ENT_QUOTES, "UTF-8") ?>
                        </h2>

                        <?php if (!empty($item["description"])): ?>
                            <p class="loanName">
                                <?= htmlspecialchars($item["description"], ENT_QUOTES, "UTF-8") ?>
                            </p>
                        <?php endif; ?>

                        <p class="loanName">Momenteel uitgeleend</p>
                    </div>
                <?php endif; ?>
            <?php endforeach; ?>
        <?php endif; ?>
    </main>



    <script src="../assets/javascript/script.js"></script>
</body>
</html>