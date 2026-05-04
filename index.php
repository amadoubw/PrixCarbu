<?php
/*
 * index.php - Page d'accueil du projet EcoCarbu
 * Réaliser  par Amadou Bawol et Ilyes Harnoufi
 * C'est la page de présentation qui explique le contexte du projet mais aussi donne à l'utilisateur envie d'utiliser le site
 */

$title = "Accueil - Infos & Comparateur de Carburants";

// On importe les fonctions et le header
require_once 'includes/functions.inc.php';
require_once 'includes/header.inc.php';
?>

<div class="accueil-container">
    <h1 style="text-align: center; color: #2c3e50; margin-bottom: 30px;">EcoCarbu : Trouvez l'essence la moins chère autour de vous!</h1>

    <div class="intro-text">
        <p>Dans un contexte mondial marqué par de fortes instabilités géopolitiques et des incertitudes économiques, le marché de l'énergie subit des fluctuations constantes. Les tensions internationales et les décisions stratégiques des pays producteurs ont un impact direct et immédiat sur le cours du baril de pétrole, entraînant des hausses souvent brutales des prix à la pompe.</p>
        <p>Face à cette inflation et pour préserver le pouvoir d'achat des automobilistes au quotidien, il est devenu indispensable de pouvoir comparer les offres. Ce site a été conçu pour répondre à ce besoin concret : vous fournir un outil interactif, basé sur les données officielles en temps réel, pour identifier facilement les stations-services les moins chères autour de chez vous et reprendre le contrôle sur votre budget automobile.</p>
    </div>

    <a href="carburants.php" class="btn-comparateur">📍 Lancer le comparateur de prix</a>

    <h2>💡 Bon à savoir : Comment est fixé le prix à la pompe ?</h2>
    <p>Le prix que vous payez à la station-service se décompose en plusieurs parties bien précises :</p>
    <ul>
        <li><strong>Le prix du pétrole brut :</strong> Fixé sur les marchés internationaux, il varie selon l'offre et la demande mondiale.</li>
        <li><strong>Le raffinage et la distribution :</strong> Les coûts de transformation du pétrole et de transport jusqu'à la cuve de la station.</li>
        <li><strong>Les taxes (environ 60% du prix final) :</strong> Essentiellement la TICPE (Taxe Intérieure de Consommation sur les Produits Énergétiques) et la TVA (20%).</li>
        <li><strong>La marge du distributeur :</strong> C'est sur cette petite marge que les grandes surfaces et les stations traditionnelles se font concurrence, d'où l'intérêt de comparer les prix !</li>
    </ul>

    <h2>🚗 4 astuces pour réduire votre facture d'essence</h2>
    <ul>
        <li><strong>Vérifiez la pression des pneus :</strong> Des pneus sous-gonflés entraînent une surconsommation pouvant aller jusqu'à 4%, en plus d'être dangereux.</li>
        <li><strong>Pratiquez l'éco-conduite :</strong> Évitez les accélérations brutales, anticipez les freinages et utilisez le frein moteur. Une conduite souple permet d'économiser jusqu'à 15% de carburant.</li>
        <li><strong>Allégez votre véhicule :</strong> Retirez les barres de toit ou les coffres de toit quand vous ne vous en servez pas. Ils nuisent considérablement à l'aérodynamisme de la voiture.</li>
        <li><strong>Coupez le moteur :</strong> Si vous vous arrêtez plus de 20 secondes (feu très long, passage à niveau), il est plus économique de couper le contact que de laisser le moteur tourner au ralenti.</li>
    </ul>

    <div class="info-box">
        <strong style="color: #d35400;">⚠️ Attention au choix de votre carburant :</strong><br />
        Le SP95-E10 (qui contient 10% d'éthanol) est souvent le moins cher à la pompe, mais il peut entraîner une très légère surconsommation par rapport au SP95 classique ou au SP98. Surtout, assurez-vous que votre véhicule (notamment s'il date d'avant l'année 2000) est bien compatible avec l'E10 avant de vous en servir !
    </div>
</div>

<?php
require_once 'includes/footer.inc.php';
?>