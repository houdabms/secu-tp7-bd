<?php

  
 $host = "localhost"; 
 $user = "root";
 $password = "";
 $dbname = "db_persons";
 $port = 3306;
 
  //(DATA SOURCE NAME)
 $dsn = "mysql:host=$host;dbname=$dbname;port=$port;charset=utf8mb4";
  
  
 $pdo = new PDO($dsn, $user, $password); 

?>