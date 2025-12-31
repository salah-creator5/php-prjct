<?php
// Initialisation de la variable d'erreur pour stocker les messages de problème
$error = '';

// Vérifie si un ID d'activité est passé dans l'URL (GET) et le stocke, sinon vide
$activite_id = isset($_GET['activite']) ? $_GET['activite'] : '';

// Inclusion du fichier contenant les données des activités (centralisé)
require_once 'includes/activites_data.php';

// Fonction pour récupérer le titre d'une activité à partir de son ID
function getActivityTitle($id, $activites_data)
{
    // Parcourt toutes les activités disponibles
    foreach ($activites_data as $act) {
        // Si l'ID correspond, on retourne le titre
        if ($act['id'] == $id)
            return $act['titre'];
    }
    // Si aucune activité n'est trouvée, on retourne un message par défaut
    return 'Activité Inconnue';
}

// Vérifie si le formulaire a été soumis (méthode POST)
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Récupération et sécurisation des données envoyées par le formulaire
    $activite_id = $_POST['activite_id'];
    $nom = htmlspecialchars($_POST['nom']); // htmlspecialchars protège contre les failles XSS
    $prenom = htmlspecialchars($_POST['prenom']);
    $email = htmlspecialchars($_POST['email']);
    $telephone = htmlspecialchars($_POST['telephone']);
    $paiement_effectue = isset($_POST['paiement']) ? true : false; // Vérifie si la case paiement est cochée

    // Vérification que les champs obligatoires sont remplis
    if (!empty($activite_id) && !empty($nom) && !empty($prenom) && !empty($email)) {

        // --- VALIDATIONS SUPPLÉMENTAIRES ---

        // 1. Validation Email Gmail
        if (!str_ends_with($email, '@gmail.com')) {
            $error = "L'adresse email doit être une adresse Gmail (@gmail.com).";
        }
        // 2. Validation Carte Bancaire (Si paiement coché)
        elseif ($paiement_effectue) {
            $card_number = isset($_POST['card_number']) ? str_replace(' ', '', $_POST['card_number']) : '';
            // Regex : ^\d{16}$ vérifie qu'il y a exactement 16 chiffres
            if (!preg_match('/^\d{16}$/', $card_number)) {
                $error = "Le numéro de carte bancaire doit contenir exactement 16 chiffres.";
            }
        }

        if (empty($error)) {
            // Création du tableau de la nouvelle inscription
            $new_inscription = [
                'id' => uniqid(), // Génère un identifiant unique
                'activite_id' => $activite_id,
                'activite_titre' => getActivityTitle($activite_id, $activites_data),
                'nom' => $nom,
                'prenom' => $prenom,
                'email' => $email,
                'telephone' => $telephone,
                'paiement_en_ligne' => $paiement_effectue ? 'Oui' : 'Non', // Enregistre si le paiement a été initié
                'date_inscription' => date('Y-m-d H:i:s'), // Date et heure actuelles
                'statut' => 'En attente' // Statut par défaut
            ];

            // Chemin du fichier JSON où sont stockées les inscriptions
            $json_file = 'data/inscriptions.json';

            // Chargement des données existantes si le fichier existe
            $current_data = file_exists($json_file) ? json_decode(file_get_contents($json_file), true) : [];

            // Si le fichier est vide ou corrompu, on initialise un tableau vide
            if (!is_array($current_data))
                $current_data = [];

            // Ajout de la nouvelle inscription au tableau existant
            $current_data[] = $new_inscription;

            // Sauvegarde du tableau mis à jour dans le fichier JSON (formaté proprement avec PRETTY_PRINT)
            if (file_put_contents($json_file, json_encode($current_data, JSON_PRETTY_PRINT))) {
                // Redirection vers la page de confirmation avec l'ID de l'inscription
                header("Location: confirmation.php?id=" . $new_inscription['id']);
                exit(); // Arrête l'exécution du script après la redirection
            } else {
                $error = "Erreur lors de l'enregistrement. Veuillez réessayer.";
            }
        }
    } else {
        $error = "Veuillez remplir tous les champs.";
    }
}

?>
<?php require_once 'includes/header.php'; ?>

<div class="container" style="padding-top: 6rem;">
    <h1 style="text-align: center; color: var(--accent-gold);">Inscription à une Activité</h1>

    <div class="centered-form-card">
        <?php if ($error): ?>
            <div class="alert-danger">
                <?php echo $error; ?>
            </div>
        <?php endif; ?>

        <form method="POST" action="inscription.php">
            <div class="form-group">
                <label for="activite_id">Activité ou Pack choisi *</label>
                <?php
                $pack_param = isset($_GET['pack']) ? htmlspecialchars($_GET['pack']) : '';
                ?>
                <select id="activite_id" name="activite_id" class="form-control" required>
                    <option value="" style="color: #666;">-- Sélectionnez une activité ou un pack --</option>
                    <?php
                    // Use centralized data
                    require_once 'includes/activites_data.php';
                    $static_activites = $activites_data;

                    if ($pack_param) {
                        echo "<option value='PACK_" . $pack_param . "' selected style='color: #1a1a1a; font-weight:bold;'>Pack : " . $pack_param . "</option>";
                        echo "<option disabled>────────────────</option>";
                    }

                    foreach ($static_activites as $row) {
                        $selected = ($row['id'] == $activite_id && !$pack_param) ? 'selected' : '';
                        echo "<option value='" . $row['id'] . "' $selected style='color: #1a1a1a;'>" . htmlspecialchars($row['titre']) . "</option>";
                    }
                    ?>
                </select>
            </div>

            <div class="form-group">
                <label for="nom">Nom *</label>
                <input type="text" id="nom" name="nom" class="form-control"
                    value="<?php echo isset($_SESSION['user_info']['nom']) ? htmlspecialchars($_SESSION['user_info']['nom']) : ''; ?>"
                    required>
            </div>

            <div class="form-group">
                <label for="prenom">Prénom *</label>
                <input type="text" id="prenom" name="prenom" class="form-control"
                    value="<?php echo isset($_SESSION['user_info']['prenom']) ? htmlspecialchars($_SESSION['user_info']['prenom']) : ''; ?>"
                    required>
            </div>

            <div class="form-group">
                <label for="email">Email *</label>
                <input type="email" id="email" name="email" class="form-control"
                    value="<?php echo isset($_SESSION['user_info']['email']) ? htmlspecialchars($_SESSION['user_info']['email']) : ''; ?>"
                    required>
            </div>

            <div class="form-group">
                <label for="telephone">Téléphone</label>
                <input type="tel" id="telephone" name="telephone" class="form-control">
            </div>

            <div class="form-group"
                style="background: rgba(212, 175, 55, 0.1); padding: 1rem; border-radius: 5px; margin-top: 1.5rem; border-left: 3px solid var(--secondary-color);">
                <label
                    style="color: var(--tangier-blue); font-weight: 600; display: flex; align-items: center; justify-content: space-between; flex-wrap: wrap;">
                    <span><input type="checkbox" name="paiement" value="1"> Payer maintenant (Optionnel)</span>
                    <span style="font-size: 1.5rem; color: var(--tangier-blue);">
                        <i class="fab fa-cc-visa" style="margin-right: 5px;"></i>
                        <i class="fab fa-cc-mastercard" style="margin-right: 5px;"></i>
                        <i class="fas fa-credit-card"></i>
                    </span>
                </label>
                <p style="font-size: 0.8rem; color: #aaa; margin-top: 5px;">Le paiement en ligne est sécurisé. Vous
                    pouvez aussi payer sur place.</p>

                <div id="card-info"
                    style="display: none; margin-top: 15px; padding-top: 15px; border-top: 1px solid rgba(0,0,0,0.1);">
                    <div class="form-group">
                        <label for="card_number">Numéro de carte</label>
                        <input type="text" id="card_number" name="card_number" class="form-control"
                            placeholder="XXXX XXXX XXXX XXXX">
                    </div>
                    <div style="display: flex; gap: 15px;">
                        <div class="form-group" style="flex: 1;">
                            <label for="expiry">Date d'expiration</label>
                            <input type="text" id="expiry" name="expiry" class="form-control" placeholder="MM/AA">
                        </div>
                        <div class="form-group" style="flex: 1;">
                            <label for="cvc">CVC</label>
                            <input type="text" id="cvc" name="cvc" class="form-control" placeholder="123">
                        </div>
                    </div>
                </div>
            </div>

            <script>
                document.querySelector('input[name="paiement"]').addEventListener('change', function () {
                    const cardInfo = document.getElementById('card-info');
                    if (this.checked) {
                        cardInfo.style.display = 'block';
                        cardInfo.style.animation = 'fadeIn 0.3s ease';
                    } else {
                        cardInfo.style.display = 'none';
                    }
                });
            </script>

            <button type="submit" class="btn" style="width: 100%; margin-top: 1rem;">Valider l'inscription</button>
        </form>
    </div>
</div>

<?php require_once 'includes/footer.php'; ?>