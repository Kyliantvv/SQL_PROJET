<?php

namespace App\Entity;

use ApiPlatform\Metadata\ApiResource;
use ApiPlatform\Metadata\Get;
use ApiPlatform\Metadata\GetCollection;
use App\Repository\CarteBancaireRepository;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\Serializer\Annotation\Groups;

#[ORM\Entity(repositoryClass: CarteBancaireRepository::class)]
#[ORM\Table(name: 'cartes_bancaires')]
#[ApiResource(
    operations: [
        new GetCollection(
            normalizationContext: ['groups' => ['carte:list']],
        ),
        new Get(
            normalizationContext: ['groups' => ['carte:read']],
        ),
    ],
    paginationEnabled: true,
    paginationItemsPerPage: 20,
)]
class CarteBancaire
{
    #[ORM\Id]
    #[ORM\GeneratedValue(strategy: 'IDENTITY')]
    #[ORM\Column(name: 'id_carte', type: 'integer')]
    #[Groups(['carte:list', 'carte:read'])]
    private ?int $id = null;

    #[ORM\ManyToOne(targetEntity: Compte::class)]
    #[ORM\JoinColumn(name: 'id_compte', referencedColumnName: 'id_compte')]
    #[Groups(['carte:list', 'carte:read'])]
    private ?Compte $compte = null;

    #[ORM\Column(name: 'numero_carte', type: 'string', length: 20)]
    #[Groups(['carte:list', 'carte:read'])]
    private string $numeroCarte;

    #[ORM\Column(name: 'type_carte', type: 'string', length: 20, nullable: true)]
    #[Groups(['carte:list', 'carte:read'])]
    private ?string $typeCarte = null;

    #[ORM\Column(name: 'date_expiration', type: 'date', nullable: true)]
    #[Groups(['carte:read'])]
    private ?\DateTimeInterface $dateExpiration = null;

    #[ORM\Column(name: 'statut', type: 'string', length: 20, nullable: true, options: ['default' => 'active'])]
    #[Groups(['carte:list', 'carte:read'])]
    private ?string $statut = 'active';

    #[ORM\Column(name: 'contactless', type: 'boolean', nullable: true, options: ['default' => true])]
    #[Groups(['carte:read'])]
    private ?bool $contactless = true;

    #[ORM\Column(name: 'paiement_internet', type: 'boolean', nullable: true, options: ['default' => true])]
    #[Groups(['carte:read'])]
    private ?bool $paiementInternet = true;

    #[ORM\Column(name: 'paiement_international', type: 'boolean', nullable: true, options: ['default' => false])]
    #[Groups(['carte:read'])]
    private ?bool $paiementInternational = false;

    #[ORM\Column(name: 'date_creation', type: 'datetime', nullable: true)]
    #[Groups(['carte:read'])]
    private ?\DateTimeInterface $dateCreation = null;

    public function getId(): ?int { return $this->id; }
    public function getCompte(): ?Compte { return $this->compte; }
    public function setCompte(?Compte $compte): static { $this->compte = $compte; return $this; }
    public function getNumeroCarte(): string { return $this->numeroCarte; }
    public function setNumeroCarte(string $numeroCarte): static { $this->numeroCarte = $numeroCarte; return $this; }
    public function getTypeCarte(): ?string { return $this->typeCarte; }
    public function setTypeCarte(?string $typeCarte): static { $this->typeCarte = $typeCarte; return $this; }
    public function getDateExpiration(): ?\DateTimeInterface { return $this->dateExpiration; }
    public function setDateExpiration(?\DateTimeInterface $dateExpiration): static { $this->dateExpiration = $dateExpiration; return $this; }
    public function getStatut(): ?string { return $this->statut; }
    public function setStatut(?string $statut): static { $this->statut = $statut; return $this; }
    public function isContactless(): ?bool { return $this->contactless; }
    public function setContactless(?bool $contactless): static { $this->contactless = $contactless; return $this; }
    public function isPaiementInternet(): ?bool { return $this->paiementInternet; }
    public function setPaiementInternet(?bool $paiementInternet): static { $this->paiementInternet = $paiementInternet; return $this; }
    public function isPaiementInternational(): ?bool { return $this->paiementInternational; }
    public function setPaiementInternational(?bool $paiementInternational): static { $this->paiementInternational = $paiementInternational; return $this; }
    public function getDateCreation(): ?\DateTimeInterface { return $this->dateCreation; }
    public function setDateCreation(?\DateTimeInterface $dateCreation): static { $this->dateCreation = $dateCreation; return $this; }
}
