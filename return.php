<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);
    // include "../Includes/header.php";
    require "db.php";


$stmt2 = $pdo->prepare(
    "SELECT h.id, h.item_id, h.datetime_return, i.item_name, h.student_id
FROM history AS h
JOIN (
    SELECT item_id, MAX(id) AS id
    FROM history
    GROUP BY item_id
) AS s ON s.id = h.id
JOIN item_id AS i
    ON i.id = h.item_id
WHERE h.datetime_return IS NULL");
$stmt2->execute();
$skillArray = $stmt2->fetchAll(PDO::FETCH_ASSOC); // alle rijen ophalen
// haalt alle items op die nog niet teruggebracht zijn.
    
// =======================================
// FORM VERWERKING (STUREN NAAR DATABASE)
// =======================================
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $itemID = $_POST['itemid'] ?? '';
    $return = $_POST['return'] ?? '';
    
    if ($itemID && $studentID && $returnby) {
// echo "test 1";
    try {
        $pdo->beginTransaction();       // zorgt ervoor dat alle queries volledig moeten ingevuld zijn
// echo "test 2";
        $sql = "
            INSERT INTO history (, , )
            VALUES (:, :, :)
        ";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([
            ':itemID' => $itemID,
            ':studentID' => $studentID,
            ':return' => $return,
        ]);
    
        $pdo->commit();
        $melding = "Lening teruggebracht!";
        header('Location: return.php');
    // echo "test 3";
    } catch(Exception $e) {
        $pdo->RollBack();
        $melding = "Terugbrengen mislukt: " . $e->getMessage();
        echo $melding;
    }
}
}
// ============================
// FORM VERWERKING EINDE
// ============================

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Terugbrengen</title>
    
</head>

<br><br><br><br>
    <h2 style="left: 30px; margin-left: 80px;"> Item terugbrengen </h2>

<form method="POST" action="return.php">
    <div>
        <select name="skills" id="select_style">
            <?php foreach ($skillArray as $skillCounter): ?>
            <option value="<?php echo $skillCounter['id']; ?>">
                <?php echo 'Item: ' . $skillCounter['item_name'] . ' - studentnummer: ' . $skillCounter['student_id']; ?>
            </option>
            <?php endforeach; ?>
        </select>    
            <!-- OPTION FOR DESCRIPTION OF ITEM RETURN-->
        <p>Retour datum</p> 
        <input type="datetime-local" id="return" name="return" required>
        <input type="text" id="return_condition" name="return_condition" placeholder="Retour conditie">
        <button type="submit" style="margin: 20px;" id="VerzendBtn">Verzenden</button>
    </div>
</form>
</body>
</html>
