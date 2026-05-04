<?php
/**
 * statistiques.php - La page des stats
 * Page d'affichage de l'histogramme des recherches
 */
$title = "Statistiques - Carburants";
$h1 = "Statistiques de Consultation";
$description = "Découvrez les villes les plus recherchées sur notre comparateur de prix des carburants.";

require_once 'includes/functions.inc.php';
require_once 'includes/header.inc.php';

// lecture csv de comptage
$fichierCsv = "csv/historique_carburants.csv";
$compteurVilles = [];
$totalRecherches = 0;

if (file_exists($fichierCsv) && ($handle = fopen($fichierCsv, "r")) !== FALSE) {
    while (($ligne = fgetcsv($handle, 1000, ",", "\"", "\\")) !== FALSE) {
        if (isset($ligne[0]) && !empty(trim($ligne[0]))) {
            $ville = trim($ligne[0]);

            // Si la ville existe déjà dans le tableau, on ajoute +1, sinon on la crée à 1
            if (!isset($compteurVilles[$ville])) {
                $compteurVilles[$ville] = 0;
            }
            $compteurVilles[$ville]++;
            $totalRecherches++;
        }
    }
    fclose($handle);
}

arsort($compteurVilles);
$top10Villes = array_slice($compteurVilles, 0, 10, true);
$maxRecherches = !empty($top10Villes) ? max($top10Villes) : 1;
?>

<section class="stats-container">
    <h2>Histogramme des villes les plus consultées</h2>

    <p class="stats-summary">
        Total des recherches effectuées sur le site : <strong><?php echo htmlspecialchars((string)$totalRecherches); ?></strong>
    </p>

    <?php if (empty($top10Villes)): ?>
        <p style="text-align:center; color:#e74c3c;">Aucune donnée n'a encore été enregistrée. Faites quelques recherches de carburants !</p>
    <?php else: ?>
        <div class="histogram">
            <?php foreach ($top10Villes as $ville => $nombre):
                // Règle de 3 pour trouver le pourcentage de largeur de la barre
                $pourcentage = round(($nombre / $maxRecherches) * 100);
            ?>
                <div class="bar-row">
                    <div class="bar-label"><?php echo htmlspecialchars((string)$ville); ?></div>
                    <div class="bar-track">
                        <?php 
                            $w = (float)$pourcentage;
                            echo '<div class="bar-fill" style="width: ' . $w . '%;"></div>'; 
                        ?>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</section>

<?php require_once 'includes/footer.inc.php'; ?>