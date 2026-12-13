<?php
 session_start();
 if(isset($_POST["valId"]) &&isset($_POST["valNom"]) && isset($_POST["valPrenom"]) && isset($_POST["valPoints"])){
     $valId = $_POST["valId"];
	 $valNom = $_POST["valNom"];
	 $valPrenom = $_POST["valPrenom"];
	 $valPoints = $_POST["valPoints"];
	 
	 $_SESSION["valId"] = $valId;
	 $_SESSION["valNom"] = $valNom;
	 $_SESSION["valPrenom"] = $valPrenom;
	 $_SESSION["valPoints"] = $valPoints;
 
   require_once"connexion.php";
   $stmnt = $pdo->prepare("UPDATE person SET nom = :nom, prenom = :prenom, points = :points WHERE id = :id");
   $stmnt->execute([
         ":nom" => $valNom,
         ":prenom" => $valPrenom,
         ":points" => $valPoints,
         ":id" => $valId
     ]);
 
 }
 header("Location: persons.php");
 exit();



?>