<?php
session_start(); //Début de la session Slide : 127
//Vérification si les champs ont été remplis
if(isset($_POST["valId"])){
	//Recupération des réponses du form Slide : 98
     $valId = $_POST["valId"];
    //Sauvegarde des données dans les var superglobales SESSION pour garder les informations de l'utilisateur
	 $_SESSION["valId"] = $valId;
	 
   require_once"connexion.php";
  //Construction de la requete : Slide 83
   $stmnt = $pdo->prepare("DELETE FROM person WHERE id = :id");
   
   //Execution de la requete Slide : 98
   $stmnt->execute([":id" => $valId]);
   exportJson($pdo);
	
}

//Redirection vers persons.php Slide : 93
  header("Location: persons.php");
  exit();

?>