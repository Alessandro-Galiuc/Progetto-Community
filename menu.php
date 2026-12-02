<?php

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$loggato = isset($_SESSION["utente_id"]);
$paginaCorrente = basename($_SERVER["PHP_SELF"]);

?>

<nav class="navbar navbar-expand-lg navbar-dark bg-dark shadow-sm">
    <div class="container">
        <a class="navbar-brand fw-bold" href="index.php">Community</a>
        
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarCommunity" aria-controls="navbarCommunity" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navbarCommunity">
            <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                <li class="nav-item">
                    <a class="nav-link <?= $paginaCorrente === 'index.php' ? 'active' : '' ?>" href="index.php">Home</a>
                </li>
                <?php if ($loggato): ?>
                    <li class="nav-item">
                        <a class="nav-link <?= $paginaCorrente === 'inserisci.php' ? 'active' : '' ?>" href="inserisci.php">Inserisci post</a>
                    </li>
                <?php endif; ?>
            </ul>

            <div class="d-flex align-items-center gap-2">
                <?php if ($loggato): ?>
                    <span class="navbar-text text-light me-2">
                        Ciao, <strong><?= htmlspecialchars((string)$_SESSION["nome"] . " " . (string)$_SESSION["cognome"]) ?></strong>
                    </span>
                    <a href="logout.php" class="btn btn-outline-danger btn-sm">Esci</a>
                <?php else: ?>
                    <a href="login.php" class="btn btn-outline-light btn-sm">Accedi</a>
                    <a href="registrazione.php" class="btn btn-primary btn-sm">Registrati</a>
                <?php endif; ?>
            </div>
        </div>
    </div>
</nav>