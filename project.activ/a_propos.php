<?php require_once 'includes/header.php'; ?>

<div class="container" style="padding-top: 2rem;">
    <h1>À Propos de CultureArt</h1>

    <div style="display: flex; gap: 4rem; margin-top: 2rem; flex-wrap: wrap;">
        <div style="flex: 1; min-width: 300px;">
            <img src="https://via.placeholder.com/600x400" alt="Centre Culturel"
                style="width: 100%; border-radius: 10px;">
        </div>
        <div style="flex: 1; min-width: 300px;">
            <h2>Notre Histoire</h2>
            <p>Fondé en 2010, le Centre Culturel CultureArt est né de la volonté de créer un espace ouvert à tous, dédié
                à la pratique artistique et à la découverte culturelle. Depuis plus de 10 ans, nous accompagnons petits
                et grands dans leur épanouissement créatif.</p>

            <h2 style="margin-top: 2rem;">Nos Valeurs</h2>
            <ul style="list-style-type: none;">
                <li><i class="fas fa-check-circle" style="color: var(--secondary-color);"></i> Accessibilité pour tous
                </li>
                <li><i class="fas fa-check-circle" style="color: var(--secondary-color);"></i> Excellence pédagogique
                </li>
                <li><i class="fas fa-check-circle" style="color: var(--secondary-color);"></i> Diversité culturelle</li>
                <li><i class="fas fa-check-circle" style="color: var(--secondary-color);"></i> Convivialité et partage
                </li>
            </ul>
        </div>
    </div>

    <div style="margin-top: 4rem;">
        <h2 style="text-align: center;">L'Équipe Pédagogique</h2>
        <div class="grid-3" style="text-align: center;">
            <div class="card" style="padding: 1rem;">
                <img src="https://via.placeholder.com/150"
                    style="width: 150px; height: 150px; border-radius: 50%; object-fit: cover; margin: 0 auto; display: block;"
                    alt="Directeur">
                <h3>Jean Dupont</h3>
                <p>Directeur Artistique</p>
            </div>
            <div class="card" style="padding: 1rem;">
                <img src="https://via.placeholder.com/150"
                    style="width: 150px; height: 150px; border-radius: 50%; object-fit: cover; margin: 0 auto; display: block;"
                    alt="Prof Danse">
                <h3>Amina Alami</h3>
                <p>Professeur de Danse</p>
            </div>
            <div class="card" style="padding: 1rem;">
                <img src="https://via.placeholder.com/150"
                    style="width: 150px; height: 150px; border-radius: 50%; object-fit: cover; margin: 0 auto; display: block;"
                    alt="Prof Musique">
                <h3>Youssef Benali</h3>
                <p>Professeur de Musique</p>
            </div>
        </div>
    </div>
</div>

<?php require_once 'includes/footer.php'; ?>