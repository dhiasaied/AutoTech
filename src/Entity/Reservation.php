<?php
namespace App\Entity;

use App\Repository\ReservationRepository;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: ReservationRepository::class)]
class Reservation
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\ManyToOne(targetEntity: User::class, inversedBy: 'reservations')]
    #[ORM\JoinColumn(name: 'user_id', referencedColumnName: 'id', nullable: false)]
    private ?User $user = null;

    #[ORM\Column(length: 20)]
    private ?string $immatriculation = null;

    #[ORM\Column(length: 50)]
    private ?string $marque = null;

    #[ORM\Column(length: 50)]
    private ?string $modele = null;

    #[ORM\Column(length: 20, name: 'numero_serie')]
    private ?string $numeroSerie = null;

    #[ORM\Column(length: 50, name: 'type_vehicule')]
    private ?string $typeVehicule = null;

    #[ORM\Column(name: 'poids_vide')]
    private ?float $poidsVide = null;

    #[ORM\Column]
    private ?float $ptac = null;

    #[ORM\Column(type: 'datetime', name: 'date_mise_en_circulation')]
    private ?\DateTimeInterface $dateMiseEnCirculation = null;

    #[ORM\Column(length: 100, name: 'nom_prenom_proprietaire')]
    private ?string $nomPrenomProprietaire = null;

    #[ORM\Column(length: 255, name: 'adresse_proprietaire')]
    private ?string $adresseProprietaire = null;

    #[ORM\Column(type: 'datetime', name: 'date_emission')]
    private ?\DateTimeInterface $dateEmission = null;

    #[ORM\Column(name: 'duree_validite')]
    private ?int $dureeValidite = null;

    #[ORM\Column(length: 255, name: 'carte_grise_recto', nullable: true)]
    private ?string $carteGriseRecto = null;

    #[ORM\Column(length: 255, name: 'carte_grise_verso', nullable: true)]
    private ?string $carteGriseVerso = null;

    #[ORM\Column(type: 'datetime_immutable')]
    private ?\DateTimeInterface $createdAt = null;

    public function __construct()
    {
        $this->createdAt = new \DateTimeImmutable();
    }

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

    public function getImmatriculation(): ?string
    {
        return $this->immatriculation;
    }

    public function setImmatriculation(string $immatriculation): static
    {
        $this->immatriculation = $immatriculation;
        return $this;
    }

    public function getMarque(): ?string
    {
        return $this->marque;
    }

    public function setMarque(string $marque): static
    {
        $this->marque = $marque;
        return $this;
    }

    public function getModele(): ?string
    {
        return $this->modele;
    }

    public function setModele(string $modele): static
    {
        $this->modele = $modele;
        return $this;
    }

    public function getNumeroSerie(): ?string
    {
        return $this->numeroSerie;
    }

    public function setNumeroSerie(string $numeroSerie): static
    {
        $this->numeroSerie = $numeroSerie;
        return $this;
    }

    public function getTypeVehicule(): ?string
    {
        return $this->typeVehicule;
    }

    public function setTypeVehicule(string $typeVehicule): static
    {
        $this->typeVehicule = $typeVehicule;
        return $this;
    }

    public function getPoidsVide(): ?float
    {
        return $this->poidsVide;
    }

    public function setPoidsVide(float $poidsVide): static
    {
        $this->poidsVide = $poidsVide;
        return $this;
    }

    public function getPtac(): ?float
    {
        return $this->ptac;
    }

    public function setPtac(float $ptac): static
    {
        $this->ptac = $ptac;
        return $this;
    }

    public function getDateMiseEnCirculation(): ?\DateTimeInterface
    {
        return $this->dateMiseEnCirculation;
    }

    public function setDateMiseEnCirculation(\DateTimeInterface $dateMiseEnCirculation): static
    {
        $this->dateMiseEnCirculation = $dateMiseEnCirculation;
        return $this;
    }

    public function getNomPrenomProprietaire(): ?string
    {
        return $this->nomPrenomProprietaire;
    }

    public function setNomPrenomProprietaire(string $nomPrenomProprietaire): static
    {
        $this->nomPrenomProprietaire = $nomPrenomProprietaire;
        return $this;
    }

    public function getAdresseProprietaire(): ?string
    {
        return $this->adresseProprietaire;
    }

    public function setAdresseProprietaire(string $adresseProprietaire): static
    {
        $this->adresseProprietaire = $adresseProprietaire;
        return $this;
    }

    public function getDateEmission(): ?\DateTimeInterface
    {
        return $this->dateEmission;
    }

    public function setDateEmission(\DateTimeInterface $dateEmission): static
    {
        $this->dateEmission = $dateEmission;
        return $this;
    }

    public function getDureeValidite(): ?int
    {
        return $this->dureeValidite;
    }

    public function setDureeValidite(int $dureeValidite): static
    {
        $this->dureeValidite = $dureeValidite;
        return $this;
    }

    public function getCarteGriseRecto(): ?string
    {
        return $this->carteGriseRecto;
    }

    public function setCarteGriseRecto(?string $carteGriseRecto): static
    {
        $this->carteGriseRecto = $carteGriseRecto;
        return $this;
    }

    public function getCarteGriseVerso(): ?string
    {
        return $this->carteGriseVerso;
    }

    public function setCarteGriseVerso(?string $carteGriseVerso): static
    {
        $this->carteGriseVerso = $carteGriseVerso;
        return $this;
    }

    public function getCreatedAt(): ?\DateTimeInterface
    {
        return $this->createdAt;
    }

    public function setCreatedAt(\DateTimeInterface $createdAt): static
    {
        $this->createdAt = $createdAt;
        return $this;
    }
}
