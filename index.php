<?php
require_once __DIR__ . '/autoload.php';

use classes\Film;
use classes\Serie;
use classes\Episode;
use classes\Utilisateur;
use classes\Playlist;

// Seed samples
$film = new Film(
    'film1',
    'La guerre des étoiles',
    'Un jeune fermier devient un héros de la galaxie.',
    124,
    1977,
    'George Lucas',
    'Science-fiction',
    4.8,
    'https://via.placeholder.com/180x250?text=Star+Wars',
    new DateTime('1977-05-25'),
    110000000,
    775000000,
    'Anglais'
);

$episode1 = new Episode(1, 'Pilote', 'Le commencement.', 52, new DateTime('2020-01-01'));
$episode2 = new Episode(2, 'Deuxième', 'Suite des événements.', 49, new DateTime('2020-01-08'));

$serie = new Serie(
    'serie1',
    'Les Aventuriers',
    'Aventures épiques sur 3 saisons.',
    60,
    2020,
    'Claire Dubois',
    'Aventure',
    4.2,
    'https://via.placeholder.com/180x250?text=Serie',
    new DateTime('2020-01-01'),
    3,
    'En cours',
    [$episode1, $episode2]
);

$fiche = new Playlist('pl1', 'Favoris', 'Mes films préférés', 'user1', new DateTime('2024-01-01'), [$film]);
$ut = new Utilisateur('user1', 'Alice', 'alice@example.com', new DateTime('2024-02-01'), true, [$film], [$fiche]);

// Add to playlist and historique
$ut->ajouterHistorique($serie);
$fiche->ajouterVideo($serie);
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Streaming PHP POO - Demo</title>
    <link rel="stylesheet" href="style.css" />
</head>
<body>
    <header><h1>Streaming PHP POO (Prototype)</h1></header>

    <main>
        <section class="card">
            <h2>Profil utilisateur</h2>
            <pre><?= htmlspecialchars($ut->afficherProfil()) ?></pre>
        </section>

        <section class="card">
            <h2>Playlists</h2>
            <p><?= htmlspecialchars($fiche->afficherDetails()) ?></p>
            <ul>
                <?php foreach ($fiche->getVideos() as $v): ?>
                    <li><?= htmlspecialchars($v->getTitle() . ' (' . $v->formaterDuree() . ')') ?></li>
                <?php endforeach; ?>
            </ul>
        </section>

        <section class="card grid-2">
            <div>
                <h2>Détails du film</h2>
                <img src="<?= htmlspecialchars($film->getUrlAffiche()) ?>" alt="Affiche" />
                <pre><?= htmlspecialchars($film->afficherDetails()) ?></pre>
            </div>

            <div>
                <h2>Détails de la série</h2>
                <img src="<?= htmlspecialchars($serie->getUrlAffiche()) ?>" alt="Affiche" />
                <pre><?= htmlspecialchars($serie->afficherDetails()) ?></pre>
            </div>
        </section>

        <section class="card">
            <h2>Historique (max 10)</h2>
            <pre><?= htmlspecialchars($ut->afficherHistorique(10)) ?></pre>
        </section>

        <section class="card">
            <h2>Liste d\'épisodes</h2>
            <pre><?= htmlspecialchars($serie->listerEpisodes()) ?></pre>
        </section>
    </main>

    <footer>
        <p>Prototype streaming - TP PHP POO</p>
    </footer>
</body>
</html>
