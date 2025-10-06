<?php
$pdo = new PDO('mysql:host=localhost;dbname=ecommerce_db', 'root', '');

$error_message = "";
$success_message = "";

// Ajouter une commande
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $id_client = $_POST['id_client'];
    $produits = $_POST['produits'];

    $produits_insuffisants = [];

    // 1. Vérification de stock pour tous les produits demandés
    foreach ($produits as $id_produit => $quantite) {
        if ($quantite > 0) {
            $stmt = $pdo->prepare("SELECT nom, stock FROM produits WHERE id = ?");
            $stmt->execute([$id_produit]);
            $produit = $stmt->fetch();

            if ($produit['stock'] < $quantite) {
                $produits_insuffisants[] = $produit['nom'];
            }
        }
    }

    if (count($produits_insuffisants) > 0) {
        $error_message = "❌ Stock insuffisant pour les produits suivants : " . implode(", ", $produits_insuffisants);
    } else {
        // 2. Ajouter la commande
        $stmt = $pdo->prepare("INSERT INTO commandes (id_client, date_commande, statut) VALUES (?, NOW(), 'en attente')");
        $stmt->execute([$id_client]);
        $id_commande = $pdo->lastInsertId();

        // 3. Ajouter les produits + décrémenter le stock
        $stmt_produit = $pdo->prepare("INSERT INTO commande_produit (id_commande, id_produit, quantite) VALUES (?, ?, ?)");
        $updateStock = $pdo->prepare("UPDATE produits SET stock = stock - ? WHERE id = ?");

        foreach ($produits as $id_produit => $quantite) {
            if ($quantite > 0) {
                $stmt_produit->execute([$id_commande, $id_produit, $quantite]);
                $updateStock->execute([$quantite, $id_produit]);
            }
        }

        $success_message = "✅ Commande ajoutée avec succès !";
    }
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Gestion des Commandes</title>
    <link rel="stylesheet" href="css/commandes.css">
</head>
<body>
    <h1>Nouvelle Commande</h1>

    <?php if ($error_message): ?>
        <p style="color: red; font-weight: bold;"><?= $error_message ?></p>
    <?php elseif ($success_message): ?>
        <p style="color: green; font-weight: bold;"><?= $success_message ?></p>
    <?php endif; ?>

    <form method="POST">
        <label>Choisir un client :</label><br>
        <select name="id_client" required>
            <option value="">-- Sélectionner un client --</option>
            <?php
            $clients = $pdo->query("SELECT * FROM clients");
            while ($client = $clients->fetch()) {
                echo "<option value='" . $client['id'] . "'>" . htmlspecialchars($client['nom']) . "</option>";
            }
            ?>
        </select><br><br>

        <label>Choisir les produits :</label><br>
        <?php
        $produits = $pdo->query("SELECT * FROM produits");
        while ($produit = $produits->fetch()) {
            echo "<div>";
            echo "<label>" . htmlspecialchars($produit['nom']) . " (" . $produit['prix'] . "€ | Stock: " . $produit['stock'] . ")</label>";
            echo " - Quantité : <input type='number' name='produits[" . $produit['id'] . "]' min='0' value='0'>";
            echo "</div><br>";
        }
        ?>

        <button type="submit">Enregistrer Commande</button>
    </form>

    <h2>Commandes Passées</h2>
    <table border="1" align="center">
        <tr>
            <th>Client</th>
            <th>Date</th>
            <th>Statut</th>
        </tr>

        <?php
        $stmt = $pdo->query("
            SELECT commandes.*, clients.nom 
            FROM commandes 
            JOIN clients ON commandes.id_client = clients.id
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
        <a href="index.php">Retour à l'accueil</a>
    </div>

</body>
</html>
