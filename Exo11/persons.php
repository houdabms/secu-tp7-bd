
<?php

 require_once "connexion.php";

  //Construction de la requete : Slide 83
 $stmnt = $pdo->query("SELECT id, nom, prenom, points FROM person ORDER BY id ASC");

 
?>
 

<!DOCTYPE html>
<html lang ="en">
<head>
<meta charset="UTF-8">
    <title>Gestion des personnes</title>
    
</head>

<body>
<div class="table_container">
<table border="1">
      
	<thead>
        <tr>
		    <th>N°</th>
		    <th>Nom</th>
			<th>Prénom</th>
			<th>Points</th>
        </tr>
    </thead>
	 
	<tbody>
	 <!--Récuperation des champs et leur affichage Slide : 85--!>
	<?php
	    while($row = $stmnt->fetch(PDO::FETCH_ASSOC)){ ?>
		   <tr>
		     <td><?php echo $row['id']?></td>
	         <td><?php echo $row['nom']?></td>
			 <td><?php echo $row['prenom']?></td>
			 <td><?php echo $row['points']?></td>
	       </tr>
		   
	<?php }?>
	</tbody>	   
</table>
   <div class="btn_container">
	 <button class="add_btn" onclick="location.href='formAdd.php'">Ajouter</button>
	 <button class="update_btn" onclick="location.href='formUpdate.php'">Modifier</button>
	 <button class="delete_btn" onclick="location.href='formDelete.php'">Supprimer</button>
	</div>
</div>
</body>
</html>