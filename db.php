<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

$host = getenv("DB_HOST");
$database = getenv("DB_NAME");
$utente_db = getenv("DB_USER");
$pwd_db = getenv("DB_PASSWORD");

try{
    $pdo = new PDO(
        "mysql:host={$host};dbname={$database};charset=utf8mb4",
        $utente_db,
        $pwd_db,
        [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        ]
    );
}catch(PDOException $e){
    die("Errore di connessione al database: " . $e->getMessage());
}

?>