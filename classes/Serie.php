<?php

declare(strict_types=1);
namespace classes;

use DateTime;

class Serie extends Video
{
    private int $nombreSaisons;
    private string $statut;
    /** @var Episode[] */
    private array $episodes;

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
        int $nombreSaisons,
        string $statut,
        array $episodes = []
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

        $this->setNombreSaisons($nombreSaisons);
        $this->setStatut($statut);
        $this->setEpisodes($episodes);
    }

    public function getNombreSaisons(): int
    {
        return $this->nombreSaisons;
    }

    public function setNombreSaisons(int $nombreSaisons): void
    {
        if ($nombreSaisons <= 0) {
            throw new \InvalidArgumentException('Nombre de saisons invalide.');
        }
        $this->nombreSaisons = $nombreSaisons;
    }

    public function getStatut(): string
    {
        return $this->statut;
    }

    public function setStatut(string $statut): void
    {
        $valid = ['En cours', 'Terminée', 'Annulée'];
        if (!in_array($statut, $valid, true)) {
            throw new \InvalidArgumentException('Statut invalide.');
        }
        $this->statut = $statut;
    }

    /** @return Episode[] */
    public function getEpisodes(): array
    {
        return $this->episodes;
    }

    /** @param Episode[] $episodes */
    public function setEpisodes(array $episodes): void
    {
        foreach ($episodes as $episode) {
            if (!($episode instanceof Episode)) {
                throw new \InvalidArgumentException('Episodes doit contenir des objets Episode.');
            }
        }
        $this->episodes = $episodes;
    }

    public function ajouterEpisode(Episode $episode): void
    {
        foreach ($this->episodes as $existed) {
            if ($existed->getNumero() === $episode->getNumero()) {
                return;
            }
        }
        $this->episodes[] = $episode;
    }

    public function supprimerEpisode(int $numero): bool
    {
        foreach ($this->episodes as $k => $episode) {
            if ($episode->getNumero() === $numero) {
                array_splice($this->episodes, $k, 1);
                return true;
            }
        }
        return false;
    }

    public function getNombreEpisodes(): int
    {
        return count($this->episodes);
    }

    public function getDureeTotale(): int
    {
        $total = 0;
        foreach ($this->episodes as $episode) {
            $total += $episode->getDuree();
        }
        return $total;
    }

    public function listerEpisodes(): string
    {
        if (count($this->episodes) === 0) {
            return 'Aucun épisode.';
        }
        $lines = [];
        foreach ($this->episodes as $episode) {
            $lines[] = $episode->afficherDetails();
        }
        return implode("\n", $lines);
    }

    public function getType(): string
    {
        return 'Serie';
    }

    public function afficherDetails(): string
    {
        $details = parent::afficherDetails();
        $details .= sprintf(
            "\nSaisons: %d\nStatut: %s\nEpisodes: %d\nDuree totale: %s",
            $this->nombreSaisons,
            $this->statut,
            $this->getNombreEpisodes(),
            (intdiv($this->getDureeTotale(), 60) > 0 ? intdiv($this->getDureeTotale(), 60) . 'h' . sprintf('%02d', $this->getDureeTotale() % 60) : $this->getDureeTotale() . 'min')
        );

        return $details;
    }
}
