<?php
$pdo = new PDO('mysql:host=localhost;dbname=ecommerce_db', 'root', '');

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $id_commande = $_POST['id_commande'];
    $adresse_livraison = $_POST['adresse_livraison'];
    $date_expedition = $_POST['date_expedition'];
    $statut_livraison = $_POST['statut_livraison'];

    $stmt = $pdo->prepare("INSERT INTO expeditions (id_commande, adresse_livraison, date_expedition, statut_livraison) VALUES (?, ?, ?, ?)");
    $stmt->execute([$id_commande, $adresse_livraison, $date_expedition, $statut_livraison]);

    echo "<p> Expédition ajoutée avec succès !</p>";

    $pdo->prepare("UPDATE commandes SET statut = 'expédiée' WHERE id = ?")->execute([$id_commande]);
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Gestion des Expéditions</title>
    <link rel="stylesheet" href="css/expeditions.css">
</head>
<body>
    <h1>Nouvelle Expédition</h1>

    <form method="POST">
        <label>Choisir une commande :</label><br>
        <select name="id_commande" required>
            <option value="">-- Sélectionner une commande --</option>
            <?php
            $commandes = $pdo->query("
                SELECT commandes.id, clients.nom
                FROM commandes
                JOIN clients ON commandes.id_client = clients.id
                WHERE commandes.statut = 'en attente'
            ");
            while ($commande = $commandes->fetch()) {
                echo "<option value='" . $commande['id'] . "'>Commande #" . $commande['id'] . " - Client : " . htmlspecialchars($commande['nom']) . "</option>";
            }
            ?>
        </select><br><br>

        <label>Adresse de Livraison :</label><br>
        <textarea name="adresse_livraison" required></textarea><br><br>

        <label>Date d'Expédition :</label><br>
        <input type="date" name="date_expedition" required><br><br>

        <label>Statut de Livraison :</label><br>
        <select name="statut_livraison" required>
            <option value="En cours">En cours</option>
            <option value="Livrée">Livrée</option>
        </select><br><br>

        <button type="submit">Enregistrer Expédition</button>
    </form>

    <h2>Expéditions Récentes</h2>
    <table border="1" align="center">
        <tr>
            <th>Commande</th>
            <th>Adresse Livraison</th>
            <th>Date Expédition</th>
            <th>Statut Livraison</th>
        </tr>

        <?php
        $stmt = $pdo->query("
            SELECT expeditions.*, clients.nom
            FROM expeditions
            JOIN commandes ON expeditions.id_commande = commandes.id
            JOIN clients ON commandes.id_client = clients.id
            ORDER BY date_expedition DESC
        ");
        while ($row = $stmt->fetch()) {
            echo "<tr>";
            echo "<td>#" . htmlspecialchars($row['id_commande']) . " - " . htmlspecialchars($row['nom']) . "</td>";
            echo "<td>" . htmlspecialchars($row['adresse_livraison']) . "</td>";
            echo "<td>" . htmlspecialchars($row['date_expedition']) . "</td>";
            echo "<td>" . htmlspecialchars($row['statut_livraison']) . "</td>";
            echo "</tr>";
        }
        ?>
    </table>

    <div class="back-btn">
    <a href="index.php">Retour à l'accueil</a>
</div>

</body>
</html>
