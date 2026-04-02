<?php
$host = 'localhost';
$dbname = 'school_tournamen';
$username = 'root';
$password = '';
try{
    $pdo = new
    PDO("mysql:host=$host;dbname=$dbname",$username,$password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE,PDO::ERRMODE_EXCEPTION);
} catch(PDOExcepton $e){
    de("connection failed: ".$e->getMessage());
}
?>   