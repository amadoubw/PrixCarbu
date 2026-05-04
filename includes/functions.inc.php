<?php
/**
 * functions.inc.php
 * Regroupe la logique métier : appels aux API, lecture des CSV et statistiques.
 */

$config = @parse_ini_file(__DIR__ . '/../config.ini') ?: [];
define('WHATISMYIP_KEY', $config['whatismyip_key'] ?? '');
define('IPINFO_TOKEN', $config['ipinfo_token'] ?? '');
define('IP_TEST', $config['ip_test'] ?? '8.8.8.8');


/**
 * Récupère la position géographique du visiteur au format XML.
 * utilise l'adresse IP pour interoger l'API externe.
 *
 * @return mixed Un objet SimpleXMLElement si la requête réussit, ou false en cas d'échec.
 */
function getPositionXML2() {
    $ip = $_SERVER['REMOTE_ADDR'] === '127.0.0.1' || $_SERVER['REMOTE_ADDR'] === '::1' ? IP_TEST : $_SERVER['REMOTE_ADDR'];
    $apiKey = WHATISMYIP_KEY;
    $url = "https://api.whatismyip.com/ip-address-lookup.php?key=$apiKey&input=$ip&output=xml";
    $data = @file_get_contents($url);

    // On vérifie si on a reçu quelque chose et si ça ressemble à du XML
    if ($data === false || !str_contains($data, '<?xml')) {
        return null;
    }

    // On charge le XML seulement si les tests précédents sont validés
    return simplexml_load_string($data);
}
function getIPInfoJSON() {
    $ip = $_SERVER['REMOTE_ADDR'] === '127.0.0.1' || $_SERVER['REMOTE_ADDR'] === '::1' ? IP_TEST : $_SERVER['REMOTE_ADDR'];
    $url = "https://ipinfo.io/{$ip}/json";

    $data = @file_get_contents($url);
    if ($data === false) {
        return null;
    }

    return json_decode($data, true); // On décode le JSON en tableau PHP
}

/**
 * Gère le compteur de visites du site.
 * Lit le fichier texte, ajoute 1 et sauvegarde la nouvelle valeur.
 *
 * @return int Le nombre total de visites après l'incrémentation.
 */
function incrementerCompteur() {
    $nomFichier = "compteur.txt";
    if (!file_exists($nomFichier)) { file_put_contents($nomFichier, "0"); }
    $visites = (int)file_get_contents($nomFichier);
    $visites++;
    file_put_contents($nomFichier, (string)$visites);
    return $visites;
}



/**
 * Extrait et filtre les données d'un fichier CSV.
 *
 * @param string $file Chemin du fichier CSV
 * @param int|null $filterCol Colonne à filtrer (optionnel)
 * @param mixed $filterVal Valeur du filtre (optionnel)
 * @return array Données extraites
 */
function getCsvData(string $file, ?int $filterCol = null, $filterVal = null): array {
    $data = [];
    if (!file_exists($file)) return [];
    if (($handle = fopen($file, "r")) !== FALSE) {
        fgetcsv($handle, 10000, ",", "\"", "\\");
        while (($row = fgetcsv($handle, 10000, ",", "\"", "\\")) !== FALSE) {
            if ($filterCol === null || (isset($row[$filterCol]) && trim($row[$filterCol]) == trim((string)$filterVal))) {
                $data[] = $row;
            }
        }
        fclose($handle);
    }
    return $data;
}

/**
 * Extrait et trie alphabétiquement les communes d'un département depuis un CSV.
 *
 * @param string $file Chemin du fichier CSV.
 * @param string $depCode Code du département.
 * @return array Liste des communes (nom API et affichage).
 */
function getCommunesParDepartement(string $file, string $depCode): array {
    $data = [];
    if (!file_exists($file)) return [];
    if (($handle = fopen($file, "r")) !== FALSE) {
        fgetcsv($handle, 10000, ",", "\"", "\\");
        while (($row = fgetcsv($handle, 10000, ",", "\"", "\\")) !== FALSE) {
            if (isset($row[12]) && trim($row[12]) == trim((string)$depCode)) {
                $data[] = ['nom_api' => $row[7], 'nom_affiche' => $row[2]];
            }
        }
        fclose($handle);
    }
    usort($data, function($a, $b) { return strcmp($a['nom_affiche'], $b['nom_affiche']); });
    return $data;
}


/**
 * Récupère les prix des carburants d'une ville via l'API gouvernementale.
 *
 * @param string $ville Nom de la ville.
 * @return array Liste des stations et leurs prix.
 */
function fetchFuelPricesByCity(string $ville): array {
    $villeClean = urlencode(trim($ville));
    $url = "https://data.economie.gouv.fr/api/explore/v2.1/catalog/datasets/prix-des-carburants-en-france-flux-instantane-v2/records?where=search(ville,%20%22$villeClean%22)&limit=50";

    $context = stream_context_create([
        "http" => [
            "method" => "GET",
            "header" => "User-Agent: Mozilla/5.0 (Windows NT 10.0; Win64; x64)\r\n"
        ]
    ]);

    $json = @file_get_contents($url, false, $context);
    if ($json === false) return [];

    $res = json_decode($json, true);
    return $res['results'] ?? [];
}


/**
 * Récupère les stations d'un département via l'API.
 *
 * @param string $depCode Code du département.
 * @return array Liste des stations.
 */
function fetchFuelPricesByDepartment(string $depCode): array {
    $url = "https://data.economie.gouv.fr/api/explore/v2.1/catalog/datasets/prix-des-carburants-en-france-flux-instantane-v2/records?where=code_departement%3D%22$depCode%22&limit=100";

    $context = stream_context_create([
        "http" => [
            "method" => "GET",
            "header" => "User-Agent: Mozilla/5.0 (Windows NT 10.0; Win64; x64)\r\n"
        ]
    ]);

    $json = @file_get_contents($url, false, $context);
    if ($json === false) return [];

    $res = json_decode($json, true);
    return $res['results'] ?? [];
}


/**
 * Détecte la ville de l'utilisateur par IP.
 *
 * @return array Tableau avec la clé 'city'.
 */
function getPositionJSON(): array {
    try {
        $ip = $_SERVER['REMOTE_ADDR'];
        if ($ip == '127.0.0.1' || $ip == '::1') { $ip = ''; }

        $url = "https://ipinfo.io/".$ip."/json?token=".IPINFO_TOKEN;
        $geoData = @file_get_contents($url);
        if ($geoData) {
            return json_decode($geoData, true);
        }
    } catch (Throwable $e) {}

    return ['city' => null];
}

/**
 * Enregistre la ville recherchée dans l'historique CSV.
 *
 * @param string $ville Nom de la ville.
 * @return void
 */
function logCitySearch(string $ville): void {
    $file = "csv/historique_carburants.csv";
    $date = date("Y-m-d H:i:s");

    $handle = @fopen($file, "a");
    if ($handle !== false) {
        fputcsv($handle, [$ville, $date], ",", "\"", "\\");
        fclose($handle);
    }
}
?>