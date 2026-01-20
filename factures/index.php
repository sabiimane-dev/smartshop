<?php
require_once("../a_config/database.php");
require_once("../a_config/auth.php");

/* Récupérer toutes les commandes + factures si elles existent */
$sql = "
SELECT c.id_commande, cl.nom AS client, c.date_commande, c.total,
       f.id_facture, f.date_facture
FROM commandes c
JOIN clients cl ON cl.id_client = c.id_client
LEFT JOIN factures f ON f.id_commande = c.id_commande
ORDER BY c.id_commande DESC
";
$commandes = $pdo->query($sql)->fetchAll();

/* une fonction SQL pour calculer le total,une procédure stockée pour générer la facture
 avec gestion des exceptions et transaction,et PHP appelle uniquement la procédure*/

if (isset($_GET['gen'])) {
    $id_commande = (int)$_GET['gen'];

    try {
        $stmt = $pdo->prepare("CALL sp_generate_facture(?)");
        $stmt->execute([$id_commande]);
    } catch (PDOException $e) {
        echo "<p style='color:red'>" . $e->getMessage() . "</p>";
    }

    header("Location: index.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<title>SmartShop - Factures</title>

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

/* Main card */
.main-card{
    background:white;
    border-radius:25px;
    padding:25px;
    box-shadow:0 25px 50px rgba(0,0,0,.25);
    margin-top:25px;
}

.table-title{
    color:#4b2c5e;
    font-weight:800;
    text-shadow:2px 2px 6px rgba(0,0,0,.2);
}

/* Table */
.table-custom th{
    background:#D8BFD8;
    color:#3b2f4a;
    font-weight:700;
}

.table-custom td{
    color:#3b2f4a;
}

.btn-gen{
    background:#D8BFD8;
    border:none;
    color:#3b2f4a;
    font-weight:700;
    padding:4px 10px;
    border-radius:6px;
}

.btn-gen:hover{
    background:#c7a6d1;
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
    <div class="main-card">
        <h2 class="table-title mb-4">Liste des factures</h2>

        <div class="table-responsive">
            <table class="table table-bordered table-hover table-custom">
                <thead>
                    <tr>
                        <th>N° Commande</th>
                        <th>Client</th>
                        <th>Date</th>
                        <th>Montant</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach($commandes as $c): ?>
                    <tr>
                        <td><?= $c['id_commande'] ?></td>
                        <td><?= $c['client'] ?></td>
                        <td><?= $c['date_commande'] ?></td>
                        <td><?= $c['total'] ?> DH</td>
                        <td>
                            <?php if(!$c['id_facture']): ?>
                                <a class="btn-gen" href="?gen=<?= $c['id_commande'] ?>"
                                >
                                   Générer Facture
                                </a>
                            <?php else: ?>
                                 <a class="btn-gen" style='color:black' href="voir_facture.php?id=<?= $c['id_facture'] ?>" >
                            👁️ Facture générée  
                            </a>
                            <?php endif; ?>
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
