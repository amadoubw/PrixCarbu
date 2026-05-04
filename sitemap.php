<?php
/*
 * sitemap.php
 * Plan du site pour faciliter la navigation
 * Liste tous les liens importants du projet EcoCarbu
 */
$title = "Plan du site - Comparateur de Carburants";
require_once 'includes/functions.inc.php';
require_once 'includes/header.inc.php';
?>

<div class="sitemap-container">
    <h1>🗺️ Plan du site</h1>

    <ul class="sitemap-list">
        <li>
            <a href="index.php">🏠 Accueil</a>
            <p class="sitemap-desc">La page principale de présentation du projet, contenant des astuces d'éco-conduite et des explications sur les prix à la pompe.</p>
        </li>
        <li>
            <a href="carburants.php">⛽ Comparateur de prix des carburants</a>
            <p class="sitemap-desc">L'outil de recherche interactif pour trouver les stations-services les moins chères via sélection (région, département, ville) ou géolocalisation.</p>
        </li>
        <li>
            <a href="statistiques.php">📊 Statistiques de consultation</a>
            <p class="sitemap-desc">L'historique des recherches effectuées par les utilisateurs, affiché sous forme d'histogramme dynamique des villes les plus populaires.</p>
        </li>
        <li>
            <a href="tech.php">⚙️ Page Tech / Développeur (API Ghibli &amp; IP)</a>
            <p class="sitemap-desc">Démonstration technique de l'exploitation de flux JSON et XML via des requêtes API REST (Studio Ghibli et Géolocalisation IP).</p>
        </li>
    </ul>
</div>

<?php require_once 'includes/footer.inc.php'; ?>