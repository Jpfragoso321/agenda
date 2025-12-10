<?php
 

 
if($_SERVER['SERVER_NAME']!= 'localhost') {
  $host = "localhost";
  $dbname = "ixcom_agenda1";
  $user = "ixcom_joao";
  $pass = "@Caca060405@";
 
}else{
 
$host = "localhost";
  $dbname = "agenda";
  $user = "root";
  $pass = "";
 
}
 
  try {
 
    $conn = new PDO("mysql:host=$host;dbname=$dbname", $user, $pass);
 
    // Ativar o modo de erros
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
 
  } catch(PDOException $e) {
    // erro na conexão
    $error = $e->getMessage();
    echo "Erro: $error";
  }