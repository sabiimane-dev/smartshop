<?php
require_once("../a_config/database.php");
require_once("../a_config/auth.php");

$error = "";

if (!isset($_GET['id'])) {
    die("ID manquant");
}

$id = $_GET['id'];

// Récupérer article
$sql = "SELECT * FROM articles WHERE id_article = ?";
$stmt = $pdo->prepare($sql);
$stmt->execute([$id]);
$article = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$article) {
    die("Article introuvable");
}

if (isset($_POST['update'])) {

    $nom       = $_POST['nom'];
    $categorie = $_POST['categorie'];
    $prix      = $_POST['prix'];
    $stock     = $_POST['stock'];

    $image = $article['image'];
    if (!empty($_FILES['image']['name'])) {
        $image = $_FILES['image']['name'];
        move_uploaded_file($_FILES['image']['tmp_name'], "../uploads/articles/".$image);
    }

    // modifier via procedure (exceptions)
    try {
        $stmt = $pdo->prepare("CALL modifier_article(?, ?, ?, ?, ?, ?)");
        $stmt->execute([$id, $nom, $categorie, $prix, $stock, $image]);
        header("Location: index.php");
        exit;
    } catch (PDOException $e) {
        $error = $e->getMessage();
    }
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>SmartShop - Modifier article</title>

    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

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

    .navbar-custom .container-fluid{
        display:flex;
        align-items:center;
    }

    .navbar-custom .navbar-brand{
        color:#3b2f4a;
        font-weight:800;
    }

    .navbar-custom .mx-auto{
        display:flex;
        gap:18px;
        justify-content:center;
        flex:1;
    }

    .navbar-custom a{
        color:#3b2f4a;
        font-weight:600;
        text-decoration:none;
    }

    .navbar-custom a:hover{
        text-shadow:0 0 5px white;
    }

    .navbar-custom .logout{
        background:#800080;
        color:white;
        padding:6px 14px;
        border-radius:8px;
    }

    /* Card form */
    .form-card{
        border-radius:25px;
        background:white;
        box-shadow:0 25px 50px rgba(0,0,0,.25);
        padding:30px;
        margin-top:30px;
    }

    .form-card:hover{
        transform: translateY(-5px);
    }

    .form-title{
        color:#4b2c5e;
        font-weight:800;
        text-shadow:2px 2px 6px rgba(0,0,0,.2);
    }

    .btn-update{
        background:#D8BFD8;
        border:none;
        color:#3b2f4a;
        font-weight:600;
    }
    .btn-update:hover{
        background:#c7a6d1;
    }

    .img-current{
        display:block;
        margin:10px auto;
        border-radius:10px;
        box-shadow:0 10px 25px rgba(0,0,0,.15);
    }
    </style>
</head>
<body>

<!-- NAVBAR -->
<nav class="navbar navbar-expand-lg navbar-custom px-4 py-3">
    <div class="container-fluid">
        <span class="navbar-brand fw-bold fs-4">🛒 SmartShop</span>

        <!-- Center links -->
        <div class="mx-auto">
            <a href="../admin/dashboard.php">Dashboard</a>
            <a href="../clients/index.php">Clients</a>
            <a href="../articles/index.php">Articles</a>
            <a href="../commandes/index.php">Commandes</a>
            <a href="../factures/index.php">Factures</a>
            <a href="../historique/index.php">Historique</a>
        </div>

        <a href="../admin/logout.php" class="logout ms-auto">Déconnexion</a>
    </div>
</nav>

<!-- CONTENT -->
<div class="container">
    <div class="form-card mx-auto" style="max-width: 700px;">
        <h2 class="form-title mb-4">Modifier article</h2>

        <?php if ($error): ?>
            <div class="alert alert-danger"><?= $error ?></div>
        <?php endif; ?>

        <form method="post" enctype="multipart/form-data">
            <div class="mb-3">
                <label class="form-label">Nom</label>
                <input type="text" name="nom" class="form-control" value="<?= $article['nom'] ?>" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Catégorie</label>
                <select name="categorie" class="form-select" required>
                    <option value="PC" <?= $article['categorie']=="PC"?"selected":"" ?>>PC</option>
                    <option value="Accessoires" <?= $article['categorie']=="Accessoires"?"selected":"" ?>>Accessoires</option>
                    <option value="Stockage" <?= $article['categorie']=="Stockage"?"selected":"" ?>>Stockage</option>
                    <option value="Réseau" <?= $article['categorie']=="Réseau"?"selected":"" ?>>Réseau</option>
                </select>
            </div>

            <div class="mb-3">
                <label class="form-label">Prix</label>
                <input type="number" step="0.01" name="prix" class="form-control" value="<?= $article['prix'] ?>" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Stock</label>
                <input type="number" name="stock" class="form-control" value="<?= $article['stock'] ?>" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Image actuelle</label><br>
                <?php if($article['image']): ?>
                    <img src="../uploads/articles/<?= $article['image'] ?>" width="120" class="img-current">
                <?php else: ?>
                    <p>Aucune image</p>
                <?php endif; ?>
            </div>

            <div class="mb-3">
                <label class="form-label">Changer image</label>
                <input type="file" name="image" class="form-control">
            </div>

            <button type="submit" name="update" class="btn btn-update">Modifier</button>
            <a href="index.php" class="btn btn-secondary ms-2">⬅ Retour</a>
        </form>
    </div>
</div>

</body>
</html>
