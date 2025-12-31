<?php
session_start();
// Vérification de sécurité : Seul l'administrateur connecté peut accéder à cette page
if (!isset($_SESSION['admin_id'])) {
    header("Location: login.php"); // Redirection vers le login si non connecté
    exit();
}

// Connexion à la base de données via PDO
require_once '../includes/db.php';

// --- LOGIQUE DE SUPPRESSION ---
// Si un paramètre 'delete' est présent dans l'URL (ex: ?delete=3)
if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    // Requête préparée pour supprimer l'activité en base de données de manière sécurisée
    $pdo->prepare("DELETE FROM activites WHERE id = ?")->execute([$id]);

    // Redirection pour rafraîchir la liste et éviter de rejouer l'action
    header("Location: activites_gestion.php");
    exit();
}

// --- LOGIQUE D'AJOUT ---
// Si le formulaire est soumis (méthode POST)
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Récupération et sécurisation des champs textes
    $titre = htmlspecialchars($_POST['titre']);
    $description = htmlspecialchars($_POST['description']);
    $categorie_id = $_POST['categorie_id'];
    $prix = $_POST['prix'];
    $formateur = htmlspecialchars($_POST['formateur']);
    $niveau = $_POST['niveau'];
    $places = $_POST['places_disponibles'];
    $date_debut = $_POST['date_debut'];

    // Gestion de l'image par défaut
    $image = "default_activity.jpg";

    // Vérification si une image a été uploadée sans erreur
    if (isset($_FILES['image']) && $_FILES['image']['error'] == 0) {
        $target_dir = "../assets/img/"; // Dossier de destination
        // Création d'un nom unique avec timestamp pour éviter les écrasements
        $filename = time() . "_" . basename($_FILES["image"]["name"]);
        $target_file = $target_dir . $filename;

        // Déplacement du fichier temporaire vers le dossier final
        if (move_uploaded_file($_FILES["image"]["tmp_name"], $target_file)) {
            $image = $filename; // On garde le nom du fichier pour la base de données
        }
    }

    // Insertion des données dans la base de données
    $sql = "INSERT INTO activites (titre, description, categorie_id, prix, image, formateur, niveau, places_disponibles, date_debut) 
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$titre, $description, $categorie_id, $prix, $image, $formateur, $niveau, $places, $date_debut]);
}
?>

<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <title>Gestion Activités - Admin</title>
    <link rel="stylesheet" href="../assets/css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        /* Admin Dark Theme Overrides */
        body {
            background-color: #121212;
            color: #ddd;
        }

        .sidebar {
            background-color: #000;
            border-right: 1px solid #333;
        }

        .sidebar a {
            color: #aaa;
        }

        .sidebar a:hover,
        .sidebar a.active {
            background-color: #1a1a1a;
            color: var(--secondary-color);
        }

        .form-control {
            background-color: #1e1e1e;
            border-color: #333;
            color: white;
        }

        table {
            background-color: #1e1e1e;
            color: #ddd;
        }

        th {
            background-color: #000;
            color: var(--secondary-color);
        }

        td {
            border-bottom: 1px solid #333;
        }

        .btn-outline {
            border-color: #555;
            color: #aaa;
        }

        .btn-outline:hover {
            border-color: var(--secondary-color);
            color: var(--secondary-color);
        }
    </style>
</head>

<body>

    <div style="display: flex;">
        <aside class="sidebar" style="width: 250px; min-height: 100vh; padding: 2rem 0;">
            <ul style="list-style: none;">
                <li><a href="dashboard.php" style="display: block; padding: 10px 20px;">Tableau de bord</a></li>
                <li><a href="activites_gestion.php" class="active"
                        style="display: block; padding: 10px 20px;">Activités</a></li>
                <li><a href="inscriptions_gestion.php" style="display: block; padding: 10px 20px;">Inscriptions</a></li>
                <li><a href="logout.php" style="display: block; padding: 10px 20px;">Déconnexion</a></li>
            </ul>
        </aside>

        <main style="flex: 1; padding: 2rem;">
            <h1 style="color: var(--secondary-color);">Gestion des Activités</h1>

            <!-- Add Form -->
            <div
                style="background: #1e1e1e; padding: 2rem; border-radius: 8px; margin-top: 2rem; border: 1px solid #333;">
                <h3 style="color: white; margin-bottom: 1rem;">Ajouter une activité</h3>
                <form method="POST" enctype="multipart/form-data">
                    <div style="display: flex; gap: 20px;">
                        <div style="flex: 1;">
                            <div class="form-group">
                                <label>Titre</label>
                                <input type="text" name="titre" class="form-control" required>
                            </div>
                            <div class="form-group">
                                <label>Catégorie</label>
                                <select name="categorie_id" class="form-control">
                                    <?php
                                    $cats = $pdo->query("SELECT * FROM categories");
                                    while ($c = $cats->fetch()) {
                                        echo "<option value='" . $c['id'] . "'>" . $c['nom'] . "</option>";
                                    }
                                    ?>
                                </select>
                            </div>
                            <div class="form-group">
                                <label>Prix (MAD)</label>
                                <input type="number" name="prix" class="form-control" value="0">
                            </div>
                        </div>
                        <div style="flex: 1;">
                            <div class="form-group">
                                <label>Formateur</label>
                                <input type="text" name="formateur" class="form-control">
                            </div>
                            <div class="form-group">
                                <label>Niveau</label>
                                <select name="niveau" class="form-control">
                                    <option>Débutant</option>
                                    <option>Intermédiaire</option>
                                    <option>Avancé</option>
                                    <option>Tous niveaux</option>
                                </select>
                            </div>
                            <div class="form-group">
                                <label>Image</label>
                                <input type="file" name="image" class="form-control">
                            </div>
                        </div>
                    </div>
                    <div class="form-group">
                        <label>Description</label>
                        <textarea name="description" class="form-control" rows="3"></textarea>
                    </div>
                    <div style="display: flex; gap: 20px;">
                        <div class="form-group" style="flex: 1;">
                            <label>Places</label>
                            <input type="number" name="places_disponibles" class="form-control" value="20">
                        </div>
                        <div class="form-group" style="flex: 1;">
                            <label>Date Début</label>
                            <input type="datetime-local" name="date_debut" class="form-control" required>
                        </div>
                    </div>
                    <button type="submit" class="btn">Ajouter</button>
                </form>
            </div>

            <!-- List -->
            <div
                style="background: #1e1e1e; padding: 2rem; border-radius: 8px; margin-top: 2rem; border: 1px solid #333;">
                <h3 style="color: white; margin-bottom: 1rem;">Liste des activités</h3>
                <table>
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Titre</th>
                            <th>Prix</th>
                            <th>Places</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $stmt = $pdo->query("SELECT * FROM activites ORDER BY created_at DESC");
                        while ($row = $stmt->fetch()) {
                            echo "<tr>";
                            echo "<td>" . $row['id'] . "</td>";
                            echo "<td>" . htmlspecialchars($row['titre']) . "</td>";
                            echo "<td>" . $row['prix'] . "</td>";
                            echo "<td>" . $row['places_disponibles'] . "</td>";
                            echo "<td>
                                <a href='activites_gestion.php?delete=" . $row['id'] . "' class='btn-outline' style='color: #f44336; border-color: #f44336;' onclick='return confirm(\"Supprimer ?\")'>Supprimer</a>
                              </td>";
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