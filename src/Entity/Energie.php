<?php

namespace App\Entity;

use App\Repository\EnergieRepository;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: EnergieRepository::class)]
class Energie
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(type: Types::DATETIME_MUTABLE, nullable: true)]
    private ?\DateTimeInterface $timestamp = null;

    #[ORM\Column(nullable: true)]
    private ?float $energyLevel = null;

    #[ORM\Column(nullable: true)]
    private ?float $energyConsumed = null;

    #[ORM\Column(nullable: true)]
    private ?float $energyRegenerated = null;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $chargingStatus = null;

    #[ORM\Column(nullable: true)]
    private ?float $remainingRange = null;

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getTimestamp(): ?\DateTimeInterface
    {
        return $this->timestamp;
    }

    public function setTimestamp(?\DateTimeInterface $timestamp): static
    {
        $this->timestamp = $timestamp;

        return $this;
    }

    public function getEnergyLevel(): ?float
    {
        return $this->energyLevel;
    }

    public function setEnergyLevel(?float $energyLevel): static
    {
        $this->energyLevel = $energyLevel;

        return $this;
    }

    public function getEnergyConsumed(): ?float
    {
        return $this->energyConsumed;
    }

    public function setEnergyConsumed(?float $energyConsumed): static
    {
        $this->energyConsumed = $energyConsumed;

        return $this;
    }

    public function getEnergyRegenerated(): ?float
    {
        return $this->energyRegenerated;
    }

    public function setEnergyRegenerated(?float $energyRegenerated): static
    {
        $this->energyRegenerated = $energyRegenerated;

        return $this;
    }

    public function getChargingStatus(): ?string
    {
        return $this->chargingStatus;
    }

    public function setChargingStatus(?string $chargingStatus): static
    {
        $this->chargingStatus = $chargingStatus;

        return $this;
    }

    public function getRemainingRange(): ?float
    {
        return $this->remainingRange;
    }

    public function setRemainingRange(?float $remainingRange): static
    {
        $this->remainingRange = $remainingRange;

        return $this;
    }
}
