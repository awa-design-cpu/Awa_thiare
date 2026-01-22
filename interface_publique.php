<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Interface publique</title>

    <style>
        body {
            margin: 0;
            font-family: "Poppins", "Segoe UI", sans-serif;
            min-height: 100vh;
            background: linear-gradient(135deg, #1e1f26, #23252e);
            display: flex;
            justify-content: center;
            align-items: center;
            color: #fff;
        }

        .box {
            background: rgba(255, 255, 255, 0.08);
            backdrop-filter: blur(14px);
            padding: 50px 60px;
            border-radius: 22px;
            text-align: center;
            box-shadow: 0 25px 60px rgba(0, 0, 0, 0.5);
            animation: fadeIn 1.2s ease;
        }

        h2 {
            font-size: 30px;
            font-weight: 600;
            margin-bottom: 35px;
            letter-spacing: 1px;
        }

        a {
            display: block;
            text-decoration: none;
            margin: 18px auto;
            padding: 16px;
            width: 260px;
            border-radius: 14px;
            font-size: 16px;
            font-weight: 600;
            color: #fff;
            position: relative;
            overflow: hidden;
            transition: all 0.35s ease;
        }

        a::before {
            content: "";
            position: absolute;
            inset: 0;
            background: linear-gradient(120deg, transparent, rgba(255,255,255,0.35), transparent);
            transform: translateX(-100%);
            transition: 0.6s;
        }

        a:hover::before {
            transform: translateX(100%);
        }

        a:first-of-type {
            background: linear-gradient(135deg, #ff512f, #f09819);
        }

        a:last-of-type {
            background: linear-gradient(135deg, #00c6ff, #0072ff);
        }

        a:hover {
            transform: translateY(-5px) scale(1.03);
            box-shadow: 0 18px 35px rgba(0, 0, 0, 0.45);
        }

        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateY(20px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
    </style>
</head>

<body>

    <div class="box">
        <h2>Bienvenue dans l'interface publique</h2>

        <a href="catalogue.php">CATALOGUE</a>
        <a href="connexion.php">CONNECTEZ-VOUS</a>
    </div>

</body>
</html>