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
        WHERE h.datetime_return IS NULL;");
    $stmt2->execute();
    $skillArray = $stmt2->fetchAll(PDO::FETCH_ASSOC); // alle rijen ophalen
    // haalt alle items op die nog niet teruggebracht zijn.
        
    // =======================================
    // FORM VERWERKING (STUREN NAAR DATABASE)
    // =======================================
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $datetime_return = $_POST['datetime_return'] ?? '';
        $return_condition = $_POST['return_condition'] ?? '';
        $id = $_POST['id'] ?? '';
        
        if ($datetime_return && $id)
            //  AND ($return_condition > $datetime_loan)
            {
        try {
            $pdo->beginTransaction();       // zorgt ervoor dat alle queries volledig moeten ingevuld zijn
            $sql = 
                "UPDATE history
                SET datetime_return = :datetime_return, return_condition = :return_condition
                WHERE id = :id";
            $stmt = $pdo->prepare($sql);
            $stmt->execute([
                ':datetime_return' => $datetime_return,
                ':return_condition' => $return_condition,
                ':id' => $id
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
    <title>Terugbrengen</title>
</head>

    <br><br><br><br>
        <h2 style="left: 30px; margin-left: 80px;">Item terugbrengen</h2>

    <form method="POST" action="return.php">
        <div>
            <select name="id" id="select_style">
                <?php foreach ($skillArray as $skillCounter): ?>
                    <option value="<?php echo $skillCounter['id']; ?>">
                        <?php echo 'Item: ' . $skillCounter['item_name'] . ' - studentnummer: ' . $skillCounter['student_id']; ?>
                    </option>
                <?php endforeach; ?>
            </select>    
            <p>Retour datum</p> 
            <input type="datetime-local" id="return" name="datetime_return" required>
            <label for="return_condition">Kies de retour status:</label>
            <select name="return_condition" id="return_condition" required>
                <option value="">--Please choose an option--</option>
                <option value="goed">goed</option>
                <option value="matig">matig</option>
                <option value="slecht">slecht</option>
                <option value="beschadigd">beschadigd</option>
                </select>
            <!-- <input type="text" id="return_condition" name="return_condition" placeholder="Retour conditie"> -->
            <button type="submit" style="margin: 20px;" id="VerzendBtn">Verzenden</button>
        </div>
    </form>
</body>
</html>
