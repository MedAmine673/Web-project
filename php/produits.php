<?php
$pdo = new PDO('mysql:host=localhost;dbname=ecommerce_db', 'root', '');

// Suppression
if (isset($_GET['delete'])) {
    $stmt = $pdo->prepare("DELETE FROM produits WHERE id = ?");
    $stmt->execute([$_GET['delete']]);
    header("Location: produits.php");
    exit();
}

// Pré-remplir pour modification
$edit_produit = null;
if (isset($_GET['edit'])) {
    $stmt = $pdo->prepare("SELECT * FROM produits WHERE id = ?");
    $stmt->execute([$_GET['edit']]);
    $edit_produit = $stmt->fetch();
}

// Modification
if (isset($_POST['update'])) {
    $stmt = $pdo->prepare("UPDATE produits SET nom = ?, description = ?, prix = ?, categorie = ?, stock = ? WHERE id = ?");
    $stmt->execute([
        $_POST['nom'],
        $_POST['description'],
        $_POST['prix'],
        $_POST['categorie'],
        $_POST['stock'],
        $_POST['id']
    ]);
    header("Location: produits.php");
    exit();
}

// Ajout
if (isset($_POST['add'])) {
    $stmt = $pdo->prepare("INSERT INTO produits (nom, description, prix, categorie, stock) VALUES (?, ?, ?, ?, ?)");
    $stmt->execute([
        $_POST['nom'],
        $_POST['description'],
        $_POST['prix'],
        $_POST['categorie'],
        $_POST['stock']
    ]);
    echo "<p class='success'>Produit ajouté avec succès !</p>";
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Gestion des Produits</title>
    <link rel="stylesheet" href="css/produits.css">
</head>
<body>
    <h1>Gestion des Produits</h1>

    <?php if ($edit_produit): ?>
        <h2>Modifier Produit</h2>
        <form method="POST">
            <input type="hidden" name="id" value="<?= $edit_produit['id'] ?>">
            <input type="text" name="nom" value="<?= htmlspecialchars($edit_produit['nom']) ?>" required><br>
            <textarea name="description" required><?= htmlspecialchars($edit_produit['description']) ?></textarea><br>
            <input type="number" step="0.01" name="prix" value="<?= $edit_produit['prix'] ?>" required><br>
            <input type="text" name="categorie" value="<?= htmlspecialchars($edit_produit['categorie']) ?>" required><br>
            <input type="number" name="stock" value="<?= $edit_produit['stock'] ?>" required><br>
            <button type="submit" name="update">Modifier</button>
        </form>
    <?php else: ?>
        <h2>Ajouter un Produit</h2>
        <form method="POST">
            <input type="text" name="nom" placeholder="Nom du produit" required><br>
            <textarea name="description" placeholder="Description" required></textarea><br>
            <input type="number" step="0.01" name="prix" placeholder="Prix" required><br>
            <input type="text" name="categorie" placeholder="Catégorie" required><br>
            <input type="number" name="stock" placeholder="Stock disponible" required><br>
            <button type="submit" name="add">Ajouter Produit</button>
        </form>
    <?php endif; ?>

    <h2>Liste des Produits</h2>
    <table>
        <tr>
            <th>Nom</th>
            <th>Description</th>
            <th>Prix (€)</th>
            <th>Catégorie</th>
            <th>Stock</th>
            <th>Actions</th>
        </tr>
        <?php
        $stmt = $pdo->query("SELECT * FROM produits");
        while ($row = $stmt->fetch()) {
            $stock = (int)$row['stock'];
            $stockClass = $stock <= 5 ? "class='low-stock'" : "";

            echo "<tr>";
            echo "<td>" . htmlspecialchars($row['nom']) . "</td>";
            echo "<td>" . htmlspecialchars($row['description']) . "</td>";
            echo "<td>" . htmlspecialchars($row['prix']) . "</td>";
            echo "<td>" . htmlspecialchars($row['categorie']) . "</td>";
            echo "<td><span $stockClass>$stock</span></td>";
            echo "<td>
                    <a href='produits.php?edit=" . $row['id'] . "' class='btn-edit'>Modifier</a> |
                    <a href='produits.php?delete=" . $row['id'] . "' class='btn-delete' onclick=\"return confirm('Supprimer ce produit ?')\">Supprimer</a>
                  </td>";
            echo "</tr>";
        }
        ?>
    </table>

    <div class="back-btn">
        <a href="index.php">Retour à l'accueil</a>
    </div>
</body>
</html>
