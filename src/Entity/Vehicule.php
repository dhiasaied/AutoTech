<?php

namespace App\Entity;

use App\Repository\VehiculeRepository;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: VehiculeRepository::class)]
class Vehicule
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $marque = null;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $modele = null;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $immatriculation = null;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $statut = null;

    #[ORM\Column(nullable: true)]
    private ?int $kilometrage = null;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $carburant = null;

    #[ORM\Column(nullable: true)]
    private ?float $pressionPneus = null;

    #[ORM\Column(nullable: true)]
    private ?float $temperateurMoteur = null;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $loacalisation = null;

    #[ORM\Column(nullable: true)]
    private ?float $batterie = null;

    #[ORM\Column(nullable: true)]
    private ?bool $connectiviteBlutooth = null;

    #[ORM\Column(nullable: true)]
    private ?bool $connectiviteWifi = null;

    #[ORM\Column(nullable: true)]
    private ?bool $moteurConnecte = null;

    #[ORM\ManyToOne(inversedBy: 'vehicles')]
    private ?User $user = null;

    public function __construct()
    {
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getMarque(): ?string
    {
        return $this->marque;
    }

    public function setMarque(?string $marque): self
    {
        $this->marque = $marque;
        return $this;
    }

    public function getModele(): ?string
    {
        return $this->modele;
    }

    public function setModele(?string $modele): static
    {
        $this->modele = $modele;

        return $this;
    }

    public function getImmatriculation(): ?string
    {
        return $this->immatriculation;
    }

    public function setImmatriculation(?string $immatriculation): static
    {
        $this->immatriculation = $immatriculation;

        return $this;
    }

    public function getStatut(): ?string
    {
        return $this->statut;
    }

    public function setStatut(?string $statut): static
    {
        $this->statut = $statut;

        return $this;
    }

    public function getKilometrage(): ?int
    {
        return $this->kilometrage;
    }

    public function setKilometrage(?int $kilometrage): static
    {
        $this->kilometrage = $kilometrage;

        return $this;
    }

    public function getCarburant(): ?string
    {
        return $this->carburant;
    }

    public function setCarburant(?string $carburant): static
    {
        $this->carburant = $carburant;

        return $this;
    }

    public function getPressionPneus(): ?float
    {
        return $this->pressionPneus;
    }

    public function setPressionPneus(?float $pressionPneus): static
    {
        $this->pressionPneus = $pressionPneus;

        return $this;
    }

    public function getTemperateurMoteur(): ?float
    {
        return $this->temperateurMoteur;
    }

    public function setTemperateurMoteur(?float $temperateurMoteur): static
    {
        $this->temperateurMoteur = $temperateurMoteur;

        return $this;
    }

    public function getLoacalisation(): ?string
    {
        return $this->loacalisation;
    }

    public function setLoacalisation(?string $loacalisation): static
    {
        $this->loacalisation = $loacalisation;

        return $this;
    }

    public function getBatterie(): ?float
    {
        return $this->batterie;
    }

    public function setBatterie(?float $batterie): static
    {
        $this->batterie = $batterie;

        return $this;
    }

    public function isConnectiviteBlutooth(): ?bool
    {
        return $this->connectiviteBlutooth;
    }

    public function setConnectiviteBlutooth(?bool $connectiviteBlutooth): static
    {
        $this->connectiviteBlutooth = $connectiviteBlutooth;

        return $this;
    }

    public function isConnectiviteWifi(): ?bool
    {
        return $this->connectiviteWifi;
    }

    public function setConnectiviteWifi(?bool $connectiviteWifi): static
    {
        $this->connectiviteWifi = $connectiviteWifi;

        return $this;
    }

    public function isMoteurConnecte(): ?bool
    {
        return $this->moteurConnecte;
    }

    public function setMoteurConnecte(?bool $moteurConnecte): self
    {
        $this->moteurConnecte = $moteurConnecte;
        return $this;
    }

    public function getUser(): ?User
    {
        return $this->user;
    }

    public function setUser(?User $user): self
    {
        $this->user = $user;
        return $this;
    }
}
