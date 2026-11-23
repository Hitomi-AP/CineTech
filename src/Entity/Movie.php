<?php

namespace App\Entity;

use App\Repository\MovieRepository;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: MovieRepository::class)]
class Movie
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 255)]
    private ?string $Titre = null;

    #[ORM\Column(type: Types::TEXT, nullable: true)]
    private ?string $Synopsis = null;

    #[ORM\Column]
    private ?int $Durée = null;

    #[ORM\Column(type: Types::DATE_MUTABLE)]
    private ?\DateTime $Date_de_sortie = null;

    #[ORM\Column(type: Types::SMALLFLOAT, nullable: true)]
    private ?float $Note_presse = null;

    #[ORM\Column(type: Types::TEXT, nullable: true)]
    private ?string $Affiche = null;

    #[ORM\Column(length: 255)]
    private ?string $slug = null;

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getTitre(): ?string
    {
        return $this->Titre;
    }

    public function setTitre(string $Titre): static
    {
        $this->Titre = $Titre;

        return $this;
    }

    public function getSynopsis(): ?string
    {
        return $this->Synopsis;
    }

    public function setSynopsis(?string $Synopsis): static
    {
        $this->Synopsis = $Synopsis;

        return $this;
    }

    public function getDurée(): ?int
    {
        return $this->Durée;
    }

    public function setDurée(int $Durée): static
    {
        $this->Durée = $Durée;

        return $this;
    }

    public function getDateDeSortie(): ?\DateTime
    {
        return $this->Date_de_sortie;
    }

    public function setDateDeSortie(\DateTime $Date_de_sortie): static
    {
        $this->Date_de_sortie = $Date_de_sortie;

        return $this;
    }

    public function getNotePresse(): ?float
    {
        return $this->Note_presse;
    }

    public function setNotePresse(?float $Note_presse): static
    {
        $this->Note_presse = $Note_presse;

        return $this;
    }

    public function getAffiche(): ?string
    {
        return $this->Affiche;
    }

    public function setAffiche(?string $Affiche): static
    {
        $this->Affiche = $Affiche;

        return $this;
    }

    public function getSlug(): ?string
    {
        return $this->slug;
    }

    public function setSlug(string $slug): static
    {
        $this->slug = $slug;

        return $this;
    }
}
