<?php
session_start();
require "../../includes/db.php";

$itemId = filter_var(
    $_GET["id"] ?? "",
    FILTER_VALIDATE_INT,
    ["options" => ["min_range" => 1]]
);

if ($itemId === false) {
    http_response_code(400);
    exit("Ongeldig item.");
}

$error = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $studentId = filter_var(
        $_POST["studentid"] ?? "",
        FILTER_VALIDATE_INT,
        ["options" => ["min_range" => 1, "max_range" => 999999]]
    );

    $returnByInput = $_POST["returnby"] ?? "";
    $returnBy = DateTime::createFromFormat("Y-m-d\TH:i", $returnByInput);
    $dateErrors = DateTime::getLastErrors();

    $validReturnDate =
        $returnBy !== false
        && ($dateErrors === false
            || ($dateErrors["warning_count"] === 0 && $dateErrors["error_count"] === 0))
        && $returnBy->format("Y-m-d\TH:i") === $returnByInput;

    if ($studentId === false) {
        $error = "Vul een geldig studentnummer in.";
    } elseif (!$validReturnDate) {
        $error = "Vul een geldige retourdatum in.";
    } else {
        try {
            $pdo->beginTransaction();

            // Lock the item while checking availability and creating the loan.
            $lockItem = $pdo->prepare(
                "SELECT id FROM item_id WHERE id = :itemId FOR UPDATE"
            );
            $lockItem->execute([":itemId" => $itemId]);

            if ($lockItem->fetchColumn() === false) {
                $pdo->rollBack();
                $error = "Dit item bestaat niet meer.";
            } else {
                $latestLoan = $pdo->prepare(
                    "SELECT datetime_return
                     FROM history
                     WHERE item_id = :itemId
                     ORDER BY id DESC
                     LIMIT 1"
                );
                $latestLoan->execute([":itemId" => $itemId]);
                $lastReturnDate = $latestLoan->fetchColumn();

                if ($lastReturnDate !== false && $lastReturnDate === null) {
                    $pdo->rollBack();
                    $error = "Dit item is ondertussen uitgeleend. Kies een ander item.";
                } else {
                    $insertLoan = $pdo->prepare(
                        "INSERT INTO history (student_id, item_id, datetime_returnby)
                         VALUES (:studentId, :itemId, :returnBy)"
                    );
                    $insertLoan->execute([
                        ":studentId" => $studentId,
                        ":itemId" => $itemId,
                        ":returnBy" => $returnBy->format("Y-m-d H:i:s"),
                    ]);

                    $pdo->commit();

                    $_SESSION["loan_success"] = "Lening opgeschreven!";
                    header("Location: borrow.php?id=" . $itemId);
                    exit;
                }
            }
        } catch (PDOException $exception) {
            if ($pdo->inTransaction()) {
                $pdo->rollBack();
            }

            error_log($exception->getMessage());
            $error = "De lening is niet opgeslagen. Probeer het opnieuw.";
        }
    }
}

$itemQuery = $pdo->prepare(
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
     WHERE i.id = :itemId"
);
$itemQuery->execute([":itemId" => $itemId]);
$item = $itemQuery->fetch(PDO::FETCH_ASSOC);

if (!$item) {
    http_response_code(404);
    exit("Dit item bestaat niet.");
}

$success = $_SESSION["loan_success"] ?? "";
unset($_SESSION["loan_success"]);
?>
<!DOCTYPE html>
<html lang="nl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Item lenen</title>
    <link rel="stylesheet" href="../assets/css/borrow.css">
    <?php include_once "../../includes/head.php"; ?>
</head>
<body>

    <?php include_once "../../includes/header.php"; ?>

    <main>
        <a  id="pageBack" href="index.php"><p>Terug</p></a>
        
        <h1 id="title">Item lenen</h1>

        <?php if ($success !== ""): ?>
            <p><?= htmlspecialchars($success, ENT_QUOTES, "UTF-8") ?></p>
        <?php endif; ?>

        <div class="container">
            <div id="image">

                <!-- 
                    // HIERONDER EVEN VOORBEELD CODE
                -->
                <img id="imageItems" src="../assets/images/rental.png">

                <!--
                    // IN DEZE DIV MOET DE CODE VOOR DE IMAGE VAN HET SPECIFIEKE ITEM STAAN
                -->

            </div>

            <div id="textAndInputs">
                <h2 id="itemName"><?= htmlspecialchars($item["item_name"], ENT_QUOTES, "UTF-8") ?></h2>

                <?php if (!empty($item["description"])): ?>
                    <p id="groupName"><?= htmlspecialchars($item["description"], ENT_QUOTES, "UTF-8") ?></p>
                <?php endif; ?>

                <?php if ($error !== ""): ?>
                    <p><?= htmlspecialchars($error, ENT_QUOTES, "UTF-8") ?></p>
                <?php endif; ?>

                <?php if ((int) $item["is_available"] === 1): ?>
                    <form id="form" method="POST" action="borrow.php?id=<?= (int) $item["id"] ?>">
                        <div id="studentInfo">
                            <label for="studentid">Studentnummer</label>
                            <input
                                type="number"
                                id="studentid"
                                name="studentid"
                                min="1"
                                max="999999"
                                required
                            >
                        </div>

                        <div id="retunInfo">
                            <label for="returnby">Retourdatum</label>
                            <input
                                type="datetime-local"
                                id="returnby"
                                name="returnby"
                                required
                            >
                        </div>

                        <button id="button" type="submit">Lenen</button>
                    </form>
                <?php else: ?>
                    <p>Dit item is momenteel uitgeleend.</p>
                <?php endif; ?>
            </div>
        </div>
    </main>

    <script src="../assets/javascript/script.js"></script>

</body>
</html>