<?php
    require "../includes/db.php";
    $id = $_GET['id'] ?? null;
    if (!$id) die("Geen ID opgegeven");

    $stmt = $pdo->prepare("DELETE FROM item_id WHERE id = :id");
    $stmt->execute([':id' => $id]);

    header("Location: ../public/overview"); // Stuur mij terug naar de index.php van de folder overview
    exit;
?>