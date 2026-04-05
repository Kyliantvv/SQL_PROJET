<?php

namespace App\Entity;

use ApiPlatform\Metadata\ApiResource;
use ApiPlatform\Metadata\Get;
use ApiPlatform\Metadata\GetCollection;
use App\Repository\ClientRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\Serializer\Annotation\Groups;

#[ORM\Entity(repositoryClass: ClientRepository::class)]
#[ORM\Table(name: 'clients')]
#[ApiResource(
    operations: [
        new GetCollection(
            normalizationContext: ['groups' => ['client:list']],
        ),
        new Get(
            normalizationContext: ['groups' => ['client:read']],
        ),
    ],
    paginationEnabled: true,
    paginationItemsPerPage: 20,
)]
class Client
{
    #[ORM\Id]
    #[ORM\GeneratedValue(strategy: 'IDENTITY')]
    #[ORM\Column(name: 'id_client', type: 'integer')]
    #[Groups(['client:list', 'client:read', 'compte:read'])]
    private ?int $id = null;

    #[ORM\Column(name: 'nom', type: 'string', length: 100)]
    #[Groups(['client:list', 'client:read', 'compte:read'])]
    private string $nom;

    #[ORM\Column(name: 'prenom', type: 'string', length: 100)]
    #[Groups(['client:list', 'client:read', 'compte:read'])]
    private string $prenom;

    #[ORM\Column(name: 'email', type: 'string', length: 150, unique: true)]
    #[Groups(['client:list', 'client:read'])]
    private string $email;

    #[ORM\Column(name: 'telephone', type: 'string', length: 20, nullable: true)]
    #[Groups(['client:read'])]
    private ?string $telephone = null;

    #[ORM\Column(name: 'adresse', type: 'text', nullable: true)]
    #[Groups(['client:read'])]
    private ?string $adresse = null;

    #[ORM\Column(name: 'date_naissance', type: 'date', nullable: true)]
    #[Groups(['client:read'])]
    private ?\DateTimeInterface $dateNaissance = null;

    #[ORM\Column(name: 'numero_identite', type: 'string', length: 50, nullable: true)]
    #[Groups(['client:read'])]
    private ?string $numeroIdentite = null;

    #[ORM\Column(name: 'statut', type: 'string', length: 20, nullable: true, options: ['default' => 'actif'])]
    #[Groups(['client:list', 'client:read'])]
    private ?string $statut = 'actif';

    #[ORM\Column(name: 'date_inscription', type: 'datetime', nullable: true)]
    #[Groups(['client:list', 'client:read'])]
    private ?\DateTimeInterface $dateInscription = null;

    #[ORM\OneToMany(mappedBy: 'client', targetEntity: Compte::class)]
    #[Groups(['client:read'])]
    private Collection $comptes;

    public function __construct()
    {
        $this->comptes = new ArrayCollection();
    }

    public function getId(): ?int { return $this->id; }
    public function getNom(): string { return $this->nom; }
    public function setNom(string $nom): static { $this->nom = $nom; return $this; }
    public function getPrenom(): string { return $this->prenom; }
    public function setPrenom(string $prenom): static { $this->prenom = $prenom; return $this; }
    public function getEmail(): string { return $this->email; }
    public function setEmail(string $email): static { $this->email = $email; return $this; }
    public function getTelephone(): ?string { return $this->telephone; }
    public function setTelephone(?string $telephone): static { $this->telephone = $telephone; return $this; }
    public function getAdresse(): ?string { return $this->adresse; }
    public function setAdresse(?string $adresse): static { $this->adresse = $adresse; return $this; }
    public function getDateNaissance(): ?\DateTimeInterface { return $this->dateNaissance; }
    public function setDateNaissance(?\DateTimeInterface $dateNaissance): static { $this->dateNaissance = $dateNaissance; return $this; }
    public function getNumeroIdentite(): ?string { return $this->numeroIdentite; }
    public function setNumeroIdentite(?string $numeroIdentite): static { $this->numeroIdentite = $numeroIdentite; return $this; }
    public function getStatut(): ?string { return $this->statut; }
    public function setStatut(?string $statut): static { $this->statut = $statut; return $this; }
    public function getDateInscription(): ?\DateTimeInterface { return $this->dateInscription; }
    public function setDateInscription(?\DateTimeInterface $dateInscription): static { $this->dateInscription = $dateInscription; return $this; }
    public function getComptes(): Collection { return $this->comptes; }
}
