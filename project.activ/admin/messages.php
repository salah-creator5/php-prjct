<?php
session_start();

// Vérifier si l'admin est connecté (Sécurité de base)
if (!isset($_SESSION['admin_id'])) {
    header('Location: login.php');
    exit();
}

// Définition du chemin vers le fichier JSON des messages
// dirname(__DIR__) remonte d'un dossier (admin -> racine)
$messages_file = dirname(__DIR__) . '/data/messages.json';
$messages = [];

// Chargement des messages existants
if (file_exists($messages_file)) {
    $json_content = file_get_contents($messages_file);
    // Décodage du JSON en tableau PHP ou tableau vide en cas d'erreur
    $messages = json_decode($json_content, true) ?: [];
}

// LOGIQUE : Marquer un message comme lu
// Déclenché par un lien avec ?mark_read=1&id=...
if (isset($_GET['mark_read']) && isset($_GET['id'])) {
    // On utilise & pour modifier l'élément directement dans le tableau (référence)
    foreach ($messages as &$msg) {
        if ($msg['id'] === $_GET['id']) {
            $msg['lu'] = true; // Changement du statut
            break;
        }
    }
    // Sauvegarde des changements
    file_put_contents($messages_file, json_encode($messages, JSON_PRETTY_PRINT));
    // Redirection propre pour nettoyer l'URL
    header('Location: messages.php');
    exit();
}

// LOGIQUE : Supprimer un message
// Déclenché par un lien avec ?delete=1&id=...
if (isset($_GET['delete']) && isset($_GET['id'])) {
    // array_filter crée un nouveau tableau en gardant les éléments qui ne correspondent PAS à l'ID à supprimer
    $messages = array_filter($messages, function ($msg) {
        return $msg['id'] !== $_GET['id'];
    });
    $messages = array_values($messages); // Réindexation du tableau pour éviter les trous dans les clés (0, 2, 3 -> 0, 1, 2)
    file_put_contents($messages_file, json_encode($messages, JSON_PRETTY_PRINT));
    header('Location: messages.php');
    exit();
}

// CALCUL : Compter les messages non lus pour les statistiques
// Filtre les messages où 'lu' est faux, puis compte le résultat
$unread_count = count(array_filter($messages, function ($msg) {
    return !$msg['lu'];
}));
?>
<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Messages - Admin</title>
    <link
        href="https://fonts.googleapis.com/css2?family=Montserrat:wght@300;400;500;600;700&family=Playfair+Display:wght@400;600;700&display=swap"
        rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        :root {
            --tangier-blue: #005BB5;
            --tangier-sky: #4A90E2;
            --sand-beige: #F4E4BC;
            --moroccan-white: #FFFFFF;
            --text-primary: #1A1A1A;
            --text-secondary: #555555;
            --accent-terracotta: #CD5C5C;
            --border-color: #E0E0E0;
            --font-heading: 'Playfair Display', serif;
            --font-body: 'Montserrat', sans-serif;
        }

        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            font-family: var(--font-body);
            background-color: #f5f5f5;
            color: var(--text-primary);
            line-height: 1.6;
        }

        .admin-header {
            background: linear-gradient(135deg, var(--tangier-blue) 0%, #004a94 100%);
            color: #fff;
            padding: 1.5rem 0;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.1);
        }

        .admin-header .container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 20px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .admin-header h1 {
            font-family: var(--font-heading);
            font-size: 1.8rem;
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .admin-nav {
            display: flex;
            gap: 15px;
        }

        .admin-nav a {
            color: #fff;
            text-decoration: none;
            padding: 8px 16px;
            border-radius: 6px;
            transition: all 0.3s ease;
            font-weight: 500;
        }

        .admin-nav a:hover {
            background: rgba(255, 255, 255, 0.2);
        }

        .container {
            max-width: 1200px;
            margin: 2rem auto;
            padding: 0 20px;
        }

        .stats-bar {
            background: #fff;
            padding: 1.5rem;
            border-radius: 12px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.08);
            margin-bottom: 2rem;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .stat-item {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .stat-icon {
            width: 50px;
            height: 50px;
            background: linear-gradient(135deg, var(--tangier-blue) 0%, #004a94 100%);
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #fff;
            font-size: 1.5rem;
        }

        .stat-info h3 {
            font-size: 1.8rem;
            color: var(--tangier-blue);
            font-weight: 700;
        }

        .stat-info p {
            color: var(--text-secondary);
            font-size: 0.9rem;
        }

        .messages-container {
            background: #fff;
            border-radius: 12px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.08);
            overflow: hidden;
        }

        .messages-header {
            background: linear-gradient(135deg, var(--tangier-blue) 0%, #004a94 100%);
            color: #fff;
            padding: 1.5rem 2rem;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .messages-header h2 {
            font-family: var(--font-heading);
            font-size: 1.5rem;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .message-card {
            border-bottom: 1px solid var(--border-color);
            padding: 1.5rem 2rem;
            transition: all 0.3s ease;
        }

        .message-card:last-child {
            border-bottom: none;
        }

        .message-card:hover {
            background-color: #f9f9f9;
        }

        .message-card.unread {
            background-color: #f0f7ff;
            border-left: 4px solid var(--tangier-blue);
        }

        .message-header {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            margin-bottom: 1rem;
        }

        .message-sender {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .sender-avatar {
            width: 45px;
            height: 45px;
            background: linear-gradient(135deg, var(--sand-beige) 0%, #f0d9a8 100%);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--tangier-blue);
            font-size: 1.2rem;
            font-weight: 700;
        }

        .sender-info h3 {
            font-size: 1.1rem;
            color: var(--text-primary);
            margin-bottom: 0.25rem;
        }

        .sender-info p {
            font-size: 0.85rem;
            color: var(--text-secondary);
        }

        .message-meta {
            text-align: right;
        }

        .message-date {
            font-size: 0.85rem;
            color: var(--text-secondary);
            margin-bottom: 0.5rem;
        }

        .message-badge {
            display: inline-block;
            padding: 4px 12px;
            border-radius: 20px;
            font-size: 0.75rem;
            font-weight: 600;
            text-transform: uppercase;
        }

        .badge-unread {
            background: #e3f2fd;
            color: var(--tangier-blue);
        }

        .badge-read {
            background: #e8e8e8;
            color: var(--text-secondary);
        }

        .message-content {
            background: #fafafa;
            padding: 1rem;
            border-radius: 8px;
            margin-bottom: 1rem;
            color: var(--text-primary);
            line-height: 1.6;
        }

        .message-actions {
            display: flex;
            gap: 10px;
        }

        .btn {
            padding: 8px 16px;
            border: none;
            border-radius: 6px;
            font-size: 0.9rem;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 6px;
        }

        .btn-primary {
            background: linear-gradient(135deg, var(--tangier-blue) 0%, #004a94 100%);
            color: #fff;
        }

        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(0, 91, 181, 0.3);
        }

        .btn-danger {
            background: linear-gradient(135deg, #dc3545 0%, #c82333 100%);
            color: #fff;
        }

        .btn-danger:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(220, 53, 69, 0.3);
        }

        .empty-state {
            text-align: center;
            padding: 4rem 2rem;
            color: var(--text-secondary);
        }

        .empty-state i {
            font-size: 4rem;
            color: var(--border-color);
            margin-bottom: 1rem;
        }

        .empty-state h3 {
            font-size: 1.5rem;
            margin-bottom: 0.5rem;
            color: var(--text-primary);
        }

        @media (max-width: 768px) {
            .admin-header .container {
                flex-direction: column;
                gap: 1rem;
            }

            .stats-bar {
                flex-direction: column;
                gap: 1rem;
            }

            .message-header {
                flex-direction: column;
                gap: 1rem;
            }

            .message-meta {
                text-align: left;
            }

            .message-actions {
                flex-direction: column;
            }

            .btn {
                width: 100%;
                justify-content: center;
            }
        }
    </style>
</head>

<body>
    <div class="admin-header">
        <div class="container">
            <h1>
                <i class="fa-solid fa-envelope"></i>
                Messages & Réclamations
            </h1>
            <div class="admin-nav">
                <a href="dashboard.php"><i class="fa-solid fa-home"></i> Dashboard</a>
                <a href="logout.php"><i class="fa-solid fa-arrow-right-from-bracket"></i> Déconnexion</a>
            </div>
        </div>
    </div>

    <div class="container">
        <div class="stats-bar">
            <div class="stat-item">
                <div class="stat-icon">
                    <i class="fa-solid fa-envelope"></i>
                </div>
                <div class="stat-info">
                    <h3><?php echo count($messages); ?></h3>
                    <p>Total Messages</p>
                </div>
            </div>
            <div class="stat-item">
                <div class="stat-icon">
                    <i class="fa-solid fa-envelope-open"></i>
                </div>
                <div class="stat-info">
                    <h3><?php echo $unread_count; ?></h3>
                    <p>Messages Non Lus</p>
                </div>
            </div>
        </div>

        <div class="messages-container">
            <div class="messages-header">
                <h2>
                    <i class="fa-solid fa-inbox"></i>
                    Boîte de Réception
                </h2>
            </div>

            <?php if (empty($messages)): ?>
                <div class="empty-state">
                    <i class="fa-solid fa-inbox"></i>
                    <h3>Aucun message</h3>
                    <p>Vous n'avez reçu aucun message pour le moment.</p>
                </div>
            <?php else: ?>
                <?php foreach ($messages as $msg): ?>
                    <div class="message-card <?php echo !$msg['lu'] ? 'unread' : ''; ?>">
                        <div class="message-header">
                            <div class="message-sender">
                                <div class="sender-avatar">
                                    <?php echo strtoupper(substr($msg['nom'], 0, 1)); ?>
                                </div>
                                <div class="sender-info">
                                    <h3><?php echo htmlspecialchars($msg['nom']); ?></h3>
                                    <p><i class="fa-solid fa-envelope"></i> <?php echo htmlspecialchars($msg['email']); ?></p>
                                </div>
                            </div>
                            <div class="message-meta">
                                <div class="message-date">
                                    <i class="fa-solid fa-clock"></i>
                                    <?php echo date('d/m/Y à H:i', strtotime($msg['date'])); ?>
                                </div>
                                <span class="message-badge <?php echo !$msg['lu'] ? 'badge-unread' : 'badge-read'; ?>">
                                    <?php echo !$msg['lu'] ? 'Non lu' : 'Lu'; ?>
                                </span>
                            </div>
                        </div>
                        <div class="message-content">
                            <?php echo nl2br(htmlspecialchars($msg['message'])); ?>
                        </div>
                        <div class="message-actions">
                            <?php if (!$msg['lu']): ?>
                                <a href="?mark_read=1&id=<?php echo $msg['id']; ?>" class="btn btn-primary">
                                    <i class="fa-solid fa-check"></i>
                                    Marquer comme lu
                                </a>
                            <?php endif; ?>
                            <a href="mailto:<?php echo htmlspecialchars($msg['email']); ?>" class="btn btn-primary">
                                <i class="fa-solid fa-reply"></i>
                                Répondre
                            </a>
                            <a href="?delete=1&id=<?php echo $msg['id']; ?>" class="btn btn-danger"
                                onclick="return confirm('Êtes-vous sûr de vouloir supprimer ce message ?')">
                                <i class="fa-solid fa-trash"></i>
                                Supprimer
                            </a>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
    </div>
</body>

</html>