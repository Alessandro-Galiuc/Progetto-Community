<?php
require_once "autenticazione.php";
require_once "db.php";

if (utenteLoggato()) {
    header("Location: index.php");
    exit;
}

$errori = [];
$email = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $email = trim($_POST["email"] ?? "");
    $password = trim($_POST["password"] ?? "");

    if (empty($email) || strlen($email) < 3 || strlen($email) > 100) {
        $errori[] = "L'email deve essere di minimo 3 e massimo 100 caratteri.";
    }

    if (empty($password) || strlen($password) < 6 || strlen($password) > 25) {
        $errori[] = "La password deve essere di minimo 6 e massimo 25 caratteri.";
    }

    try {
        if (count($errori) == 0) {
            // controllo se esiste già questo utente
            $stmt = $pdo->prepare("SELECT * FROM utenti WHERE email = ?");
            $ok = $stmt->execute([$email]);

            if (!$ok) {
                $errori[] = "Errore durante la verifica delle credenziali. Riprova più tardi.";
            } else {
                $utente = $stmt->fetch();

                if ($utente && password_verify($password, $utente["password"])) {
                    session_regenerate_id(true);
                    $_SESSION["utente_id"] = (int)$utente["idu"];
                    $_SESSION["nome"] = $utente["nome"];
                    $_SESSION["cognome"] = $utente["cognome"];

                    header("Location: index.php");
                    exit;
                }

                $errori[] = "Email o password non corretti. Riprova!";
            }
        }
    } catch (PDOException $e) {
        $errori[] = "Errore del database durante il login. Riprova più tardi!";
    }
}
?>

<!DOCTYPE html>
<html lang="it">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Accedi - Progetto Community</title>
    <!-- Bootstrap 5.3.8 CSS CDN -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    <?php require_once "menu.php"; ?>

    <main class="container py-5">
        <div class="row justify-content-center">
            <div class="col-md-6 col-lg-5">
                <h1 class="h2 mb-4 text-center">Accedi ora!</h1>

                <?php if (isset($_GET["registrato"]) && $_GET["registrato"] == 1): ?>
                    <div class="alert alert-success" role="alert">
                        Registrazione effettuata con successo. Accedi subito!
                    </div>
                <?php endif; ?>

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
                        <form method="post" action="login.php">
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

                            <div class="mb-4">
                                <label for="password" class="form-label fw-semibold">Password</label>
                                <input
                                    type="password"
                                    id="password"
                                    name="password"
                                    class="form-control"
                                    placeholder="Inserire la password..."
                                >
                            </div>

                            <div class="d-grid">
                                <button type="submit" class="btn btn-primary">Accedi</button>
                            </div>
                        </form>
                    </div>
                </div>

                <p class="text-center text-muted mt-3 mb-0">
                    Non hai un account? <a href="registrazione.php" class="link-primary fw-semibold">Registrati!</a>
                </p>
            </div>
        </div>
    </main>

    <!-- Bootstrap 5.3.8 JS Bundle CDN -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>