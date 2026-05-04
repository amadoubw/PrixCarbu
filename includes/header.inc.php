<?php

// Définir le chemin restreint
$chemin_cookie = dirname($_SERVER['SCRIPT_NAME']);

// Traitement du clic sur un bouton de thème
if (isset($_GET['theme'])) {
    $theme_choisi = $_GET['theme'];

    if ($theme_choisi === 'jour' || $theme_choisi === 'nuit') {
        setcookie('theme', $theme_choisi, time() + (86400 * 30), $chemin_cookie);
        $_COOKIE['theme'] = $theme_choisi;
    }
}

// Lecture et Vérification du cookie
$theme_actuel = 'jour';
if (isset($_COOKIE['theme'])) {
    if ($_COOKIE['theme'] === 'jour' || $_COOKIE['theme'] === 'nuit') {
        $theme_actuel = $_COOKIE['theme'];
    } else {
        setcookie('theme', '', time() - 3600, $chemin_cookie);
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8"/>
    <title><?php echo $title ?? 'EcoCarbu - Comparateur'; ?></title>
    <meta name="description" content="<?php echo $description ?? 'EcoCarbu : Comparez les prix des carburants en France'; ?>"/>
    <meta name="author" content="Amadou Bawol, Ilyes Harnoufi"/>
    <link rel="icon" type="image/x-icon" href="images/favicon.ico" />
    <link rel="stylesheet" href="css/style.css"/>

    <?php if ($theme_actuel === 'nuit'): ?>
        <link rel="stylesheet" href="css/style-nuit.css"/>
    <?php endif; ?>
</head>
<body>
<header>
    <nav>
        <ul>
            <li><a href="index.php">Accueil</a></li>
            <li><a href="carburants.php">Comparateur</a></li>
            <li><a href="statistiques.php">Statistiques</a></li>
            <li><a href="tech.php">Page Tech</a></li>
        </ul>
    </nav>

    <h1><?php echo $h1 ?? 'EcoCarbu'; ?></h1>
    <div class="theme-switch">
        <?php $page_actuelle = basename($_SERVER['PHP_SELF']); ?>
        <a href="<?php echo $page_actuelle; ?>?theme=jour" class="theme-btn" title="Passer en mode Jour">☀️</a>
        <a href="<?php echo $page_actuelle; ?>?theme=nuit" class="theme-btn" title="Passer en mode Nuit">🌙</a>
    </div>
</header>
<main>