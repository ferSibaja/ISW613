<?php
// Ajusta el nombre de tu BD si es distinto:
$DB_HOST='127.0.0.1'; 
$DB_PORT='3306'; 
$DB_NAME='practica4';
$DB_USER='root'; $DB_PASS='';

$dsn="mysql:host=$DB_HOST;port=$DB_PORT;dbname=$DB_NAME;charset=utf8mb4";
$opt=[
  PDO::ATTR_ERRMODE=>PDO::ERRMODE_EXCEPTION,
  PDO::ATTR_DEFAULT_FETCH_MODE=>PDO::FETCH_ASSOC,
  PDO::ATTR_EMULATE_PREPARES=>false,
];
try { $pdo=new PDO($dsn,$DB_USER,$DB_PASS,$opt); }
catch(PDOException $e){ http_response_code(500); exit('Error de conexión a la base de datos'); }
