<?php
session_start();
// Vérification d'accès administrateur
if (!isset($_SESSION['admin_id'])) {
    header("Location: login.php");
    exit();
}
require_once '../includes/db.php'; // Connexion DB pour certaines stats

// STATISTIQUES GLOBALES
// Comptage simple via requêtes SQL directes (plus rapide que de tout charger)
$nb_activites = $pdo->query("SELECT COUNT(*) FROM activites")->fetchColumn();
$nb_inscriptions = $pdo->query("SELECT COUNT(*) FROM inscriptions")->fetchColumn();

// STATISTIQUES DES MESSAGES (Stockés en JSON)
$messages_file = dirname(__DIR__) . '/data/messages.json';
$messages_count = 0;
$unread_messages = 0;

if (file_exists($messages_file)) {
    // Décodage du JSON
    $messages = json_decode(file_get_contents($messages_file), true) ?: [];

    // Total des messages
    $messages_count = count($messages);

    // Calcul des messages non lus en filtrant le tableau
    $unread_messages = count(array_filter($messages, function ($msg) {
        return !$msg['lu']; // On garde ceux où 'lu' est FAUX
    }));
}
?>

<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin - CultureArt</title>
    <link rel="stylesheet" href="../assets/css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        .admin-layout {
            display: flex;
            min-height: 100vh;
        }

        .sidebar {
            width: 250px;
            background-color: #000;
            color: white;
            padding: 2rem 0;
            border-right: 1px solid #333;
        }

        .sidebar-links {
            list-style: none;
        }

        .sidebar-links li a {
            display: block;
            padding: 15px 20px;
            color: rgba(255, 255, 255, 0.7);
            text-decoration: none;
            transition: 0.3s;
            border-left: 3px solid transparent;
        }

        .sidebar-links li a:hover,
        .sidebar-links li a.active {
            background-color: #1a1a1a;
            color: var(--secondary-color);
            border-left-color: var(--secondary-color);
        }

        .main-content {
            flex: 1;
            padding: 2rem;
            background-color: var(--bg-color);
        }

        .stat-card {
            background: var(--card-bg);
            padding: 2rem;
            border-radius: 12px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.3);
            display: flex;
            align-items: center;
            justify-content: space-between;
            border: 1px solid var(--border-color);
        }

        .stat-number {
            font-size: 2.5rem;
            font-weight: bold;
            color: var(--secondary-color);
            text-shadow: 0 0 10px rgba(212, 175, 55, 0.3);
        }

        .stat-icon {
            font-size: 3rem;
            color: #333;
        }

        table {
            background: var(--card-bg);
        }

        th {
            background: #000;
            color: var(--secondary-color);
        }

        td {
            border-bottom: 1px solid #333;
            color: #ddd;
        }
    </style>
</head>

<body>

    <div class="admin-layout">
        <aside class="sidebar">
            <div style="text-align: center; margin-bottom: 3rem;">
                <div
                    style="font-size: 1.5rem; color: var(--secondary-color); font-weight: bold; text-transform: uppercase; letter-spacing: 2px;">
                    CultureArt</div>
                <div style="font-size: 0.8rem; color: #666; margin-top: 5px;">Admin Panel</div>
            </div>
            <ul class="sidebar-links">
                <li><a href="dashboard.php" class="active"><i class="fas fa-tachometer-alt" style="width:20px;"></i>
                        Tableau de bord</a></li>
                <li><a href="activites_gestion.php"><i class="fas fa-calendar-alt" style="width:20px;"></i>
                        Activités</a></li>
                <li><a href="inscriptions_gestion.php"><i class="fas fa-users" style="width:20px;"></i> Inscriptions</a>
                </li>
                <li><a href="messages.php"><i class="fas fa-envelope" style="width:20px;"></i> Messages
                        <?php if ($unread_messages > 0): ?>
                            <span
                                style="background: #dc3545; color: #fff; padding: 2px 8px; border-radius: 12px; font-size: 0.75rem; margin-left: 5px;"><?php echo $unread_messages; ?></span>
                        <?php endif; ?>
                    </a></li>
                <li><a href="logout.php"><i class="fas fa-sign-out-alt" style="width:20px;"></i> Déconnexion</a></li>
                <li style="margin-top: 2rem;"><a href="../index.php" target="_blank"><i class="fas fa-external-link-alt"
                            style="width:20px;"></i> Voir le site</a></li>
            </ul>
        </aside>

        <main class="main-content">
            <h1 style="color: var(--secondary-color);">Tableau de Bord</h1>
            <p style="color: #666; margin-bottom: 2rem;">Bienvenue,
                <?php echo htmlspecialchars($_SESSION['admin_name']); ?>
            </p>

            <div class="grid-3">
                <div class="stat-card">
                    <div>
                        <h3 style="color: white; font-size: 1rem; text-transform: uppercase; letter-spacing: 1px;">
                            Activités Totales</h3>
                        <div class="stat-number"><?php echo $nb_activites; ?></div>
                    </div>
                    <div class="stat-icon"><i class="fas fa-palette"></i></div>
                </div>

                <div class="stat-card">
                    <div>
                        <h3 style="color: white; font-size: 1rem; text-transform: uppercase; letter-spacing: 1px;">
                            Inscriptions</h3>
                        <div class="stat-number"><?php echo $nb_inscriptions; ?></div>
                    </div>
                    <div class="stat-icon"><i class="fas fa-clipboard-list"></i></div>
                </div>

                <div class="stat-card">
                    <div>
                        <h3 style="color: white; font-size: 1rem; text-transform: uppercase; letter-spacing: 1px;">
                            Messages</h3>
                        <div class="stat-number"><?php echo $messages_count; ?></div>
                        <?php if ($unread_messages > 0): ?>
                            <p style="color: #dc3545; font-size: 0.9rem; margin-top: 0.5rem;">
                                <i class="fas fa-circle" style="font-size: 0.5rem;"></i> <?php echo $unread_messages; ?> non
                                lu(s)
                            </p>
                        <?php endif; ?>
                    </div>
                    <div class="stat-icon"><i class="fas fa-envelope"></i></div>
                </div>
            </div>

            <div style="margin-top: 3rem;">
                <h2 style="color: var(--secondary-color);">Dernières Inscriptions</h2>
                <table style="box-shadow: 0 4px 15px rgba(0,0,0,0.2);">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Nom</th>
                            <th>Activité</th>
                            <th>Date</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $stmt = $pdo->query("SELECT i.id, i.nom, i.prenom, a.titre, i.date_inscription 
                                         FROM inscriptions i 
                                         JOIN activites a ON i.activite_id = a.id 
                                         ORDER BY i.date_inscription DESC LIMIT 5");
                        while ($row = $stmt->fetch()) {
                            echo "<tr>";
                            echo "<td>#" . $row['id'] . "</td>";
                            echo "<td>" . htmlspecialchars($row['prenom'] . ' ' . $row['nom']) . "</td>";
                            echo "<td>" . htmlspecialchars($row['titre']) . "</td>";
                            echo "<td>" . date('d/m/Y H:i', strtotime($row['date_inscription'])) . "</td>";
                            echo "</tr>";
                        }
                        ?>
                    </tbody>
                </table>
            </div>
        </main>
    </div>

</body>

</html>