<?php
session_start();
if(isset($_POST["valId"])){
     $valId = $_POST["valId"];

	 $_SESSION["valId"] = $valId;
	 
   require_once"connexion.php";
   $stmnt = $pdo->prepare("DELETE FROM person WHERE id = :id");
   $stmnt->execute([":id" => $valId]);
	
}
  header("Location: persons.php");
  exit();

?>