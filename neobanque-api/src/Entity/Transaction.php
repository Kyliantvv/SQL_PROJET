<?php

namespace App\Entity;

use ApiPlatform\Metadata\ApiFilter;
use ApiPlatform\Metadata\ApiResource;
use ApiPlatform\Metadata\Get;
use ApiPlatform\Metadata\GetCollection;
use ApiPlatform\Doctrine\Orm\Filter\OrderFilter;
use ApiPlatform\Doctrine\Orm\Filter\SearchFilter;
use ApiPlatform\Doctrine\Orm\Filter\DateFilter;
use App\Repository\TransactionRepository;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\Serializer\Annotation\Groups;

#[ORM\Entity(repositoryClass: TransactionRepository::class)]
#[ORM\Table(name: 'transactions')]
#[ApiResource(
    operations: [
        new GetCollection(
            normalizationContext: ['groups' => ['transaction:list']],
        ),
        new Get(
            normalizationContext: ['groups' => ['transaction:read']],
        ),
    ],
    paginationEnabled: true,
    paginationItemsPerPage: 30,
)]
#[ApiFilter(SearchFilter::class, properties: ['compte' => 'exact', 'statut' => 'exact'])]
#[ApiFilter(OrderFilter::class, properties: ['montant', 'dateTransaction'])]
#[ApiFilter(DateFilter::class, properties: ['dateTransaction'])]
class Transaction
{
    #[ORM\Id]
    #[ORM\GeneratedValue(strategy: 'IDENTITY')]
    #[ORM\Column(name: 'id_transaction', type: 'integer')]
    #[Groups(['transaction:list', 'transaction:read', 'compte:read'])]
    private ?int $id = null;

    #[ORM\ManyToOne(targetEntity: Compte::class, inversedBy: 'transactions')]
    #[ORM\JoinColumn(name: 'id_compte', referencedColumnName: 'id_compte')]
    #[Groups(['transaction:list', 'transaction:read'])]
    private ?Compte $compte = null;

    #[ORM\ManyToOne(targetEntity: TypeTransaction::class, inversedBy: 'transactions')]
    #[ORM\JoinColumn(name: 'id_type', referencedColumnName: 'id_type')]
    #[Groups(['transaction:list', 'transaction:read'])]
    private ?TypeTransaction $typeTransaction = null;

    #[ORM\Column(name: 'montant', type: 'decimal', precision: 15, scale: 2)]
    #[Groups(['transaction:list', 'transaction:read', 'compte:read'])]
    private string $montant;

    #[ORM\Column(name: 'devise', type: 'string', length: 3, nullable: true, options: ['default' => 'EUR'])]
    #[Groups(['transaction:list', 'transaction:read'])]
    private ?string $devise = 'EUR';

    #[ORM\Column(name: 'date_transaction', type: 'datetime', nullable: true)]
    #[Groups(['transaction:list', 'transaction:read', 'compte:read'])]
    private ?\DateTimeInterface $dateTransaction = null;

    #[ORM\Column(name: 'description', type: 'text', nullable: true)]
    #[Groups(['transaction:read', 'compte:read'])]
    private ?string $description = null;

    #[ORM\Column(name: 'reference', type: 'string', length: 50, nullable: true)]
    #[Groups(['transaction:list', 'transaction:read'])]
    private ?string $reference = null;

    #[ORM\Column(name: 'solde_apres', type: 'decimal', precision: 15, scale: 2, nullable: true)]
    #[Groups(['transaction:read'])]
    private ?string $soldeApres = null;

    #[ORM\Column(name: 'statut', type: 'string', length: 20, nullable: true, options: ['default' => 'completee'])]
    #[Groups(['transaction:list', 'transaction:read'])]
    private ?string $statut = 'completee';

    #[ORM\Column(name: 'metadata', type: 'json', nullable: true)]
    #[Groups(['transaction:read'])]
    private ?array $metadata = null;

    public function getId(): ?int { return $this->id; }
    public function getCompte(): ?Compte { return $this->compte; }
    public function setCompte(?Compte $compte): static { $this->compte = $compte; return $this; }
    public function getTypeTransaction(): ?TypeTransaction { return $this->typeTransaction; }
    public function setTypeTransaction(?TypeTransaction $typeTransaction): static { $this->typeTransaction = $typeTransaction; return $this; }
    public function getMontant(): string { return $this->montant; }
    public function setMontant(string $montant): static { $this->montant = $montant; return $this; }
    public function getDevise(): ?string { return $this->devise; }
    public function setDevise(?string $devise): static { $this->devise = $devise; return $this; }
    public function getDateTransaction(): ?\DateTimeInterface { return $this->dateTransaction; }
    public function setDateTransaction(?\DateTimeInterface $dateTransaction): static { $this->dateTransaction = $dateTransaction; return $this; }
    public function getDescription(): ?string { return $this->description; }
    public function setDescription(?string $description): static { $this->description = $description; return $this; }
    public function getReference(): ?string { return $this->reference; }
    public function setReference(?string $reference): static { $this->reference = $reference; return $this; }
    public function getSoldeApres(): ?string { return $this->soldeApres; }
    public function setSoldeApres(?string $soldeApres): static { $this->soldeApres = $soldeApres; return $this; }
    public function getStatut(): ?string { return $this->statut; }
    public function setStatut(?string $statut): static { $this->statut = $statut; return $this; }
    public function getMetadata(): ?array { return $this->metadata; }
    public function setMetadata(?array $metadata): static { $this->metadata = $metadata; return $this; }
}
