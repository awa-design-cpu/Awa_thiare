<?php
session_start();
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tableau de bord Standard</title>

    <style>
        body {
            margin: 0;
            font-family: "Poppins", "Segoe UI", sans-serif;
            background: linear-gradient(135deg, #667eea, #764ba2);
            min-height: 100vh;
            color: #fff;
        }

        .container {
            max-width: 1200px;
            margin: auto;
            padding: 40px 20px;
        }

        h1 {
            text-align: center;
            font-size: 32px;
            margin-bottom: 40px;
            color: #f09819;
        }

        .card {
            background: rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(12px);
            border-radius: 18px;
            padding: 25px;
            margin-bottom: 35px;
            box-shadow: 0 15px 40px rgba(0,0,0,0.3);
        }

        .card h2 {
            margin-top: 0;
            margin-bottom: 20px;
            font-size: 22px;
            border-bottom: 2px solid rgba(255,255,255,0.3);
            padding-bottom: 10px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 15px;
        }

        th, td {
            padding: 12px 15px;
            text-align: left;
        }

        th {
            background: rgba(255,255,255,0.2);
        }

        tr:nth-child(even) {
            background: rgba(255,255,255,0.05);
        }

        .actions {
            margin-top: 15px;
        }

        .actions a {
            display: inline-block;
            padding: 10px 18px;
            margin-right: 10px;
            border-radius: 10px;
            text-decoration: none;
            color: #fff;
            font-weight: 600;
            transition: all 0.3s ease;
        }

        .btn-produit {
            background: linear-gradient(135deg, #ff7a18, #ffb347);
        }

        .btn-categorie {
            background: linear-gradient(135deg, #ff7a18, #ffb347);
        }

        .actions a:hover {
            transform: translateY(-3px);
            box-shadow: 0 12px 25px rgba(0,0,0,0.4);
        }

        @media(max-width: 768px) {
            .container {
                padding: 20px 10px;
            }

            table, th, td {
                font-size: 14px;
            }

            .actions a {
                margin-bottom: 8px;
            }
        }
    </style>
</head>
<body>

<div class="container">
    <h1>Tableau de bord Standard</h1>
    <div class="card">
        <?php include "liste_produit.php"; ?>

        <div class="actions">
            <a href="ajout_produit.php" class="btn-produit">Ajouter un produit</a>
        </div>
    </div>
    <div class="card">
        <?php include "liste_categorie.php"; ?>

        <div class="actions">
            <a href="ajout_categorie.php" class="btn-categorie">Ajouter une catégorie</a>
        </div>
    </div>
</div>

</body>
</html>