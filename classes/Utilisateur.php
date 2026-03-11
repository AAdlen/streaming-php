<?php

declare(strict_types=1);
namespace classes;

use DateTime;

class Utilisateur
{
    private string $id;
    private string $nom;
    private string $email;
    private DateTime $dateInscription;
    private bool $abonnementActif;
    /** @var Video[] */
    private array $historique;
    /** @var Playlist[] */
    private array $playlists;

    public function __construct(
        string $id,
        string $nom,
        string $email,
        DateTime $dateInscription,
        bool $abonnementActif,
        array $historique = [],
        array $playlists = []
    ) {
        $this->setId($id);
        $this->setNom($nom);
        $this->setEmail($email);
        $this->setDateInscription($dateInscription);
        $this->setAbonnementActif($abonnementActif);
        $this->setHistorique($historique);
        $this->setPlaylists($playlists);
    }

    public function getId(): string
    {
        return $this->id;
    }

    public function setId(string $id): void
    {
        if ($id === '') {
            throw new \InvalidArgumentException('Id utilisateur invalide.');
        }
        $this->id = $id;
    }

    public function getNom(): string
    {
        return $this->nom;
    }

    public function setNom(string $nom): void
    {
        if ($nom === '') {
            throw new \InvalidArgumentException('Nom ne peut pas être vide.');
        }
        $this->nom = $nom;
    }

    public function getEmail(): string
    {
        return $this->email;
    }

    public function setEmail(string $email): void
    {
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            throw new \InvalidArgumentException('Email invalide.');
        }
        $this->email = $email;
    }

    public function getDateInscription(): DateTime
    {
        return $this->dateInscription;
    }

    public function setDateInscription(DateTime $dateInscription): void
    {
        $this->dateInscription = $dateInscription;
    }

    public function isAbonnementActif(): bool
    {
        return $this->abonnementActif;
    }

    public function setAbonnementActif(bool $abonnementActif): void
    {
        $this->abonnementActif = $abonnementActif;
    }

    /** @return Video[] */
    public function getHistorique(): array
    {
        return $this->historique;
    }

    /** @param Video[] $historique */
    public function setHistorique(array $historique): void
    {
        foreach ($historique as $video) {
            if (!($video instanceof Video)) {
                throw new \InvalidArgumentException('Historique doit contenir des vidéos.');
            }
        }
        $this->historique = $historique;
    }

    public function ajouterHistorique(Video $video): void
    {
        foreach ($this->historique as $v) {
            if ($v->getId() === $video->getId()) {
                return;
            }
        }
        $this->historique[] = $video;
    }

    /** @return Playlist[] */
    public function getPlaylists(): array
    {
        return $this->playlists;
    }

    /** @param Playlist[] $playlists */
    public function setPlaylists(array $playlists): void
    {
        foreach ($playlists as $playlist) {
            if (!($playlist instanceof Playlist)) {
                throw new \InvalidArgumentException('Playlists doit contenir des objets Playlist.');
            }
        }
        $this->playlists = $playlists;
    }

    public function creerPlaylist(string $nom): Playlist
    {
        $playlist = new Playlist(
            uniqid('pl_', true),
            $nom,
            '',
            $this->id,
            new DateTime(),
            []
        );
        $this->playlists[] = $playlist;
        return $playlist;
    }

    public function afficherProfil(): string
    {
        return sprintf(
            "%s (%s)\nInscrit depuis %s\nAbonnement: %s\nPlaylists: %d\nHistorique: %d vidéos",
            $this->nom,
            $this->email,
            $this->dateInscription->format('Y-m-d'),
            $this->abonnementActif ? 'Actif' : 'Inactif',
            count($this->playlists),
            count($this->historique)
        );
    }

    public function afficherHistorique(int $limit = 10): string
    {
        $start = max(0, count($this->historique) - $limit);
        $subset = array_slice($this->historique, $start);
        if (empty($subset)) {
            return 'Aucune vidéo dans l\'historique.';
        }
        $lines = [];
        foreach ($subset as $video) {
            $lines[] = $video->afficherDetails();
        }
        return implode("\n\n", $lines);
    }
}
