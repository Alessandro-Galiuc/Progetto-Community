<?php
require_once "autenticazione.php";
require_once "db.php";
require_once "Post.php";

if (!utenteLoggato()) {
    header("Location: login.php");
    exit;
}

if (!isset($_GET["idp"])) {
    header("Location: index.php");
    exit;
}

$idpost = $_GET["idp"];
$post = Post::prendiPostPerId($pdo, $idpost);
if ($_SESSION["utente_id"] != $post["idu"]) {
    header("Location: index.php");
    exit;
}

$errori = [];
$categorie = Post::prendiCategorie($pdo);
$modificato = false;

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $titolo = trim($_POST["titolo"] ?? "");
    $descrizione = trim($_POST["descrizione"] ?? "");
    $categoria = trim($_POST["categoria"] ?? "");
    $img = trim($_POST["img"] ?? "");

    if (empty($titolo) || strlen($titolo) < 5 || strlen($titolo) > 255) {
        $errori[] = "Il titolo deve essere di minimo 5 e massimo 255 caratteri.";
    }

    if (empty($descrizione) || strlen($descrizione) < 10 || strlen($descrizione) > 1000) {
        $errori[] = "La descrizione deve essere di minimo 10 e massimo 1000 caratteri.";
    }

    if (empty($categoria)) {
        $errori[] = "La categoria è obbligatoria";
    }

    if (empty($img) || strlen($img) < 10 || strlen($img) > 1000) {
        $errori[] = "L'immagine deve essere di minimo 10 e massimo 1000 caratteri.";
    }

    try {
        if (count($errori) == 0) {
            $nuovo = new Post($idpost, $titolo, $descrizione, $post["data"], $post["ora"], $img, (int)$_SESSION["utente_id"], (int)$categoria);
            if (!$nuovo->salva($pdo)) {
                $errori[] = "Errore nella modifica del nuovo posto. Riprova piu' tardi.";
            } else {
                $modificato = true;
                $post = Post::prendiPostPerId($pdo, $idpost);
            }
        }
    } catch (PDOException $e) {
        $errori[] = "Errore del database durante l'inserimento. Riprova più tardi! " . $e->getMessage();
    }
}
?>

<!DOCTYPE html>
<html lang="it">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Modifica il tuo post</title>
    <!-- Bootstrap 5.3.8 CSS CDN -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    <?php require_once "menu.php"; ?>

    <main class="container py-4">
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h1 class="h2 mb-0">Modifica il tuo post</h1>
                    <a href="index.php" class="btn btn-outline-secondary btn-sm">&larr; Torna alla Home</a>
                </div>

                <?php if ($modificato): ?>
                    <div class="alert alert-success" role="alert">
                        Post modificato con successo!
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
                        <div class="d-flex flex-column flex-sm-row align-items-start align-items-sm-center gap-3 pb-3 mb-4 border-bottom">
                            <?php if (!empty($post["img"])): ?>
                                <img
                                    src="<?= htmlspecialchars((string)$post["img"]) ?>"
                                    alt="<?= htmlspecialchars((string)$post["titolo"]) ?>"
                                    class="img-thumbnail rounded"
                                    style="width: 200px; height: 130px; object-fit: cover;"
                                >
                            <?php endif; ?>
                            <div class="text-muted small">
                                <div><strong>Data:</strong> <?= htmlspecialchars((string)$post["data"]) ?></div>
                                <div><strong>Ora:</strong> <?= htmlspecialchars((string)$post["ora"]) ?></div>
                            </div>
                        </div>

                        <form method="post" action="">
                            <div class="mb-3">
                                <label for="titolo" class="form-label fw-semibold">Titolo</label>
                                <input
                                    type="text"
                                    id="titolo"
                                    name="titolo"
                                    class="form-control"
                                    placeholder="Inserire il titolo..."
                                    value="<?= htmlspecialchars((string)$post["titolo"]) ?>"
                                >
                            </div>

                            <div class="mb-3">
                                <label for="descrizione" class="form-label fw-semibold">Descrizione</label>
                                <textarea
                                    id="descrizione"
                                    name="descrizione"
                                    class="form-control"
                                    rows="4"
                                    placeholder="Inserire una descrizione..."
                                ><?= htmlspecialchars((string)$post["descrizione"]) ?></textarea>
                            </div>

                            <div class="mb-3">
                                <label for="categoria" class="form-label fw-semibold">Categorie</label>
                                <select id="categoria" name="categoria" class="form-select">
                                    <?php foreach ($categorie as $categoria): ?>
                                        <option
                                            value="<?= htmlspecialchars((string)$categoria["idcat"]) ?>"
                                            <?= $categoria["idcat"] == $post["idcat"] ? "selected" : "" ?>
                                        >
                                            <?= htmlspecialchars((string)$categoria["nome"]) ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>

                            <div class="mb-4">
                                <label for="img" class="form-label fw-semibold">URL immagine</label>
                                <input
                                    type="text"
                                    id="img"
                                    name="img"
                                    class="form-control"
                                    placeholder="Inserire l'url dell'immagine..."
                                    value="<?= htmlspecialchars((string)$post["img"]) ?>"
                                >
                            </div>

                            <div class="d-flex justify-content-end gap-2">
                                <a href="index.php" class="btn btn-secondary">Annulla</a>
                                <button type="submit" class="btn btn-primary">Salva</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </main>

    <!-- Bootstrap 5.3.8 JS Bundle CDN -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>