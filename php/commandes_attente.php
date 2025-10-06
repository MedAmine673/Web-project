<?php
$pdo = new PDO('mysql:host=localhost;dbname=ecommerce_db', 'root', '');
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Commandes en Attente de Livraison</title>
    <link rel="stylesheet" href="css/commandes_attente.css">
</head>
<body>
    <h1>Commandes en Attente de Livraison</h1>
    <table border="1" align="center">
        <tr>
            <th>Client</th>
            <th>Date Commande</th>
            <th>Statut</th>
        </tr>

        <?php
        $stmt = $pdo->query("
            SELECT commandes.*, clients.nom 
            FROM commandes 
            JOIN clients ON commandes.id_client = clients.id
            WHERE commandes.statut != 'expédiée'
            ORDER BY commandes.date_commande DESC
        ");

        while ($row = $stmt->fetch()) {
            echo "<tr>";
            echo "<td>" . htmlspecialchars($row['nom']) . "</td>";
            echo "<td>" . htmlspecialchars($row['date_commande']) . "</td>";
            echo "<td>" . htmlspecialchars($row['statut']) . "</td>";
            echo "</tr>";
        }
        ?>
    </table>

    <div class="back-btn">
    <a href="index.php">⬅️ Retour à l'accueil</a>
    </div>

</body>
</html>
