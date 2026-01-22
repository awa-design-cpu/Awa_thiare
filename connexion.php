<?php
session_start();
if (isset($_POST['ajouter'])) {

    $username = $_POST['username'];
    $email = $_POST['email'];
    $password = $_POST['password'];
    $role = $_POST['role'];
    $_SESSION['role'] = $role;
    if ($role === 'admin') {
        header("Location: tabbord_admin.php");
        exit;
    } elseif ($role === 'standard') {
        header("Location: tabbord_standard.php");
        exit;
    }
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Connexion</title>

    <style>
        body {
            margin: 0;
            font-family: "Poppins", "Segoe UI", sans-serif;
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
           background: linear-gradient(135deg, #1e1f26, #23252e);
            color: #fff;
        }

        .container {
            background: rgba(255,255,255,0.08);
            backdrop-filter: blur(14px);
            padding: 50px 60px;
            border-radius: 20px;
            box-shadow: 0 25px 60px rgba(0,0,0,0.5);
            width: 360px;
            animation: fadeIn 1s ease;
        }

        h2 {
            text-align: center;
            margin-bottom: 30px;
            font-size: 28px;
            font-weight: 600;
            letter-spacing: 1px;
        }

        label {
            display: block;
            margin-bottom: 8px;
            font-weight: 500;
        }

        input, select {
            width: 100%;
            padding: 12px 15px;
            margin-bottom: 20px;
            border-radius: 10px;
            border: none;
            outline: none;
            font-size: 14px;
        }

        button {
            width: 100%;
            padding: 14px;
            border: none;
            border-radius: 12px;
            background: linear-gradient(135deg, #ff512f, #f09819);
            color: #fff;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
        }

        button:hover {
            transform: translateY(-4px) scale(1.03);
            box-shadow: 0 15px 35px rgba(0,0,0,0.4);
        }

        @keyframes fadeIn {
            from {opacity: 0; transform: translateY(20px);}
            to {opacity: 1; transform: translateY(0);}
        }
    </style>
</head>
<body>

<div class="container">
    <h2>Veuillez vous connecter</h2>

    <form method="post">
        <label>NOM</label>
        <input type="text" name="username" required>

        <label>EMAIL</label>
        <input type="email" name="email" required>

        <label>MOT DE PASSE</label>
        <input type="password" name="password" required> 

        <label>RÔLE</label>
        <select name="role" required>
            <option value="admin">Admin</option>
            <option value="standard">Standard</option>
        </select>

        <button type="submit" name="ajouter">Connexion</button>
    </form>
</div>

</body>
</html>