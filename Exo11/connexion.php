<?php

  //Configuration pour le connecteur : Slide 80
 $host = "localhost";
 $user = "root";
 $password = "";
 $dbname = "db_persons";
 $port = 3306;
 
  //(DATA SOURCE NAME)
 $dsn = "mysql:host=$host;dbname=$dbname;port=$port;charset=utf8mb4";
  
  //Creation d'une instance de la classe pdo(pour se connecter au SGBD) Slide : 82
 $pdo = new PDO($dsn, $user, $password);
 
 function exportJson($pdo) {
    $rows = $pdo->query("SELECT id, nom, prenom, points FROM person ORDER BY id ASC")
                ->fetchAll(PDO::FETCH_ASSOC);
    file_put_contents("persons.json", json_encode($rows, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE), LOCK_EX);
}

?>