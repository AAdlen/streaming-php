<?php

declare(strict_types=1);
namespace classes;

use DateTime;

abstract class Video
{
    public const GENRES = [
        'Action',
        'Drame',
        'Comedie',
        'Science-fiction',
        'Documentaire',
        'Horreur',
        'Aventure',
    ];

    protected string $id;
    protected string $title;
    protected string $description;
    protected int $duree;
    protected int $anneePublication;
    protected string $realisateur;
    protected string $genre;
    protected float $notation;
    protected string $urlAffiche;
    protected DateTime $dateAjout;

    public function __construct(
        string $id,
        string $title,
        string $description,
        int $duree,
        int $anneePublication,
        string $realisateur,
        string $genre,
        float $notation,
        string $urlAffiche,
        DateTime $dateAjout
    ) {
        $this->setId($id);
        $this->setTitle($title);
        $this->setDescription($description);
        $this->setDuree($duree);
        $this->setAnneePublication($anneePublication);
        $this->setRealisateur($realisateur);
        $this->setGenre($genre);
        $this->setNotation($notation);
        $this->setUrlAffiche($urlAffiche);
        $this->setDateAjout($dateAjout);
    }

    public function getId(): string
    {
        return $this->id;
    }

    public function setId(string $id): void
    {
        if ($id === '') {
            throw new \InvalidArgumentException('Id ne peut pas être vide.');
        }
        $this->id = $id;
    }

    public function getTitle(): string
    {
        return $this->title;
    }

    public function setTitle(string $title): void
    {
        if ($title === '') {
            throw new \InvalidArgumentException('Titre ne peut pas être vide.');
        }
        $this->title = $title;
    }

    public function getDescription(): string
    {
        return $this->description;
    }

    public function setDescription(string $description): void
    {
        $this->description = $description;
    }

    public function getDuree(): int
    {
        return $this->duree;
    }

    public function setDuree(int $duree): void
    {
        if ($duree < 0) {
            throw new \InvalidArgumentException('Durée invalide.');
        }
        $this->duree = $duree;
    }

    public function getAnneePublication(): int
    {
        return $this->anneePublication;
    }

    public function setAnneePublication(int $anneePublication): void
    {
        if ($anneePublication < 1900 || $anneePublication > (int)date('Y')) {
            throw new \InvalidArgumentException('Année de publication invalide.');
        }
        $this->anneePublication = $anneePublication;
    }

    public function getRealisateur(): string
    {
        return $this->realisateur;
    }

    public function setRealisateur(string $realisateur): void
    {
        $this->realisateur = $realisateur;
    }

    public function getGenre(): string
    {
        return $this->genre;
    }

    public function setGenre(string $genre): void
    {
        if (!in_array($genre, self::GENRES, true)) {
            throw new \InvalidArgumentException('Genre invalide.');
        }
        $this->genre = $genre;
    }

    public function getNotation(): float
    {
        return $this->notation;
    }

    public function setNotation(float $notation): void
    {
        if ($notation < 0 || $notation > 5) {
            throw new \InvalidArgumentException('Notation doit être entre 0 et 5.');
        }
        $this->notation = $notation;
    }

    public function getUrlAffiche(): string
    {
        return $this->urlAffiche;
    }

    public function setUrlAffiche(string $urlAffiche): void
    {
        $this->urlAffiche = $urlAffiche;
    }

    public function getDateAjout(): DateTime
    {
        return $this->dateAjout;
    }

    public function setDateAjout(DateTime $dateAjout): void
    {
        $this->dateAjout = $dateAjout;
    }

    public function formaterDuree(): string
    {
        if ($this->duree < 60) {
            return $this->duree . 'min';
        }

        $heures = intdiv($this->duree, 60);
        $minutes = $this->duree % 60;

        if ($minutes === 0) {
            return sprintf('%dh', $heures);
        }

        return sprintf('%dh%02d', $heures, $minutes);
    }

    public function afficherDetails(): string
    {
        return sprintf(
            "[%s] %s\nDescription: %s\nDurée: %s\nAnnée: %d\nRéalisateur: %s\nGenre: %s\nNotation: %.1f/5\nAjouté le: %s",
            $this->getType(),
            $this->title,
            $this->description,
            $this->formaterDuree(),
            $this->anneePublication,
            $this->realisateur,
            $this->genre,
            $this->notation,
            $this->dateAjout->format('Y-m-d')
        );
    }

    abstract public function getType(): string;
}
