<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);
    session_start();
    // if (empty($_SESSION['logged_in'])) {
    //     header('Location: public/login/login.php');
    //     exit;
    // }
    // include "../Includes/header.php";
    require "db.php";
    ini_set('display_errors', 1);
    ini_set('display_startup_errors', 1);
    error_reporting(E_ALL);
        // include "../Includes/header.php";
        require "db.php";


    $stmt2 = $pdo->prepare(
        "SELECT i.id, i.item_name
        FROM Item_id AS i
        LEFT JOIN (
            SELECT item_id, MAX(id) AS latest_id
            FROM history
            GROUP BY item_id
        ) AS latest ON latest.item_id = i.id
        LEFT JOIN history AS h
        ON h.id = latest.latest_id
        WHERE latest.latest_id IS NULL
        OR h.datetime_return IS NOT NULL");

        
    $stmt2->execute();
    $skillArray = $stmt2->fetchAll(PDO::FETCH_ASSOC); // alle rijen ophalen
        
    // =======================================
    // FORM VERWERKING (STUREN NAAR DATABASE)
    // =======================================
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $itemID = $_POST['itemid'] ?? '';
        $studentID = $_POST['studentid'] ?? '';
        $returnby = $_POST['returnby'] ?? '';
        
        if ($itemID && $studentID && $returnby) {
        try {
            $pdo->beginTransaction();       // zorgt ervoor dat alle queries volledig moeten ingevuld zijn
            $sql = "
                INSERT INTO history (student_id, item_id, datetime_returnby)
                VALUES (:studentID, :itemID, :returnby)
            ";
            $stmt = $pdo->prepare($sql);
            $stmt->execute([
                ':itemID' => $itemID,
                ':studentID' => $studentID,
                ':returnby' => $returnby,
            ]);
        
            $pdo->commit();
            $melding = "Lening opgeschreven!";
            header('Location: borrow.php');

        // echo "test 3";
        } catch(Exception $e) {
            $pdo->RollBack();
            $melding = "Lening mislukt: " . $e->getMessage();
            echo $melding;
        }
    }}
    // ============================
    // FORM VERWERKING EINDE
    // ============================
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lenen</title>
    <link rel="stylesheet" href="public/assets/css/login.css">
    <?php include_once 'includes/head.php'?>
</head>
<?php include "includes/header.php"; ?>
<body>
    
<body>

    <br><br><br><br>
        <h2 style="left: 30px; margin-left: 80px;"> Item lenen </h2>

    <form method="POST" action="borrow.php">
        <div>
            <select name="itemid" id="select_style">

                <?php foreach ($skillArray as $skillCounter): ?>
                    <option value="<?php echo $skillCounter['id']; ?>">
                        <?php echo $skillCounter['item_name']; ?>
                    </option>
                <?php endforeach; ?>

            </select>

            <input type="number" id="studentid" name="studentid" placeholder="Student nummer" required>
            <p>Return by</p> 

            <input type="datetime-local" id="returnby" name="returnby" required>
            <button type="submit" style="margin: 20px;" id="VerzendBtn">Verzenden</button>

        </div>
    </form>
</body>
</html>