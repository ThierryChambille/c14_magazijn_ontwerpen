<?php
require "../includes/db.php";
$id = $_GET['id'] ?? null;
if (!$id) die("Geen ID opgegeven");

$stmt = $pdo->prepare("DELETE FROM groups WHERE id = :id");
$stmt->execute([':id' => $id]);

header("Location: ../public/grouplist"); // Stuur mij terug naar overzicht.php
exit;
?>