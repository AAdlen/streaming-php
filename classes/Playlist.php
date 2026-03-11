<?php

declare(strict_types=1);
namespace classes;

use DateTime;

class Playlist
{
    private string $id;
    private string $nom;
    private string $description;
    private string $createurId;
    private DateTime $dateCreation;
    /** @var Video[] */
    private array $videos;

    public function __construct(
        string $id,
        string $nom,
        string $description,
        string $createurId,
        DateTime $dateCreation,
        array $videos = []
    ) {
        $this->setId($id);
        $this->setNom($nom);
        $this->setDescription($description);
        $this->setCreateurId($createurId);
        $this->setDateCreation($dateCreation);
        $this->setVideos($videos);
    }

    public function getId(): string
    {
        return $this->id;
    }

    public function setId(string $id): void
    {
        if ($id === '') {
            throw new \InvalidArgumentException('Id Playlist invalide.');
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

    public function getDescription(): string
    {
        return $this->description;
    }

    public function setDescription(string $description): void
    {
        $this->description = $description;
    }

    public function getCreateurId(): string
    {
        return $this->createurId;
    }

    public function setCreateurId(string $createurId): void
    {
        $this->createurId = $createurId;
    }

    public function getDateCreation(): DateTime
    {
        return $this->dateCreation;
    }

    public function setDateCreation(DateTime $dateCreation): void
    {
        $this->dateCreation = $dateCreation;
    }

    /** @return Video[] */
    public function getVideos(): array
    {
        return $this->videos;
    }

    /** @param Video[] $videos */
    public function setVideos(array $videos): void
    {
        foreach ($videos as $video) {
            if (!($video instanceof Video)) {
                throw new \InvalidArgumentException('La liste de vidéos doit contenir des objets Video.');
            }
        }
        $this->videos = $videos;
    }

    public function ajouterVideo(Video $video): void
    {
        foreach ($this->videos as $v) {
            if ($v->getId() === $video->getId()) {
                return;
            }
        }
        $this->videos[] = $video;
    }

    public function supprimerVideo(string $videoId): bool
    {
        foreach ($this->videos as $key => $video) {
            if ($video->getId() === $videoId) {
                array_splice($this->videos, $key, 1);
                return true;
            }
        }
        return false;
    }

    public function getNombreVideos(): int
    {
        return count($this->videos);
    }

    public function getDureeTotale(): int
    {
        $total = 0;
        foreach ($this->videos as $video) {
            $total += $video->getDuree();
        }
        return $total;
    }

    public function afficherDetails(): string
    {
        $dureeTotale = $this->getDureeTotale();
        $format = $dureeTotale < 60 ? "{$dureeTotale}min" : intval($dureeTotale / 60) . 'h' . sprintf('%02d', $dureeTotale % 60);

        return sprintf(
            'Playlist %s (id=%s) - %d vidéos - durée totale %s',
            $this->nom,
            $this->id,
            $this->getNombreVideos(),
            $format
        );
    }
}
