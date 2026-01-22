<?php
require_once ("database.php");
$pdo= openConnexion();

$sql= "SELECT * FROM utilisateurs"; 
$stm= $pdo->prepare($sql); 
$stm->execute(); 
$utilisateurs= $stm->fetchAll(); 
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <?php
require_once ("database.php");
$pdo = openConnexion();

$sql = "SELECT * FROM utilisateurs"; 
$stm = $pdo->prepare($sql); 
$stm->execute(); 
$utilisateurs = $stm->fetchAll(); 
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Liste des utilisateurs</title>
    <style>
        body {
             background: linear-gradient(135deg, #1e1f26, #23252e);
            margin: 0;
            padding: 0;
        }
        table {
            width: 90%;
            margin: 30px auto;
            border-collapse: collapse;
            font-family: 'Segoe UI', Tahoma, sans-serif;
            font-size: 16px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.05); 
            border-radius: 8px;
            overflow: hidden;
        }
        table th {
            padding: 14px;
            text-align: left;
            color: #000000; 
            font-weight: bold;
            background-color: #f1f1f1; 
            border-bottom: 2px solid #cccccc;
        }
        table td {
            padding: 14px;
            color: #333333; 
        }
        table tr:nth-child(odd) {
            background-color: #ffffff;
        }

        table tr:nth-child(even) {
            background-color: #f9f9f9;
        }
        table tr:hover {
            background-color: #e9ecef;
            transition: 0.2s;
        }
        table a {
            text-decoration: none;
            font-weight: bold;
            padding: 6px 12px;
            border-radius: 6px;
            transition: 0.3s;
            font-size: 14px;
        }

        table a.modify {
            color: #f39c12; 
        }

        table a.modify:hover {
            background-color: #d0e2ff;
        }

        table a.delete {
            color: #dc3545; 
        }

        table a.delete:hover {
            background-color: #f8d7da;
        }
        h2 {
            text-align: center;
            color: #f39c12;
            font-family: 'Segoe UI', Tahoma, sans-serif;
            margin-top: 30px;
        }
    </style>
</head>
<body>
    <h2>Liste des utilisateurs</h2>

    <table>
        <tr>
            <th>ID</th>
            <th>USERNAME</th>
            <th>EMAIL</th>
            <th>PASSWORD</th>
            <th>ROLE</th>
            <th>ACTIONS</th>
        </tr>
        <?php foreach($utilisateurs as $u): ?>
            <tr>
                <td><?= htmlspecialchars($u["id"]); ?></td>
                <td><?= htmlspecialchars($u["username"]); ?></td>
                <td><?= htmlspecialchars($u["email"]); ?></td>
                <td><?= htmlspecialchars($u["password"]); ?></td>
                <td><?= htmlspecialchars($u["role"]); ?></td>
                <td>
                    <a href="modif_user.php?id=<?= $u['id']; ?>" class="modify">Modifier</a>
                    <a href="suppression_user.php?id=<?= $u['id']; ?>" class="delete">Supprimer</a>
                </td>
            </tr>
        <?php endforeach; ?>
    </table>
</body>
</html>
</style>
</head>
<body>
    <table border="2">
        <tr>
            <th>ID</th>
            <th>USERNAME</th>
            <th>EMAIL</th>
            <th>PASSWORD</th>
            <th>ROLE</th>
        </tr>
        <?php foreach($utilisateurs as $u){ ?>
            <tr>
                <td><?php echo $u["id"];?></td>
                <td><?php echo $u["username"];?></td>
                <td><?php echo $u["email"];?></td>
                <td><?php echo $u["password"];?></td>
                <td><?php echo $u["role"];?></td>
                <td>
                    <a href="modif_user.php?id=<?php echo $u['id']; ?>" class="modify">Modifier</a>
                    <a href="suppression_user.php?id=<?php echo $u['id']; ?>" class="delete">Supprimer</a>
                </td>
            </tr>
            <?php } ?>
    </table>
</body>
</html>