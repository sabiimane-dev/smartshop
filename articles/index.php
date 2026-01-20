<?php
require_once("../a_config/database.php");
require_once("../a_config/auth.php");

$sql = "SELECT * FROM articles ORDER BY id_article DESC";
$stmt = $pdo->query($sql);
$articles = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<title>SmartShop - Articles</title>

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
    margin-right:15px;
    text-decoration:none;
}

.navbar-custom a:hover{
    text-shadow:0 0 5px white;
}

/* Title */
.app-title{
    font-size:2.5rem;
    font-weight:800;
    color:#4b2c5e;
    text-shadow:2px 2px 6px rgba(0,0,0,.3);
}

/* Card article */
.article-card{
    border-radius:25px;
    background:white;
    box-shadow:0 25px 50px rgba(0,0,0,.25);
    transition:.4s;
}

.article-card:hover{
    transform: translateY(-10px) scale(1.02);
}

/* Image centrée */
.article-card img{
    height:300px;
    object-fit:contain;
    display:block;
    margin:auto;
    padding:15px;
    border-radius:25px 25px 0 0;
}

/* Badge categorie violet */
.badge-cat{
    display:inline-block;

    color:black;
    padding:6px 12px;
    border-radius:12px;
    font-weight:700;
    margin-bottom:10px;
}

/* Edit button */
.btn-edit{
    background:#DAA520;
    border:none;
    color:white;
    font-weight:600;
}
.btn-edit:hover{
    background:#c59a1b;
}

/* Delete button */
.btn-delete{
    background:#800080;
    border:none;
    color:white;
    font-weight:600;
}
.btn-delete:hover{
    background:#660066;
}

.navbar-custom .logout{
    background:#800080;
    color:white;
    padding:6px 14px;
    border-radius:8px;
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
<div class="container my-5">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="app-title">Articles</h1>
        <a href="add.php" class="btn btn-main btn-lg shadow">➕ Ajouter</a>
    </div>

    <div class="row g-4">

    <?php if(count($articles) > 0): ?>
        <?php foreach($articles as $a): ?>
        <div class="col-lg-4 col-md-6">
      
            <div class="article-card h-100">
       <span class="badge-cat"><?= $a['categorie'] ?></span>
                <?php if(!empty($a['image'])): ?>
                    <img src="../uploads/articles/<?= $a['image'] ?>" class="w-100">
                <?php else: ?>
                    <img src="https://via.placeholder.com/400x200?text=SmartShop" class="w-100">
                <?php endif; ?>

                <div class="p-4">
               
                  

                    <h4 class="fw-bold mt-2"><?= $a['nom'] ?></h4>
                    <p class="mb-1"> <strong><?= $a['prix'] ?> DH</strong></p>
                    <p class="mb-3"> Stock : <?= $a['stock'] ?></p>
                     

                    <div class="d-flex justify-content-between">
                        <a href="edit.php?id=<?= $a['id_article'] ?>" class="btn btn-edit btn-sm">Modifier</a>
                        <a href="delete.php?id=<?= $a['id_article'] ?>" class="btn btn-delete btn-sm">supprimer</a>
                    </div>
                </div>

            </div>
        </div>
        <?php endforeach; ?>
    <?php else: ?>
        <p class="text-center">Aucun article trouvé</p>
    <?php endif; ?>

    </div>
</div>

</body>
</html>
