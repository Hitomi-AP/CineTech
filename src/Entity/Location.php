<?php

namespace App\Entity;

use App\Repository\LocationRepository;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\Validator\Constraints as Assert;
use Symfony\Component\Validator\Context\ExecutionContextInterface;

#[ORM\Entity(repositoryClass: LocationRepository::class)]
class Location
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\ManyToOne(inversedBy: 'locations')]
    #[ORM\JoinColumn(nullable: false)]
    #[Assert\NotNull(message: 'Le client est obligatoire.')]
    private ?User $user = null;

    #[ORM\ManyToOne(inversedBy: 'locations')]
    #[ORM\JoinColumn(nullable: false)]
    #[Assert\NotNull(message: 'Le film est obligatoire.')]
    private ?Movie $Movie = null;

    #[ORM\Column(nullable: true)]
    #[Assert\NotNull(message: 'Le prix de location est obligatoire.')]
    #[Assert\Positive(message: 'Le prix de location doit être supérieur à 0.')]
    private ?float $price = null;

    #[ORM\Column]
    #[Assert\NotNull(message: 'La date de location est obligatoire.')]
    private ?\DateTimeImmutable $rentedAt = null;

    #[ORM\Column]
    #[Assert\GreaterThanOrEqual(propertyPath: 'rentedAt', message: 'Le retour ne peut pas précéder la location.')]
    private ?\DateTimeImmutable $returnedAt = null;

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getUser(): ?User
    {
        return $this->user;
    }

    public function setUser(?User $user): static
    {
        $this->user = $user;

        return $this;
    }

    public function getMovie(): ?Movie
    {
        return $this->Movie;
    }

    public function setMovie(?Movie $Movie): static
    {
        $this->Movie = $Movie;

        return $this;
    }

    public function getPrice(): ?float
    {
        return $this->price;
    }

    public function setPrice(?float $price): static
    {
        $this->price = $price;

        return $this;
    }

    public function getRentedAt(): ?\DateTimeImmutable
    {
        return $this->rentedAt;
    }

    public function setRentedAt(\DateTimeImmutable $rentedAt): static
    {
        $this->rentedAt = $rentedAt;

        return $this;
    }

    public function getReturnedAt(): ?\DateTimeImmutable
    {
        return $this->returnedAt;
    }

    public function setReturnedAt(\DateTimeImmutable $returnedAt): static
    {
        $this->returnedAt = $returnedAt;

        return $this;
    }
    #[Assert\Callback]
    public function validateAndComputePrice(ExecutionContextInterface $context): void
    {
        if ($this->rentedAt === null || $this->returnedAt === null) {
            return;
        }

        if ($this->returnedAt <= $this->rentedAt) {
            $context->buildViolation('Le retour ne peut pas précéder la location.')
                ->atPath('returnedAt')
                ->addViolation();

            return;
        }

        if ($this->id === null) {
            $days = $this->rentedAt->diff($this->returnedAt)->days;
            $this->price = $days * 0.85;
        }
    }
}
