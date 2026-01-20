<?php
require_once("../a_config/database.php");
require_once("../a_config/auth.php");

/* ======================
   1. id commande
====================== */
if(!isset($_GET['id'])){
    die("Commande introuvable");
}
$id = (int)$_GET['id'];

/* ======================
   2. infos commande
====================== */
$cmd = $pdo->prepare("
    SELECT c.*, cl.nom, cl.prenom
    FROM commandes c
    JOIN clients cl ON cl.id_client = c.id_client
    WHERE c.id_commande = ?
");
$cmd->execute([$id]);
$commande = $cmd->fetch();

if(!$commande){
    die("Commande inexistante");
}

/* ======================
   3. tous les articles
====================== */
$articles = $pdo->query("SELECT * FROM articles ORDER BY nom")->fetchAll();

/* ======================
   4. changer statut
====================== */
if(isset($_POST['change_statut'])){
    $pdo->prepare("UPDATE commandes SET statut=? WHERE id_commande=?")
        ->execute([$_POST['statut'], $id]);

    header("Location: index.php?id=".$id);
    exit;
}

/* ======================
   5. ajouter article
   (CALL PROCEDURE)
====================== */
if(isset($_POST['add_article'])){
    $stmt = $pdo->prepare("CALL sp_add_commande_detail(?,?,?)");
    $stmt->execute([
        $id,
        $_POST['article_id'],
        $_POST['quantite']
    ]);
    $stmt->closeCursor();

    header("Location: index.php?id=".$id);
    exit;
}

/* ======================
   6. modifier article
   (CALL PROCEDURE)
====================== */
if(isset($_POST['update_detail'])){
    $stmt = $pdo->prepare("CALL sp_commande_update_detail(?,?)");
    $stmt->execute([
        $_POST['id_detail'],
        $_POST['quantite']
    ]);
    $stmt->closeCursor();

    header("Location: index.php?id=".$id);
    exit;
}

/* ======================
   7. supprimer article
   (CALL PROCEDURE)
====================== */
if(isset($_GET['delete'])){
    $stmt = $pdo->prepare("CALL sp_commande_delete_detail(?)");
    $stmt->execute([$_GET['delete']]);
    $stmt->closeCursor();

    header("Location: index.php?id=".$id);
    exit;
}

/* ======================
   8. total (بقا في DB)
====================== */
$total = $commande['total'];

/* ======================
   9. détails commande
====================== */
$details = $pdo->prepare("
    SELECT d.*, a.nom
    FROM commande_details d
    JOIN articles a ON a.id_article = d.id_article
    WHERE d.id_commande=?
");
$details->execute([$id]);
$rows = $details->fetchAll();
?>

<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<title>SmartShop - Détails commande</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<style>
body{
    background: linear-gradient(135deg, #f6effa, #e8d8f0);
    font-family: 'Segoe UI', sans-serif;
}

/* Navbar */
.navbar-custom{
    background:#D8BFD8;
    box-shadow:0 10px 30px rgba(0,0,0,.25);
}
.navbar-custom a{
    color:#3b2f4a;
    font-weight:600;
    text-decoration:none;
    margin-right:15px;
}
.navbar-custom .logout{
    background:#800080;
    color:white;
    padding:6px 14px;
    border-radius:8px;
}

/* Card */
.card-custom{
    background:white;
    border-radius:25px;
    box-shadow:0 25px 50px rgba(0,0,0,.25);
    padding:30px;
}

/* Titles */
.page-title{
    color:#4b2c5e;
    font-weight:800;
    text-shadow:2px 2px 6px rgba(0,0,0,.2);
}

/* Buttons */
.btn-main{
    background:#800080;
    color:white;
    border:none;
    font-weight:600;
}
.btn-main:hover{
    background:#660066;
}
.btn-secondary{
    background:#D8BFD8;
    color:#3b2f4a;
    border:none;
    font-weight:600;
}
.btn-secondary:hover{
    background:#c7a6d1;
}
</style>
</head>

<body>

<!-- NAVBAR -->
<nav class="navbar navbar-expand-lg navbar-custom px-4 py-3">
    <div class="container-fluid">
        <span class="navbar-brand fw-bold fs-4">🛒 SmartShop</span>
        <div class="mx-auto">
            <a href="../admin/dashboard.php">Dashboard</a>
            <a href="../clients/index.php">Clients</a>
            <a href="../articles/index.php">Articles</a>
            <a href="../commandes/index.php">Commandes</a>
            <a href="../factures/index.php">Factures</a>
            <a href="../historique/index.php">Historique</a>
        </div>
        <a href="../admin/logout.php" class="logout">Déconnexion</a>
    </div>
</nav>

<!-- CONTENT -->
<div class="container my-5">
    <div class="card-custom">

        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2 class="page-title">Commande #<?= $id ?></h2>
            <a href="index.php" class="btn btn-secondary">← Retour</a>
        </div>

        <div class="row mb-4">
            <div class="col-md-6">
                <p><b>Client :</b> <?= $commande['nom']." ".$commande['prenom'] ?></p>
                <p><b>Date :</b> <?= $commande['date_commande'] ?></p>
            </div>
            <div class="col-md-6">
                <p><b>Total :</b> <?= $total ?> DH</p>
                <p><b>Statut :</b> <span class="badge bg-secondary"><?= $commande['statut'] ?></span></p>
            </div>
        </div>

        <hr>

        <!-- Statut -->
        <form method="post" class="d-flex gap-2 align-items-center mb-4">
            <select name="statut" class="form-select w-auto">
                <option <?= $commande['statut']=="en attente"?"selected":"" ?>>en attente</option>
                <option <?= $commande['statut']=="en cours"?"selected":"" ?>>en cours</option>
                <option <?= $commande['statut']=="livrée"?"selected":"" ?>>livrée</option>
            </select>
            <button name="change_statut" class="btn btn-main">Changer statut</button>
        </form>

        <hr>

        <!-- Ajouter article -->
        <h4 class="mb-3">➕ Ajouter article</h4>
        <form method="post" class="row g-2 align-items-center mb-4">
            <div class="col-md-6">
                <select name="article_id" class="form-select">
                    <option value="">-- choisir --</option>
                    <?php foreach($articles as $a): ?>
                        <option value="<?= $a['id_article'] ?>">
                            <?= $a['nom'] ?> (<?= $a['prix'] ?> DH)
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-md-3">
                <input type="number" name="quantite" value="1" min="1" class="form-control">
            </div>
            <div class="col-md-3">
                <button name="add_article" class="btn btn-main w-100">Ajouter</button>
            </div>
        </form>

        <hr>

        <!-- Détails -->
        <h4 class="mb-3">📦 Détails</h4>
        <div class="table-responsive">
            <table class="table table-bordered align-middle">
                <thead class="table-light">
                    <tr>
                        <th>Article</th>
                        <th>Quantité</th>
                        <th>Prix</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach($rows as $r): ?>
                    <tr>
                        <form method="post">
                            <td><?= $r['nom'] ?></td>
                            <td>
                                <input type="number" name="quantite" value="<?= $r['quantite'] ?>" min="1" class="form-control w-auto">
                            </td>
                            <td><?= $r['prix'] ?> DH</td>
                            <td>
                                <input type="hidden" name="id_detail" value="<?= $r['id_detail'] ?>">
                                <button name="update_detail" class="btn btn-secondary btn-sm">Modifier</button>
                                <a href="?id=<?= $id ?>&delete=<?= $r['id_detail'] ?>"
                                   onclick="return confirm('Supprimer ?')" class="btn btn-danger btn-sm ms-2">Supprimer</a>
                            </td>
                        </form>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>

    </div>
</div>

</body>
</html>
