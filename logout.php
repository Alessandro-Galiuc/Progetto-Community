<?php

// Carica la connessione al database una sola volta
// Se il file manca, PHP blocca l'esecuzione con un errore fatale
require_once "autenticazione.php";

$_SESSION = [];
session_destroy();

header("Location: index.php");

?>