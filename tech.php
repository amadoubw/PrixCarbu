<?php
/*
 * tech.php - La page technique du projet
 * Traitement des API externes : lecture du flux JSON (Studio Ghibli)
 * et du flux XML (Géolocalisation IP).
 */
$title = "Page Tech - API & Géolocalisation";
$h1 = "Démonstration Technique API";

require_once 'includes/functions.inc.php';
require_once 'includes/header.inc.php';

$ghibli_url = "https://ghibliapi.vercel.app/films";
$options = ["http" => ["header" => "User-Agent: Mozilla/5.0\r\n"]];
$context = stream_context_create($options);
$ghibli_json = @file_get_contents($ghibli_url, false, $context);

$film_aleatoire = null;
if ($ghibli_json) {
    $films = json_decode($ghibli_json, true);
    if (!empty($films)) {
        $index = array_rand($films);
        $film_aleatoire = $films[$index];
    }
}


$geo_xml = getPositionXML2();
$geo_json = getIPInfoJSON();
?>

<div class="tech-container">


    <section class="api-section">
        <h2>🎬 API Studio Ghibli (Flux JSON)</h2>
        <p><em>À chaque rafraîchissement de la page, un nouveau film est tiré au sort.</em></p>
        <?php if ($film_aleatoire): ?>
            <div class="ghibli-card">
                <div class="ghibli-images">
                    <figure>
                        <?php 
                        $url_img = htmlspecialchars($film_aleatoire['image']);
                        echo '<img src="' . $url_img . '" alt="Affiche" />'; 
                        ?>
                    </figure>
                </div>
                <div class="ghibli-info">
                    <h3><?php echo htmlspecialchars($film_aleatoire['title']); ?></h3>
                    <p><strong>Description :</strong> <?php echo htmlspecialchars($film_aleatoire['description']); ?></p>
                </div>
            </div>
        <?php else: ?>
            <div class="info-box"><strong>Erreur :</strong> API Ghibli indisponible.</div>
        <?php endif; ?>
    </section>


    <section class="api-section">
        <h2>🌍 Géolocalisation (Multi-Sources : XML &amp; JSON)</h2>
        <p><em>Nous utilisons deux APIs différentes pour démontrer la gestion des formats XML et JSON.</em></p>

        <div class="geo-grid" style="display: flex; gap: 20px; flex-wrap: wrap;">


            <div class="geo-box" style="flex: 1; min-width: 250px;">
                <h3>Source 1 : XML (WhatIsMyIP)</h3>
                <?php if ($geo_xml): ?>
                    <ul>
                        <li>🏳️ <strong>Pays :</strong> <?php echo htmlspecialchars($geo_xml->country_name); ?></li>
                        <li>🏙️ <strong>Ville :</strong> <?php echo htmlspecialchars($geo_xml->city_name); ?></li>
                    </ul>
                <?php else: ?>
                    <p>Flux XML indisponible.</p>
                <?php endif; ?>
            </div>


            <div class="geo-box" style="flex: 1; min-width: 250px; border-left: 2px solid #4da8da; padding-left: 15px;">
                <h3>Source 2 : JSON (IpInfo.io)</h3>
                <?php if ($geo_json): ?>
                    <ul>
                        <li>🏢 <strong>FAI :</strong> <?php echo htmlspecialchars($geo_json['org'] ?? 'Non détecté'); ?></li>
                        <li>📍 <strong>Coords :</strong> <?php echo htmlspecialchars($geo_json['loc'] ?? 'Non détectées'); ?></li>
                    </ul>
                <?php else: ?>
                    <p>Flux JSON indisponible.</p>
                <?php endif; ?>
            </div>

        </div>
    </section>

</div>

<?php require_once 'includes/footer.inc.php'; ?>