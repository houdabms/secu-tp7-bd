<?php
  session_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Modification</title>
	<link rel="stylesheet" href="style.css">
    
</head>
<body>
<h1>Modifier un etudiant</h1>
<form class="form_container" action="updatePerson.php" method="Post">
	    
		<div class="form_group">
		<label class="fLabel" for="form_id">Id</label>
		<input class="fField" type="text" placeholder="Ex: 1..."id=form_id" name="valId">
		</div>
		
		<div class="form_group">
		<label class="fLabel" for="form_nom">Nom</label>
		<input class="fField" type="text" placeholder="Ex: Aissaoui..." id="form_nom" name="valNom">
		</div>
		
		<div class="form_group">
		<label class="fLabel" for="form_prenom">Prénom</label>
		<input class="fField" type="text" placeholder="Ex: Adel..." id="form_prenom" name="valPrenom">
		</div>
		
		<div class="form_group">
		<label class="fLabel" for="form_points">Points</label>
		<input class="fField" type="number" step=0.1 placeholder="Ex: 13.2..." id="form_points" name="valPoints">
		</div>
		
		<input class="btn" type="submit" value ="Modifier">
		<button type="button" class="btn" onclick="location.href='persons.php'">Annuler</button>
	
	</form>

</body>
</html>