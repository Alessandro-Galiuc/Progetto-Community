<?php

require_once "db.php";
require_once "Post.php";

?>

<!DOCTYPE html>
<html lang="it">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Progetto Community - Home</title>
    <!-- Bootstrap 5.3.8 CSS CDN -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

    <?php require_once "menu.php"; ?>

    <main class="container py-4">
        <div class="d-flex flex-wrap justify-content-between align-items-center mb-4">
            <div>
                <h1 class="h2 mb-1">Questa è la Home</h1>
                <p class="text-muted mb-0">Esplora gli ultimi post della community</p>
            </div>
            <a href="inserisci.php" class="btn btn-primary mt-2 mt-sm-0">+ Crea post</a>
        </div>

        <?php
            $posts = Post::prendiTutti($pdo);
            $totalePosts = count($posts);
        ?>

        <div class="card shadow-sm border-0">
            <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
                <h2 class="h5 mb-0">
                    Tutti i post <span class="badge text-bg-secondary ms-1"><?= $totalePosts ?></span>
                </h2>
            </div>

            <div class="card-body p-0">
                <?php if (!$totalePosts): ?>
                    <div class="text-center py-5">
                        <p class="text-muted mb-3">Nessun post disponibile al momento.</p>
                        <a href="inserisci.php" class="btn btn-outline-primary">Crea il primo post</a>
                    </div>
                <?php else: ?>
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th scope="col" class="ps-3">ID</th>
                                    <th scope="col">Titolo</th>
                                    <th scope="col">Immagine</th>
                                    <th scope="col">Descrizione</th>
                                    <th scope="col">Categoria</th>
                                    <th scope="col">Utente</th>
                                    <th scope="col">Data</th>
                                    <th scope="col">Ora</th>
                                    <th scope="col" class="text-end pe-3">Azioni</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($posts as $post): ?>
                                    <tr>
                                        <td class="ps-3 fw-semibold">#<?= htmlspecialchars((string)$post["idp"]) ?></td>
                                        <td class="fw-semibold"><?= htmlspecialchars((string)$post["titolo"]) ?></td>
                                        <td>
                                            <?php if (!empty($post["img"])): ?>
                                                <img
                                                    src="<?= htmlspecialchars((string)$post["img"]) ?>"
                                                    alt="<?= htmlspecialchars((string)$post["titolo"]) ?>"
                                                    class="img-thumbnail rounded"
                                                    style="width: 100px; height: 70px; object-fit: cover;"
                                                >
                                            <?php else: ?>
                                                <span class="text-muted small">Nessuna img</span>
                                            <?php endif; ?>
                                        </td>
                                        <td style="max-width: 280px;">
                                            <div class="text-truncate" title="<?= htmlspecialchars((string)$post["descrizione"]) ?>">
                                                <?= htmlspecialchars((string)$post["descrizione"]) ?>
                                            </div>
                                        </td>
                                        <td>
                                            <span class="badge rounded-pill text-bg-info text-dark">
                                                <?= htmlspecialchars((string)$post["categ"]) ?>
                                            </span>
                                        </td>
                                        <td>
                                            <?= htmlspecialchars((string)$post["nomeu"]) ?> <?= htmlspecialchars((string)$post["cognomeu"]) ?>
                                        </td>
                                        <td class="text-nowrap"><?= htmlspecialchars((string)$post["data"]) ?></td>
                                        <td class="text-nowrap"><?= htmlspecialchars((string)$post["ora"]) ?></td>
                                        <td class="text-end pe-3 text-nowrap">
                                            <?php if (isset($_SESSION["utente_id"]) && $post["idu"] == $_SESSION["utente_id"]): ?>
                                                <a href="modifica.php?idp=<?= urlencode((string)$post["idp"]) ?>" class="btn btn-sm btn-warning me-1">
                                                    Modifica
                                                </a>
                                                <a href="elimina.php?idp=<?= urlencode((string)$post["idp"]) ?>" class="btn btn-sm btn-danger" onclick="return confirm('Vuoi davvero eliminare questo post?');">
                                                    Elimina
                                                </a>
                                            <?php else: ?>
                                                <span class="text-muted">/</span>
                                            <?php endif; ?>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </main>

    <!-- Bootstrap 5.3.8 JS Bundle CDN -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>