<?php
$pdo = new PDO('mysql:host=localhost;dbname=ecommerce_db', 'root', '');

$categories = [];
$quantities = [];
$revenues = [];

$stmt = $pdo->query("
    SELECT 
        p.categorie, 
        SUM(cp.quantite) AS total_vendu, 
        SUM(cp.quantite * p.prix) AS revenu_total
    FROM commande_produit cp
    JOIN produits p ON cp.id_produit = p.id
    JOIN commandes c ON cp.id_commande = c.id
    WHERE c.statut = 'expédiée'
    GROUP BY p.categorie
");

while ($row = $stmt->fetch()) {
    $categories[] = $row['categorie'];
    $quantities[] = $row['total_vendu'];
    $revenues[] = $row['revenu_total'];
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Ventes par Catégorie</title>
    <link rel="stylesheet" href="css/ventes.css">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/chartjs-plugin-datalabels@2"></script>
</head>
<body>
    <h1>Ventes par Catégorie</h1>

    <canvas id="salesChart" width="600" height="300" style="display: block; margin: 40px auto;"></canvas>

    <table align="center">
        <tr>
            <th>Catégorie</th>
            <th>Produits Vendus</th>
            <th>Revenu Total (€)</th>
        </tr>
        <?php foreach ($categories as $i => $cat): ?>
            <tr>
                <td><?= htmlspecialchars($cat) ?></td>
                <td><?= htmlspecialchars($quantities[$i]) ?></td>
                <td><?= number_format($revenues[$i], 2) ?> €</td>
            </tr>
        <?php endforeach; ?>
    </table>

    <div class="back-btn">
    <a href="index.php">Retour à l'accueil</a>
    </div> 

    <script>
        const categories = <?= json_encode($categories) ?>;
        const quantities = <?= json_encode($quantities) ?>;
        const revenues = <?= json_encode($revenues) ?>;

        const ctx = document.getElementById('salesChart').getContext('2d');
        new Chart(ctx, {
            type: 'bar',
            data: {
                labels: categories,
                datasets: [
                    {
                        label: 'Produits Vendus',
                        data: quantities,
                        backgroundColor: '#3498db',
                        yAxisID: 'y'
                    },
                    {
                        label: 'Revenu (€)',
                        data: revenues,
                        backgroundColor: '#f1c40f',
                        yAxisID: 'y1'
                    }
                ]
            },
            options: {
                responsive: true,
                layout: {
                    padding: {
                        top: 20
                    }
                },
                animation: {
                    duration: 1500,
                    easing: 'easeOutBounce'
                },
                plugins: {
                    legend: {
                        position: 'bottom',
                        labels: {
                            padding: 15
                        }
                    },
                    title: {
                        display: true,
                        text: 'Produits Vendus et Revenu par Catégorie',
                        padding: {
                            top: 10,
                            bottom: 20
                        }
                    },
                    tooltip: {
                        callbacks: {
                            label: function(context) {
                                const label = context.dataset.label || '';
                                const value = context.parsed.y;
                                return `${label}: ${value.toLocaleString()}${label.includes('€') ? ' €' : ''}`;
                            }
                        }
                    },
                    datalabels: {
                        anchor: 'end',
                        align: 'end',
                        formatter: (value) => value.toLocaleString(),
                        font: {
                            weight: 'bold'
                        },
                        color: '#2c3e50'
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        position: 'left',
                        title: {
                            display: true,
                            text: 'Quantité'
                        }
                    },
                    y1: {
                        beginAtZero: true,
                        position: 'right',
                        grid: {
                            drawOnChartArea: false
                        },
                        title: {
                            display: true,
                            text: 'Revenu (€)'
                        }
                    }
                }
            },
            plugins: [ChartDataLabels]
        });
    </script>
</body>
</html>