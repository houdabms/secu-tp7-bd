<?php
require_once "connexion.php";
header("Content-Type: application/json; charset=utf-8");
$rows = $pdo->query("SELECT id, nom, prenom, points FROM person")->fetchAll(PDO::FETCH_ASSOC);
echo json_encode($rows, JSON_UNESCAPED_UNICODE);
?>