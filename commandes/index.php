<?php
require_once("../a_config/database.php");
require_once("../a_config/auth.php");

/* supprimer commande */
if(isset($_GET['delete'])){
    $pdo->prepare("DELETE FROM commandes WHERE id_commande=?")
        ->execute([$_GET['delete']]);
    header("Location: index.php");
    exit;
}

/* récupérer toutes les commandes avec les articles concaténés */
$sql = "
SELECT 
    c.id_commande, 
    c.date_commande, 
    c.statut, 
    c.total, 
    cl.nom AS client,
    GROUP_CONCAT(a.nom SEPARATOR ', ') AS articles,
    IFNULL(SUM(d.quantite),0) AS quantite_totale
FROM commandes c
JOIN clients cl ON cl.id_client = c.id_client
LEFT JOIN commande_details d ON d.id_commande = c.id_commande
LEFT JOIN articles a ON a.id_article = d.id_article
GROUP BY c.id_commande
ORDER BY c.id_commande DESC
";

$commandes = $pdo->query($sql)->fetchAll();
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>SmartShop - Commandes</title>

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

    /* Card table */
    .table-card{
        border-radius:25px;
        background:white;
        box-shadow:0 25px 50px rgba(0,0,0,.25);
        padding:25px;
        margin-top:30px;
    }

    .table-title{
        color:#4b2c5e;
        font-weight:800;
        text-shadow:2px 2px 6px rgba(0,0,0,.2);
    }

    .btn-add{
        background:#D8BFD8;
        border:none;
        color:#3b2f4a;
        font-weight:600;
    }
    .btn-add:hover{
        background:#c7a6d1;
    }

    .btn-edit{
        color:#3b2f4a;
        font-weight:700;
        text-decoration:none;
    }

    .btn-delete{
        color:#800080;
        font-weight:700;
        text-decoration:none;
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
    <div class="table-card">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h2 class="table-title">Liste des commandes</h2>
            <a href="add.php" class="btn btn-add">➕ Nouvelle commande</a>
        </div>

        <div class="table-responsive">
            <table class="table table-bordered table-hover">
                <thead>
                    <tr>
                        <th>N° Commande</th>
                        <th>Client</th>
                        <th>Date</th>
                        <th>Articles</th>
                        <th>Quantité</th>
                        <th>Statut</th>
                        <th>Total</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach($commandes as $c): ?>
                    <tr>
                        <td><?= $c['id_commande'] ?></td>
                        <td><?= $c['client'] ?></td>
                        <td><?= $c['date_commande'] ?></td>
                        <td><?= $c['articles'] ?: '-' ?></td>
                        <td><?= $c['quantite_totale'] ?></td>
                        <td><?= $c['statut'] ?></td>
                        <td><?= $c['total'] ?> DH</td>
                        <td>
                                <a class="btn-edit" href="edit.php?id=<?= $c['id_commande'] ?>">✏️ Edit</a> |
                                <a class="btn-edit" href="detail.php?id=<?= $c['id_commande'] ?>">🔍 Détails</a> |
                                <a class="btn-delete" href="?delete=<?= $c['id_commande'] ?>"
                                onclick="return confirm('Supprimer la commande ?')">❌</a>
                        </td>

                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

</body>
</html>
