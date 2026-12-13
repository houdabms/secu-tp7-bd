<?php
  session_start();
   
   if(isset($_POST["valNom"]) && isset($_POST["valPrenom"]) && isset($_POST["valPoints"])){
	  $valNom = $_POST["valNom"];
      $valPrenom = $_POST["valPrenom"];
      $valPoints = $_POST["valPoints"];
	  
	  $_SESSION["valNom"] = $valNom;
      $_SESSION["valPrenom"] = $valPrenom;
      $_SESSION["valPoints"] = $valPoints;
	  
	  require_once"connexion.php";
      $stmnt = $pdo->prepare("INSERT INTO person (nom, prenom, points) VALUES (?, ?, ?) ");
      $stmnt->execute([$valNom,$valPrenom,$valPoints]);
  } 
  header("Location: persons.php");
  exit();
  
  
  
?>


