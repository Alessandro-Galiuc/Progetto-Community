<?php
require_once "autenticazione.php";
require_once "db.php";

if (utenteLoggato()) {
    header("Location: index.php");
    exit;
}

// Inizializza l'array che conterrà eventuali messaggi di errore di validazione o registrazione
$errori = [];

$nome = "";
$cognome = "";
$email = "";

// Controlla se la pagina è stata raggiunta tramite invio di un modulo in POST
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $nome = trim($_POST["nome"] ?? "");
    $cognome = trim($_POST["cognome"] ?? "");
    $email = trim($_POST["email"] ?? "");
    $password = trim($_POST["password"] ?? "");
    $ripeti_password = trim($_POST["ripeti_password"] ?? "");

    if (empty($nome) || strlen($nome) < 3 || strlen($nome) > 25) {
        $errori[] = "Il nome deve essere di minimo 3 e massimo 25 caratteri.";
    }

    if (empty($cognome) || strlen($cognome) < 3 || strlen($cognome) > 25) {
        $errori[] = "Il cognome deve essere di minimo 3 e massimo 25 caratteri.";
    }

    if (empty($email) || strlen($email) < 3 || strlen($email) > 100) {
        $errori[] = "L'email deve essere di minimo 3 e massimo 100 caratteri.";
    }

    if (empty($password) || strlen($password) < 6 || strlen($password) > 25) {
        $errori[] = "La password deve essere di minimo 6 e massimo 25 caratteri.";
    } else {
        if ($password !== $ripeti_password) {
            $errori[] = "Le due password non sono uguali!";
        }
    }

    if (count($errori) == 0) {
        try {
            // controllo se esiste già questo utente
            $stmt = $pdo->prepare("SELECT idu FROM utenti WHERE email = ?");
            $stmt->execute([$email]);

            if ($stmt->fetch()) {
                $errori[] = "Questo utente esiste gia'!";
            } else {
                $hash = password_hash($password, PASSWORD_DEFAULT);
                $inserisci = $pdo->prepare("INSERT INTO utenti (nome, cognome, email, password) VALUES (?, ?, ?, ?)");
                $ok = $inserisci->execute([$nome, $cognome, $email, $hash]);

                if (!$ok || $inserisci->rowCount() === 0) {
                    $errori[] = "Registrazione non riuscita. Riprova!";
                } else {
                    header("Location: login.php?registrato=1");
                    exit;
                }
            }
        } catch (PDOException $e) {
            $errori[] = "Errore del database durante la registrazione. Riprova più tardi!";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="it">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registrazione - Progetto Community</title>
    <!-- Bootstrap 5.3.8 CSS CDN -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    <?php require_once "menu.php"; ?>

    <main class="container py-5">
        <div class="row justify-content-center">
            <div class="col-md-7 col-lg-5">
                <h1 class="h2 mb-4 text-center">Registrati ora!</h1>

                <?php if (count($errori)): ?>
                    <div class="alert alert-danger" role="alert">
                        <ul class="mb-0">
                            <?php foreach ($errori as $errore): ?>
                                <li><?= htmlspecialchars((string)$errore) ?></li>
                            <?php endforeach; ?>
                        </ul>
                    </div>
                <?php endif; ?>

                <div class="card shadow-sm border-0">
                    <div class="card-body p-4">
                        <form method="post" action="registrazione.php">
                            <div class="mb-3">
                                <label for="nome" class="form-label fw-semibold">Nome</label>
                                <input
                                    type="text"
                                    id="nome"
                                    name="nome"
                                    class="form-control"
                                    placeholder="Inserire il nome..."
                                    value="<?= htmlspecialchars($nome) ?>"
                                >
                                <div class="form-text">Tra 3 e 25 caratteri.</div>
                            </div>

                            <div class="mb-3">
                                <label for="cognome" class="form-label fw-semibold">Cognome</label>
                                <input
                                    type="text"
                                    id="cognome"
                                    name="cognome"
                                    class="form-control"
                                    placeholder="Inserire il cognome..."
                                    value="<?= htmlspecialchars($cognome) ?>"
                                >
                                <div class="form-text">Tra 3 e 25 caratteri.</div>
                            </div>

                            <div class="mb-3">
                                <label for="email" class="form-label fw-semibold">Email</label>
                                <input
                                    type="email"
                                    id="email"
                                    name="email"
                                    class="form-control"
                                    placeholder="Inserire l'email..."
                                    value="<?= htmlspecialchars($email) ?>"
                                >
                            </div>

                            <div class="mb-3">
                                <label for="password" class="form-label fw-semibold">Password</label>
                                <input
                                    type="password"
                                    id="password"
                                    name="password"
                                    class="form-control"
                                    placeholder="Inserire la password..."
                                >
                                <div class="form-text">Tra 6 e 25 caratteri.</div>
                            </div>

                            <div class="mb-4">
                                <label for="ripeti_password" class="form-label fw-semibold">Ripeti password</label>
                                <input
                                    type="password"
                                    id="ripeti_password"
                                    name="ripeti_password"
                                    class="form-control"
                                    placeholder="Inserire nuovamente la password..."
                                >
                            </div>

                            <div class="d-grid">
                                <button type="submit" class="btn btn-primary">Registrati</button>
                            </div>
                        </form>
                    </div>
                </div>

                <p class="text-center text-muted mt-3 mb-0">
                    Hai un account? <a href="login.php" class="link-primary fw-semibold">Accedi!</a>
                </p>
            </div>
        </div>
    </main>

    <!-- Bootstrap 5.3.8 JS Bundle CDN -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>