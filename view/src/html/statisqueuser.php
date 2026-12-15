<?php
include '../../../controller/userC.php';
require_once "../../../models/user.php";

// Instancier la classe userC
$userC = new userC();

// Récupérer les données pour le graphique
$usersByFunctionality = $userC->getUsersByFunctionality();

// Préparer les données pour le graphique
$labels = [];
$data = [];
foreach ($usersByFunctionality as $row) {
    $labels[] = $row['fonctionalite'];
    $data[] = (int)$row['count'];
}

// Créer un objet JSON contenant les données du graphique
$chartData = [
    'labels' => $labels,
    'data' => $data
];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Statistique des Utilisateurs</title>
    <!-- Inclure Chart.js -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <!-- Inclure les styles -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    <link rel="shortcut icon" type="image/png" href="../assets/images/logos/logo2site.png" />


    <style>
        /* Style pour le conteneur du graphique */
        .chart-container {
            width: 35%; /* Ajustez la largeur selon vos besoins */
            margin: 0 auto; /* Centre horizontalement */
            margin-top: 90px; /* Ajuster la marge supérieure */
            padding-left: 50px; /* Ajuster le padding à gauche */
            padding-right: 20px; /* Ajuster le padding à droite */
        }
        /* Style pour le bouton de retour */
        .back-button {
            position: fixed;
            bottom: 80px; /* Ajustez la distance par rapport au bas de la fenêtre */
            right: 20px;
            background-color: #007bff; /* Couleur bleue */
            color: #fff; /* Couleur blanche */
            width: 50px;
            height: 50px;
            border-radius: 50%;
            text-align: center;
            line-height: 50px;
            text-decoration: none;
            font-size: 24px;
            transition: background-color 0.3s;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .back-button:hover {
            background-color: #0056b3; /* Couleur bleue plus foncée au survol */
        }
    </style>
</head>
<body>
    
    <div class="chart-container">
        <h2 style="text-align: center;color:blue">Statistique des Utilisateurs par Fonctionnalité</h2>
        <!-- Canvas pour le graphique -->
        <canvas id="userChart" width="400" height="400"></canvas>
    </div>

    <!-- Conteneur pour afficher le nombre d'utilisateurs -->
    <div class="user-count">
        <?php
            // Calculer le nombre total d'utilisateurs
            $totalUsers = array_sum($data);
            echo "Nombre total d'utilisateurs : $totalUsers";
        ?>
    </div>

    <!-- Bouton de retour -->
    <a href="./ui-card.php" class="back-button"><i class="fas fa-arrow-left"></i></a>

    <!-- Inclure les scripts -->
    <script>
        // Récupérer les données du graphique depuis PHP
        var chartData = <?php echo json_encode($chartData); ?>;

        // Récupérer le contexte du canvas
        var ctx = document.getElementById('userChart').getContext('2d');

        // Créer le graphique
        var myChart = new Chart(ctx, {
            type: 'pie',
            data: {
                labels: chartData.labels,
                datasets: [{
                    label: 'Nombre d\'utilisateurs par fonctionnalité',
                    data: chartData.data,
                    backgroundColor: [
                        'rgba(255, 99, 132, 0.7)',
                        'rgba(54, 162, 235, 0.7)',
                        'rgba(255, 206, 86, 0.7)'
                    ],
                    borderColor: [
                        'rgba(255, 99, 132, 1)',
                        'rgba(54, 162, 235, 1)',
                        'rgba(255, 206, 86, 1)'
                    ],
                    borderWidth: 1
                }]
            },
            options: {
                responsive: true,
                animation: {
                    animateScale: true,
                    animateRotate: true
                }
            }
        });
    </script>
</body>
</html>

<?php
include __DIR__ . '../updateUser.php';
?>
