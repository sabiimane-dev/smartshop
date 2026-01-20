<?php
require_once("../a_config/database.php");
require_once("../a_config/auth.php");

$error = "";

// 1️⃣ جلب ID
if (!isset($_GET['id'])) {
    die("ID manquant");
}

$id = $_GET['id'];

// 2️⃣ SELECT client
$sql = "SELECT * FROM clients WHERE id_client = ?";
$stmt = $pdo->prepare($sql);
$stmt->execute([$id]);
$client = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$client) {
    die("Client introuvable");
}

// 3️⃣ UPDATE
if (isset($_POST['update'])) {
    $nom = $_POST['nom'];
    $prenom = $_POST['prenom'];
    $email = $_POST['email'];
    $telephone = $_POST['telephone'];
    $ville = $_POST['ville'];

    try {
        $sql = "CALL ps_update_client(?, ?, ?, ?, ? ,?)";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([$id, $nom, $prenom, $email, $telephone, $ville]);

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
    <title>SmartShop - Modifier client</title>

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
        <h2 class="form-title mb-4">Modifier client</h2>

        <?php if ($error): ?>
            <div class="alert alert-danger"><?= $error ?></div>
        <?php endif; ?>

        <form method="post">
            <div class="mb-3">
                <label class="form-label">Nom</label>
                <input type="text" name="nom" class="form-control" value="<?= $client['nom'] ?>" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Prénom</label>
                <input type="text" name="prenom" class="form-control" value="<?= $client['prenom'] ?>" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Email</label>
                <input type="email" name="email" class="form-control" value="<?= $client['email'] ?>" required>
            </div>


            <div class="mb-3">
                <label class="form-label">telephone</label>
                <input type="tel" name="telephone" class="form-control" value="<?= $client['telephone'] ?>" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Ville</label>
                <input type="text" name="ville" class="form-control" value="<?= $client['ville'] ?>" required>
            </div>

            <button type="submit" name="update" class="btn btn-update">Modifier</button>
            <a href="index.php" class="btn btn-secondary ms-2">⬅ Retour</a>
        </form>
    </div>
</div>

</body>
</html>
