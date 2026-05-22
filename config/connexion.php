<?php 
$hote    = 'localhost';    
$base    = 'auth_tp';     
$user    = 'root';         
$pass    = '';             
$charset = 'utf8mb4';      
 

$options = [ 
    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION, 
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,       
    PDO::ATTR_EMULATE_PREPARES   => false,                  
]; 

$dsn = "mysql:host=$hote;dbname=$base;charset=$charset"; 

try { 
    $pdo = new PDO($dsn, $user, $pass, $options); 
    
} catch (PDOException $e) { 
   
    die("Erreur : Impossible de se connecter a la base de donnees."); 
} 