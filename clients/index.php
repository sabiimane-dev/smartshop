<?php
require_once("../a_config/database.php");
require_once("../a_config/auth.php");

// READ avec ORDER BY
$sql = "SELECT * FROM clients ORDER BY id_client DESC";
$stmt = $pdo->query($sql);
$clients = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>SmartShop - Clients</title>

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

    /* Logout button */
    .navbar-custom .logout{
        background:#800080;
        color:white;
        padding:6px 14px;
        border-radius:8px;
    }

    /* Title */
    .app-title{
        font-size:2.5rem;
        font-weight:800;
        color:#4b2c5e;
        text-shadow:2px 2px 6px rgba(0,0,0,.3);
        margin-top:20px;
    }

    /* Cards */
    .client-card{
        border-radius:25px;
        background:white;
        box-shadow:0 25px 50px rgba(0,0,0,.25);
        transition:.4s;
        padding:25px;
        height:100%;
    }

    .client-card:hover{
        transform: translateY(-10px) scale(1.02);
    }

    .client-card h4{
        color:#4b2c5e;
        font-weight:800;
    }

    .client-card p{
        font-size:1rem;
        color:#6b4a7a;
        margin:5px 0;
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
        background:#DAA520;
        border:none;
        color:white;
        font-weight:600;
    }
    .btn-edit:hover{
        background:#c59a1b;
    }

    .btn-delete{
        background:#800080;
        border:none;
        color:white;
        font-weight:600;
    }
    .btn-delete:hover{
        background:#660066;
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
        <h1 class="app-title">Clients</h1>
        <a href="add.php" class="btn btn-add btn-lg shadow">➕ Nouveau client</a>
    </div>

    <div class="row g-4">
        <?php foreach ($clients as $client): ?>
        <div class="col-lg-4 col-md-6">
            <div class="client-card">
                <p><strong>ID:</strong> <?= $client['id_client'] ?></p>
                <h4><?= $client['nom'] ?> <?= $client['prenom'] ?></h4>
                <p><strong>Email:</strong> <?= $client['email'] ?></p>
                <p><strong>Ville:</strong> <?= $client['ville'] ?></p>
                <p><strong>Télephone:</strong> <?= $client['telephone'] ?></p>

                <div class="d-flex justify-content-between mt-3">
                    <a href="edit.php?id=<?= $client['id_client'] ?>" class="btn btn-edit btn-sm">Modifier</a>
                    <a href="delete.php?id=<?= $client['id_client'] ?>"
                       onclick="return confirm('Supprimer ce client ?')"
                       class="btn btn-delete btn-sm">Supprimer</a>
                </div>
            </div>
        </div>
        <?php endforeach; ?>
    </div>
</div>

</body>
</html>
