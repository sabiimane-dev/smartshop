<?php
session_start();
require_once("../a_config/database.php");

if(isset($_POST['login'])){
    $email = $_POST['email'];
    $password = $_POST['password'];

    $stmt = $pdo->prepare("SELECT * FROM admins WHERE email=?");
    $stmt->execute([$email]);
    $admin = $stmt->fetch();

    if($admin && password_verify($password, $admin['password'])){
        $_SESSION['admin_id'] = $admin['id_admin'];
        $_SESSION['admin_email'] = $admin['email'];
        header("Location: dashboard.php");
        exit;
    } else {
        $error = "Email ou mot de passe incorrect.";
    }
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<title>Connexion Admin</title>

<style>
*{
    margin:0;
    padding:0;
    box-sizing:border-box;
    font-family: Arial, Helvetica, sans-serif;
}

body{
    min-height:100vh;
    background:#f4f0f8;
    display:flex;
    justify-content:center;
    align-items:center;
}

/* Card */
.login-card{
    width:380px;
    background:#fff;
    padding:25px;
    border-radius:14px;
    box-shadow:0 15px 35px rgba(0,0,0,0.15);
}

/* Title */
.login-card h3{
    text-align:center;
    margin-bottom:20px;
    color:#800080; /* نفس اللون */
}

/* Alert */
.alert{
    background:#f8d7da;
    color:#842029;
    padding:10px;
    border-radius:8px;
    margin-bottom:15px;
    text-align:center;
    font-size:14px;
}

/* Form */
.form-group{
    margin-bottom:15px;
}

.form-group label{
    display:block;
    margin-bottom:6px;
    font-weight:bold;
    color:#444;
}

.form-group input{
    width:100%;
    padding:10px;
    border-radius:8px;
    border:1px solid #ccc;
    outline:none;
}

.form-group input:focus{
    border-color:#800080;
}

/* Button */
.btn-violet{
    width:100%;
    padding:10px;
    background:#800080;
    color:white;
    border:none;
    border-radius:10px;
    font-weight:bold;
    cursor:pointer;
}

.btn-violet:hover{
    background:#5e005e;
}

/* Footer */
.footer{
    margin-top:15px;
    text-align:center;
    font-size:13px;
    color:#777;
}
</style>
</head>

<body>

<div class="login-card">
    <h3>🔐 Connexion Admin</h3>

    <?php if(isset($error)): ?>
        <div class="alert">
            <?= $error ?>
        </div>
    <?php endif; ?>

    <form method="post">
        <div class="form-group">
            <label>Email</label>
            <input type="email" name="email" placeholder="admin@email.com" required>
        </div>

        <div class="form-group">
            <label>Mot de passe</label>
            <input type="password" name="password" placeholder="••••••••" required>
        </div>

        <button type="submit" name="login" class="btn-violet">
            Se connecter
        </button>
    </form>

    <div class="footer">
        © <?= date('Y') ?> Admin Panel
    </div>
</div>

</body>
</html>
