<?php

declare(strict_types=1);
namespace classes;

use DateTime;

class Film extends Video
{
    private float $budget;
    private float $boxOffice;
    private string $langueOriginale;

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
        DateTime $dateAjout,
        float $budget,
        float $boxOffice,
        string $langueOriginale
    ) {
        parent::__construct(
            $id,
            $title,
            $description,
            $duree,
            $anneePublication,
            $realisateur,
            $genre,
            $notation,
            $urlAffiche,
            $dateAjout
        );
        $this->setBudget($budget);
        $this->setBoxOffice($boxOffice);
        $this->setLangueOriginale($langueOriginale);
    }

    public function getBudget(): float
    {
        return $this->budget;
    }

    public function setBudget(float $budget): void
    {
        if ($budget < 0) {
            throw new \InvalidArgumentException('Budget doit être positif.');
        }
        $this->budget = $budget;
    }

    public function getBoxOffice(): float
    {
        return $this->boxOffice;
    }

    public function setBoxOffice(float $boxOffice): void
    {
        if ($boxOffice < 0) {
            throw new \InvalidArgumentException('Box Office doit être positif.');
        }
        $this->boxOffice = $boxOffice;
    }

    public function getLangueOriginale(): string
    {
        return $this->langueOriginale;
    }

    public function setLangueOriginale(string $langueOriginale): void
    {
        $this->langueOriginale = $langueOriginale;
    }

    public function calculerRentabilite(): float
    {
        if ($this->budget <= 0) {
            return 0.0;
        }
        return ($this->boxOffice / $this->budget - 1) * 100;
    }

    public function getType(): string
    {
        return 'Film';
    }

    public function afficherDetails(): string
    {
        $details = parent::afficherDetails();
        $details .= sprintf(
            "\nBudget: %.2f\nBox Office: %.2f\nLangue originale: %s\nRentabilité: %.2f%%",
            $this->budget,
            $this->boxOffice,
            $this->langueOriginale,
            $this->calculerRentabilite()
        );

        return $details;
    }
}
