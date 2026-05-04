# PrixCarbu (EcoCarbu)

Site web pour comparer les prix des carburants en France. On choisit une région, un département ou une ville sur une carte, et le site affiche les stations avec leurs prix à jour.

Projet de développement web, L2 Informatique, CY Cergy Paris Université (avril à juin 2026).

Réalisé par Amadou Bawol et Ilyes Harnoufi.

## Fonctionnalités

- Carte interactive des régions de France, puis choix du département et de la ville
- Prix en temps réel grâce à l'API ouverte du gouvernement (data.economie.gouv.fr)
- Détection de la ville du visiteur à partir de son adresse IP (ipinfo, whatismyip)
- Historique des recherches enregistré dans un CSV, avec un histogramme des villes les plus consultées
- Thème jour / nuit
- Page « Tech » qui montre la lecture de flux JSON et XML

## Technologies

PHP, JavaScript, HTML/CSS, API REST, fichiers CSV / JSON / XML

## Structure

| Fichier / dossier | Rôle |
|---|---|
| `index.php` | Page d'accueil |
| `carburants.php` | Le comparateur (carte, choix du lieu, résultats) |
| `statistiques.php` | Statistiques des villes consultées |
| `tech.php` | Démonstration des API JSON et XML |
| `sitemap.php` | Plan du site |
| `includes/` | Header, footer et fonctions (appels API, lecture des CSV) |
| `csv/` | Communes, départements, régions et historique des recherches |
| `css/` | Styles jour et nuit |

## Lancer le projet

Il faut PHP 8.

```bash
cp config.ini.exemple config.ini
php -S localhost:8000
```

Mettre vos clés ipinfo et whatismyip dans `config.ini` (le fichier n'est pas envoyé sur GitHub), puis ouvrir http://localhost:8000.

Sans clé, le comparateur marche quand même. Seule la détection automatique de la ville est limitée.
