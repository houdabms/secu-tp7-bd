<?php
 session_start(); //Début de la session Slide : 127
 //Vérification si les champs ont été remplis
 if(isset($_POST["valId"]) &&isset($_POST["valNom"]) && isset($_POST["valPrenom"]) && isset($_POST["valPoints"])){
     //Recupération des réponses du form Slide : 98
	 $valId = $_POST["valId"];
	 $valNom = $_POST["valNom"];
	 $valPrenom = $_POST["valPrenom"];
	 $valPoints = $_POST["valPoints"];
	 
	 //Sauvegarde des données dans les var superglobales SESSION pour garder les informations de l'utilisateur
	 $_SESSION["valId"] = $valId;
	 $_SESSION["valNom"] = $valNom;
	 $_SESSION["valPrenom"] = $valPrenom;
	 $_SESSION["valPoints"] = $valPoints;

   //Construction de la requete : Slide 83
   $stmnt = $pdo->prepare("UPDATE person SET nom = :nom, prenom = :prenom, points = :points WHERE id = :id");
   require_once"connexion.php";
   //Execution de la requete Slide : 98
   $stmnt->execute([
         ":nom" => $valNom,
         ":prenom" => $valPrenom,
         ":points" => $valPoints,
         ":id" => $valId
     ]);
	 exportJson($pdo);
 }
 //Redirection vers persons.php Slide : 93
 header("Location: persons.php");
 exit();
?>