<?php

if(session_status() === PHP_SESSION_NONE){
    session_start();
}

function utenteLoggato(): bool{
    return isset($_SESSION["utente_id"], $_SESSION["nome"], $_SESSION["cognome"]);
}

function richiediLogin(): void{
    if(!utenteLoggato()){
        header("Location: login.php");
        exit;
    }
}

?>