<?php
session_start();
// Sécurité : Redirection si l'administrateur n'est pas connecté
if (!isset($_SESSION['admin_id'])) {
    header("Location: login.php");
    exit();
}

// Chemin vers le fichier JSON stockant les inscriptions
$json_file = '../data/inscriptions.json';

// Chargement des données : on décode le JSON en tableau PHP associatif
// Si le fichier n'existe pas, on initialise un tableau vide
$inscriptions = file_exists($json_file) ? json_decode(file_get_contents($json_file), true) : [];

// --- TRAITEMENT DES ACTIONS (VALIDER / REFUSER) ---
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Récupération de l'action demandée par le formulaire
    $action = $_POST['action']; // 'valider' ou 'refuser'
    $id = $_POST['id'];        // ID unique de l'inscription cible

    // On parcourt le tableau pour trouver l'inscription correspondante (passage par référence &$ins pour modifier directement)
    foreach ($inscriptions as &$ins) {
        if ($ins['id'] == $id) {
            if ($action === 'valider') {
                $ins['statut'] = 'Confirmée'; // Mise à jour du statut
            } elseif ($action === 'refuser') {
                $ins['statut'] = 'Refusée';
            }
            break; // On arrête la recherche une fois trouvé
        }
    }

    // Sauvegarde des modifications dans le fichier JSON
    // PRETTY_PRINT rend le fichier lisible par un humain
    file_put_contents($json_file, json_encode($inscriptions, JSON_PRETTY_PRINT));

    // Redirection (Post/Redirect/Get pattern) pour éviter de renvoyer le formulaire si on rafraîchit la page
    header("Location: inscriptions_gestion.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <title>Gestion des Inscriptions</title>
    <link rel="stylesheet" href="../assets/css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        .admin-container {
            padding: 2rem;
            max-width: 1200px;
            margin: 0 auto;
        }

        .header-actions {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 2rem;
        }

        .table-card {
            background: white;
            padding: 1rem;
            border-radius: 8px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th,
        td {
            text-align: left;
            padding: 1rem;
            border-bottom: 1px solid #eee;
        }

        th {
            background-color: #f8f9fa;
            font-weight: 600;
        }

        .badge {
            padding: 5px 10px;
            border-radius: 4px;
            font-size: 0.85rem;
            font-weight: bold;
        }

        .badge-attente {
            background-color: #fff3cd;
            color: #856404;
        }

        .badge-confirmee {
            background-color: #d4edda;
            color: #155724;
        }

        .badge-refusee {
            background-color: #f8d7da;
            color: #721c24;
        }

        .btn-action {
            border: none;
            padding: 5px 10px;
            border-radius: 4px;
            cursor: pointer;
            margin-right: 5px;
            font-size: 0.9rem;
        }

        .btn-check {
            background-color: #28a745;
            color: white;
        }

        .btn-times {
            background-color: #dc3545;
            color: white;
        }
    </style>
</head>

<body style="background-color: #f4f6f9;">

    <div class="admin-container">
        <div class="header-actions">
            <h1><i class="fas fa-list-alt"></i> Gestion des Inscriptions</h1>
            <a href="dashboard.php" class="btn">Retour Dashboard</a>
        </div>

        <div class="table-card">
            <table>
                <thead>
                    <tr>
                        <th>Date</th>
                        <th>Nom Complet</th>
                        <th>Activité</th>
                        <th>Email / Tél</th>
                        <th>Statut</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($inscriptions)): ?>
                        <tr>
                            <td colspan="6" style="text-align: center;">Aucune inscription enregistrée.</td>
                        </tr>
                    <?php else: ?>
                        <?php
                        // Sort by date desc
                        usort($inscriptions, function ($a, $b) {
                            return strtotime($b['date_inscription']) - strtotime($a['date_inscription']);
                        });

                        foreach ($inscriptions as $row): ?>
                            <tr>
                                <td><?php echo date('d/m/Y H:i', strtotime($row['date_inscription'])); ?></td>
                                <td><?php echo htmlspecialchars($row['nom'] . ' ' . $row['prenom']); ?></td>
                                <td><?php echo htmlspecialchars($row['activite_titre']); ?></td>
                                <td>
                                    <?php echo htmlspecialchars($row['email']); ?><br>
                                    <small><?php echo htmlspecialchars($row['telephone']); ?></small>
                                </td>
                                <td>
                                    <?php
                                    $badgeClass = 'badge-attente';
                                    if ($row['statut'] === 'Confirmée')
                                        $badgeClass = 'badge-confirmee';
                                    if ($row['statut'] === 'Refusée')
                                        $badgeClass = 'badge-refusee';
                                    ?>
                                    <span class="badge <?php echo $badgeClass; ?>">
                                        <?php echo htmlspecialchars($row['statut']); ?>
                                    </span>
                                </td>
                                <td>
                                    <?php if ($row['statut'] === 'En attente'): ?>
                                        <form method="POST" style="display:inline;">
                                            <input type="hidden" name="id" value="<?php echo $row['id']; ?>">
                                            <button type="submit" name="action" value="valider" class="btn-action btn-check"
                                                title="Valider">
                                                <i class="fas fa-check"></i>
                                            </button>
                                            <button type="submit" name="action" value="refuser" class="btn-action btn-times"
                                                title="Refuser">
                                                <i class="fas fa-times"></i>
                                            </button>
                                        </form>
                                    <?php else: ?>
                                        <span style="color: #aaa;">-</span>
                                    <?php endif; ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>

</body>

</html>