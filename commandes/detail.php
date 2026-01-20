<?php
require_once("../a_config/database.php");
require_once("../a_config/auth.php");

if(!isset($_GET['id'])){
    die("ID manquant");
}

$id = $_GET['id'];

/* 1) infos de la commande */
$sql = "
SELECT 
    c.id_commande,
    c.date_commande,
    c.statut,
    c.total,
    cl.nom AS client,
    cl.email AS email,
    cl.telephone AS telephone
FROM commandes c
JOIN clients cl ON cl.id_client = c.id_client
WHERE c.id_commande = ?
";
$stmt = $pdo->prepare($sql);
$stmt->execute([$id]);
$commande = $stmt->fetch(PDO::FETCH_ASSOC);

/* 2) articles de la commande (un par ligne) */
$sql2 = "
SELECT 
    a.nom,
    a.prix,
    d.quantite,
    (a.prix * d.quantite) AS sous_total
FROM commande_details d
JOIN articles a ON a.id_article = d.id_article
WHERE d.id_commande = ?
";
$stmt2 = $pdo->prepare($sql2);
$stmt2->execute([$id]);
$articles = $stmt2->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>SmartShop - Détails commande</title>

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

    /* Card details */
    .detail-card{
        border-radius:25px;
        background:white;
        box-shadow:0 25px 50px rgba(0,0,0,.25);
        padding:25px;
        margin-top:30px;
    }

    .detail-title{
        color:#4b2c5e;
        font-weight:800;
        text-shadow:2px 2px 6px rgba(0,0,0,.2);
    }

    .info-box{
        background:#f8f1fb;
        padding:18px;
        border-radius:18px;
        margin-top:15px;
    }

    .info-box h5{
        color:#3b2f4a;
        font-weight:800;
    }

    .info-box p{
        margin:0;
        color:#4b2c5e;
    }

    .btn-back{
        background:#D8BFD8;
        border:none;
        color:#3b2f4a;
        font-weight:600;
    }
    .btn-back:hover{
        background:#c7a6d1;
    }

    .table-title{
        margin-top:25px;
        color:#4b2c5e;
        font-weight:800;
        text-shadow:2px 2px 6px rgba(0,0,0,.2);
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
    <div class="detail-card">

        <h2 class="detail-title">Détails de la commande #<?= $commande['id_commande'] ?></h2>

        <div class="row">
            <div class="col-md-6">
                <div class="info-box">
                    <h5>Client :</h5>
                    <p><?= $commande['client'] ?></p>
                    <p><?= $commande['email'] ?></p>
                    <p><?= $commande['telephone'] ?></p>
                </div>
            </div>

            <div class="col-md-6">
                <div class="info-box">
                    <h5>Infos commande :</h5>
                    <p>Date : <?= $commande['date_commande'] ?></p>
                    <p>Statut : <?= $commande['statut'] ?></p>
                    <p>Total : <?= $commande['total'] ?> DH</p>
                </div>
            </div>
        </div>

        <h4 class="table-title">Articles</h4>

        <div class="table-responsive">
            <table class="table table-bordered table-hover">
                <thead>
                    <tr>
                        <th>Article</th>
                        <th>Prix</th>
                        <th>Quantité</th>
                        <th>Sous-total</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach($articles as $a): ?>
                    <tr>
                        <td><?= $a['nom'] ?></td>
                        <td><?= $a['prix'] ?> DH</td>
                        <td><?= $a['quantite'] ?></td>
                        <td><?= $a['sous_total'] ?> DH</td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>

        <a href="index.php" class="btn btn-back">⬅ Retour</a>
    </div>
</div>

</body>
</html>
