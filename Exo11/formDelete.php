<?php
session_start(); //Début de la session Slide : 127
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Suppression</title>
    
</head>
<body>

<!-- Suppression form Slide : 102--!>
  <form class="form_container" action="deletePerson.php" method="Post">
	    
		<div class="form_group">
		<label class="fLabel" for="form_id">Id</label>
		<input class="fField" type="text" id="form_id" name="valId">
		</div>
		
		<input type="submit" value ="Supprimer">
		 
	
	</form>

</body>
</html>