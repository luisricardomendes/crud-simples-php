<?php 
$servername = "localhost"; 
$username = "root"; 
$password = ""; 
$database = "meu_crud";
//Conectando ao MySQL 
$conn = new mysqli($servername, $username, $password, $database);
//Verificando conexão 
if ($conn->connect_error) { die("Conexão falhou: " . $conn->connect_error); } 
?>