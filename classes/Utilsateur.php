<?php

declare(strict_types=1);
namespace classes;

use DateTime;

class Utilsateur
{
    private int $id;
    private string $nom;
    private string $email;
    private DateTime $dateInscription;
    private bool $abonnementActif;
    /** @var Video[] */
    private array $historique;
    /** @var playlists[] */
    private array $playlists;

    public function __construct(
        int $id,
        string $nom,
        string $email,
        DateTime $dateInscription,
        bool $abonnementActif,
        array $historique = [],
        array $playlists = []
    ) {
        $this->id = $id;
        $this->nom = $nom;
        $this->email = $email;
        $this->dateInscription = $dateInscription;
        $this->abonnementActif = $abonnementActif;
        $this->setHistorique($historique);
        $this->setplaylists($playlists);
    }

    public function getId(): int
    {
        return $this->id;
    }

    public function setId(int $id): void
    {
        $this->id = $id;
    }

    public function getNom(): string
    {
        return $this->nom;
    }

    public function setNom(string $nom): void
    {
        $this->nom = $nom;
    }

    public function getEmail(): string
    {
        return $this->email;
    }

    public function setEmail(string $email): void
    {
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
        foreach ($historique as $item) {
            if (!($item instanceof Video)) {
                throw new \InvalidArgumentException('Historique doit contenir uniquement des objets Video.');
            }
        }
        $this->historique = $historique;
    }

    public function addHistorique(Video $video): void
    {
        $this->historique[] = $video;
    }

    /** @return playlists[] */
    public function getplaylists(): array
    {
        return $this->playlists;
    }

    /** @param playlists[] $playlists */
    public function setplaylists(array $playlists): void
    {
        foreach ($playlists as $item) {
            if (!($item instanceof playlists)) {
                throw new \InvalidArgumentException('playlists doit contenir uniquement des objets playlists.');
            }
        }
        $this->playlists = $playlists;
    }

    public function addplaylists(playlists $playlists): void
    {
        $this->playlists[] = $playlists;
    }

    public function removeplaylists(int $index): void
    {
        if (!isset($this->playlists[$index])) {
            throw new \OutOfBoundsException('playlists introuvable à l\'index ' . $index);
        }
        array_splice($this->playlists, $index, 1);
    }
}
