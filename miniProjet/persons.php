
<?php

 require_once "connexion.php";

 $stmnt = $pdo->query("SELECT id, nom, prenom, points FROM person ORDER BY id ASC");
 $total_rows = $pdo->query("SELECT COUNT(*) FROM person")->fetchColumn();
 $total_points = $pdo->query("SELECT COALESCE(SUM(points), 0) FROM person")->fetchColumn();
 
?>
 

<!DOCTYPE html>
<html lang ="en">
<head>
<meta charset="UTF-8">
    <title>Gestion des personnes</title>
	<link rel="stylesheet" href="style.css">
    
</head>

<body>
<h1>Système de gestion d'étudiants</h1>

<table class="table_container">
      
	<thead>
        <tr>
		    <th>N°</th>
		    <th>Nom</th>
			<th>Prénom</th>
			<th>Points</th>
        </tr>
    </thead>
	 
	<tbody>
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
   <div class="container_summary">
      <span class="row">Lignes Totales: <?php echo $total_rows; ?></span>
	  <span class="point">Total de points: <?php echo number_format($total_points, 1); ?></span>
    </div>
<div class="btn_container">
		<button class="add_btn" onclick="location.href='formAdd.php'">Ajouter</button>
		<button class="update_btn" onclick="location.href='formUpdate.php'">Modifier</button>
		<button class="delete_btn" onclick="location.href='formDelete.php'">Supprimer</button>
		</div>
		
</body>
</html>