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

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    try {
        if (Post::eliminaPerId($pdo, $idpost)) {
            header("Location: index.php");
            exit;
        } else {
            $errori[] = "Errore nella cancellazione. Riprova piu' tardi.";
        }
    } catch (PDOException $e) {
        $errori[] = "Errore del database durante la cancellazione. Riprova più tardi! " . $e->getMessage();
    }
}
?>

<!DOCTYPE html>
<html lang="it">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Elimina il tuo post</title>
    <!-- Bootstrap 5.3.8 CSS CDN -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    <?php require_once "menu.php"; ?>

    <main class="container py-4">
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h1 class="h2 mb-0">Elimina il tuo post</h1>
                    <a href="index.php" class="btn btn-outline-secondary btn-sm">&larr; Torna alla Home</a>
                </div>

                <div class="alert alert-warning" role="alert">
                    <strong>Attenzione:</strong> stai per eliminare definitivamente questo post. L'operazione non può essere annullata.
                </div>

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
                                    style="width: 180px; height: 120px; object-fit: cover;"
                                >
                            <?php endif; ?>
                            <div class="text-muted small">
                                <div><strong>Data:</strong> <?= htmlspecialchars((string)$post["data"]) ?></div>
                                <div><strong>Ora:</strong> <?= htmlspecialchars((string)$post["ora"]) ?></div>
                            </div>
                        </div>

                        <form method="post" action="">
                            <div class="mb-3">
                                <label class="form-label fw-semibold">Titolo</label>
                                <input
                                    type="text"
                                    name="titolo"
                                    class="form-control"
                                    placeholder="Inserire il titolo..."
                                    value="<?= htmlspecialchars((string)$post["titolo"]) ?>"
                                    disabled
                                >
                            </div>

                            <div class="mb-3">
                                <label class="form-label fw-semibold">Descrizione</label>
                                <textarea
                                    name="descrizione"
                                    class="form-control"
                                    rows="4"
                                    placeholder="Inserire una descrizione..."
                                    disabled
                                ><?= htmlspecialchars((string)$post["descrizione"]) ?></textarea>
                            </div>

                            <div class="mb-3">
                                <label class="form-label fw-semibold">Categorie</label>
                                <select name="categoria" class="form-select" disabled>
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
                                <label class="form-label fw-semibold">URL immagine</label>
                                <input
                                    type="text"
                                    name="img"
                                    class="form-control"
                                    placeholder="Inserire l'url dell'immagine..."
                                    value="<?= htmlspecialchars((string)$post["img"]) ?>"
                                    disabled
                                >
                            </div>

                            <div class="d-flex justify-content-end gap-2">
                                <a href="index.php" class="btn btn-secondary">Annulla</a>
                                <button type="submit" class="btn btn-danger">Conferma eliminazione</button>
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