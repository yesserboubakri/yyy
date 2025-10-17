<?php

namespace App\Entity;

use App\Repository\GardenYesserBoubakriRepository;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: GardenYesserBoubakriRepository::class)]
class GardenYesserBoubakri
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 255)]
    private ?string $Name = null;

    #[ORM\Column(length: 255)]
    private ?string $Location = null;

    #[ORM\Column]
    private ?bool $Status = null;

    #[ORM\Column(type: Types::DATE_MUTABLE)]
    private ?\DateTime $VisiteDate = null;

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getName(): ?string
    {
        return $this->Name;
    }

    public function setName(string $Name): static
    {
        $this->Name = $Name;

        return $this;
    }

    public function getLocation(): ?string
    {
        return $this->Location;
    }

    public function setLocation(string $Location): static
    {
        $this->Location = $Location;

        return $this;
    }

    public function isStatus(): ?bool
    {
        return $this->Status;
    }

    public function setStatus(bool $Status): static
    {
        $this->Status = $Status;

        return $this;
    }

    public function getVisiteDate(): ?\DateTime
    {
        return $this->VisiteDate;
    }

    public function setVisiteDate(\DateTime $VisiteDate): static
    {
        $this->VisiteDate = $VisiteDate;

        return $this;
    }
}
