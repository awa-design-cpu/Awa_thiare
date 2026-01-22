<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestion Produits</title>

    <style>
        body {
            margin: 0;
            font-family: "Poppins", "Segoe UI", sans-serif;
            background: radial-gradient(circle at top, #1e1e2f, #0f0f1a);
            min-height: 100vh;
            padding: 50px;
            color: #fff;
        }

        .container {
            max-width: 1200px;
            margin: auto;
        }

        .card {
            background: rgba(255, 255, 255, 0.06);
            backdrop-filter: blur(12px);
            border-radius: 20px;
            padding: 30px;
            margin-bottom: 35px;
            box-shadow: 0 20px 50px rgba(0, 0, 0, 0.45);
        }

        .card h2 {
            margin: 0 0 25px;
            font-size: 24px;
            font-weight: 600;
            letter-spacing: 1px;
            color: #f5f5f5;
        }

        .actions {
            display: flex;
            gap: 20px;
            margin-top: 30px;
        }

        .actions a {
            flex: 1;
            text-align: center;
            padding: 16px;
            border-radius: 14px;
            text-decoration: none;
            font-weight: 600;
            color: #fff;
            transition: all 0.35s ease;
            position: relative;
            overflow: hidden;
        }

        .actions a::before {
            content: "";
            position: absolute;
            inset: 0;
            background: linear-gradient(120deg, transparent, rgba(255,255,255,0.25), transparent);
            transform: translateX(-100%);
            transition: 0.6s;
        }

        .actions a:hover::before {
            transform: translateX(100%);
        }

        .btn-produit {
            background: linear-gradient(135deg, #ff7a18, #ffb347);
        }

        .btn-categorie {
            background: linear-gradient(135deg, #36d1dc, #5b86e5);
        }

        .actions a:hover {
            transform: translateY(-4px) scale(1.02);
            box-shadow: 0 18px 35px rgba(0, 0, 0, 0.5);
        }
    </style>
</head>

<body>

<div class="container">

    <div class="card">
        <?php include "liste_produit.php"; ?>
    </div>

    <div class="card">
        <?php include "liste_categorie.php"; ?>

        <div class="actions">
            <a href="ajout_produit.php" class="btn-produit">
                Ajouter un produit
            </a>

            <a href="ajout_categorie.php" class="btn-categorie">
                Ajouter une catégorie
            </a>
        </div>
    </div>

</div>

</body>
</html>