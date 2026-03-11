<?php

declare(strict_types=1);
namespace classes;

use DateTime;

class Episode
{
    private int $numero;
    private string $title;
    private string $description;
    private int $duree;
    private DateTime $dateDiffusion;

    public function __construct(int $numero, string $title, string $description, int $duree, DateTime $dateDiffusion)
    {
        $this->setNumero($numero);
        $this->setTitle($title);
        $this->setDescription($description);
        $this->setDuree($duree);
        $this->setDateDiffusion($dateDiffusion);
    }

    public function getNumero(): int
    {
        return $this->numero;
    }

    public function setNumero(int $numero): void
    {
        if ($numero <= 0) {
            throw new \InvalidArgumentException('Numero d\'épisode invalide.');
        }
        $this->numero = $numero;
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

    public function getDateDiffusion(): DateTime
    {
        return $this->dateDiffusion;
    }

    public function setDateDiffusion(DateTime $dateDiffusion): void
    {
        $this->dateDiffusion = $dateDiffusion;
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
            'Épisode %d: %s (%s)',
            $this->numero,
            $this->title,
            $this->formaterDuree()
        );
    }
}
