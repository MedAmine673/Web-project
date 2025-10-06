<?php
$pdo = new PDO('mysql:host=localhost;dbname=ecommerce_db', 'root', '');

if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    $pdo->prepare("DELETE FROM clients WHERE id = ?")->execute([$id]);
    header('Location: clients.php');
    exit();
}
if (isset($_POST['update'])) {
    $id = $_POST['id'];
    $nom = $_POST['nom'];
    $adresse = $_POST['adresse'];
    $email = $_POST['email'];

    $stmt = $pdo->prepare("UPDATE clients SET nom = ?, adresse = ?, email = ? WHERE id = ?");
    $stmt->execute([$nom, $adresse, $email, $id]);

    header('Location: clients.php');
    exit();
}

if (isset($_POST['add'])) {
    $nom = $_POST['nom'];
    $adresse = $_POST['adresse'];
    $email = $_POST['email'];

    $stmt = $pdo->prepare("INSERT INTO clients (nom, adresse, email) VALUES (?, ?, ?)");
    $stmt->execute([$nom, $adresse, $email]);

    echo "<p> Client ajouté avec succès !</p>";
}
$edit_client = null;
if (isset($_GET['edit'])) {
    $id = $_GET['edit'];
    $stmt = $pdo->prepare("SELECT * FROM clients WHERE id = ?");
    $stmt->execute([$id]);
    $edit_client = $stmt->fetch();
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Gestion des Clients</title>
    <link rel="stylesheet" href="css/clients.css">
</head>
<body>
    <h1>Gestion des Clients</h1>

    <?php if ($edit_client): ?>
        <h2>Modifier Client</h2>
        <form method="POST">
            <input type="hidden" name="id" value="<?= $edit_client['id'] ?>">
            <input type="text" name="nom" value="<?= htmlspecialchars($edit_client['nom']) ?>" required><br><br>
            <textarea name="adresse" required><?= htmlspecialchars($edit_client['adresse']) ?></textarea><br><br>
            <input type="email" name="email" value="<?= htmlspecialchars($edit_client['email']) ?>" required><br><br>
            <button type="submit" name="update">Modifier</button>
        </form>
    <?php else: ?>
        <h2>Ajouter Client</h2>
        <form method="POST">
            <input type="text" name="nom" placeholder="Nom du client" required><br><br>
            <textarea name="adresse" placeholder="Adresse" required></textarea><br><br>
            <input type="email" name="email" placeholder="Email" required><br><br>
            <button type="submit" name="add">Ajouter Client</button>
        </form>
    <?php endif; ?>

    <h2>Liste des Clients</h2>
    <table border="1" align="center">
        <tr>
            <th>Nom</th>
            <th>Adresse</th>
            <th>Email</th>
            <th>Actions</th>
        </tr>

        <?php
        $stmt = $pdo->query("SELECT * FROM clients");
        while ($row = $stmt->fetch()) {
            echo "<tr>";
            echo "<td>" . htmlspecialchars($row['nom']) . "</td>";
            echo "<td>" . htmlspecialchars($row['adresse']) . "</td>";
            echo "<td>" . htmlspecialchars($row['email']) . "</td>";
            echo "<td>
                    <a href='clients.php?edit=" . $row['id'] . "'>Modifier</a> |
                    <a href='clients.php?delete=" . $row['id'] . "' onclick=\"return confirm('Êtes-vous sûr de vouloir supprimer ce client ?');\">Supprimer</a>
                  </td>";
            echo "</tr>";
        }
        ?>
    </table>

    <div class="back-btn">
    <a href="index.php"> Retour à l'accueil</a>
    </div>

</body>
</html>
