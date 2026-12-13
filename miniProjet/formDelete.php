<?php
session_start();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Suppression</title>
	<link rel="stylesheet" href="style.css">
    
</head>
<body>
<h1>Supprimer un étudiant</h1>
<form class="form_container" action="deletePerson.php" method="Post">
	    
		<div class="form_group">
		<label class="fLabel" for="form_id">Id</label>
		<input class="fField" type="text" placeholder="Ex: 1..." id="form_id" name="valId">
		</div>
		
		<input class="btn" type="submit" value ="Supprimer" onclick="if (confirm('Etes-vous sûr de vouloir supprimer cet étudiant ?')) 
			location.href='formDelete.php'">
		<button type="button" class="btn" onclick="location.href='persons.php'">Annuler</button>
		
		 
	
	</form>

</body>
</html>