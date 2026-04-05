<?php

namespace App\Entity;

use ApiPlatform\Metadata\ApiResource;
use ApiPlatform\Metadata\Get;
use ApiPlatform\Metadata\GetCollection;
use ApiPlatform\Metadata\Post;
use App\Repository\VirementRepository;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\Serializer\Annotation\Groups;
use Symfony\Component\Validator\Constraints as Assert;

#[ORM\Entity(repositoryClass: VirementRepository::class)]
#[ORM\Table(name: 'virements')]
#[ApiResource(
    operations: [
        new GetCollection(
            normalizationContext: ['groups' => ['virement:list']],
        ),
        new Get(
            normalizationContext: ['groups' => ['virement:read']],
        ),
    ],
    paginationEnabled: true,
    paginationItemsPerPage: 20,
)]
class Virement
{
    #[ORM\Id]
    #[ORM\GeneratedValue(strategy: 'IDENTITY')]
    #[ORM\Column(name: 'id_virement', type: 'integer')]
    #[Groups(['virement:list', 'virement:read'])]
    private ?int $id = null;

    #[ORM\ManyToOne(targetEntity: Compte::class)]
    #[ORM\JoinColumn(name: 'id_compte_source', referencedColumnName: 'id_compte')]
    #[Groups(['virement:list', 'virement:read'])]
    private ?Compte $compteSource = null;

    #[ORM\ManyToOne(targetEntity: Compte::class)]
    #[ORM\JoinColumn(name: 'id_compte_destination', referencedColumnName: 'id_compte')]
    #[Groups(['virement:list', 'virement:read'])]
    private ?Compte $compteDestination = null;

    #[ORM\Column(name: 'montant', type: 'decimal', precision: 15, scale: 2)]
    #[Groups(['virement:list', 'virement:read'])]
    private string $montant;

    #[ORM\Column(name: 'devise', type: 'string', length: 3, nullable: true, options: ['default' => 'EUR'])]
    #[Groups(['virement:list', 'virement:read'])]
    private ?string $devise = 'EUR';

    #[ORM\Column(name: 'motif', type: 'text', nullable: true)]
    #[Groups(['virement:read'])]
    private ?string $motif = null;

    #[ORM\Column(name: 'reference', type: 'string', length: 50, nullable: true)]
    #[Groups(['virement:list', 'virement:read'])]
    private ?string $reference = null;

    #[ORM\Column(name: 'statut', type: 'string', length: 20, nullable: true, options: ['default' => 'en_attente'])]
    #[Groups(['virement:list', 'virement:read'])]
    private ?string $statut = 'en_attente';

    #[ORM\Column(name: 'date_creation', type: 'datetime', nullable: true)]
    #[Groups(['virement:list', 'virement:read'])]
    private ?\DateTimeInterface $dateCreation = null;

    #[ORM\Column(name: 'date_execution', type: 'datetime', nullable: true)]
    #[Groups(['virement:read'])]
    private ?\DateTimeInterface $dateExecution = null;

    #[ORM\ManyToOne(targetEntity: Transaction::class)]
    #[ORM\JoinColumn(name: 'id_transaction_debit', referencedColumnName: 'id_transaction', nullable: true)]
    #[Groups(['virement:read'])]
    private ?Transaction $transactionDebit = null;

    #[ORM\ManyToOne(targetEntity: Transaction::class)]
    #[ORM\JoinColumn(name: 'id_transaction_credit', referencedColumnName: 'id_transaction', nullable: true)]
    #[Groups(['virement:read'])]
    private ?Transaction $transactionCredit = null;

    public function getId(): ?int { return $this->id; }
    public function getCompteSource(): ?Compte { return $this->compteSource; }
    public function setCompteSource(?Compte $compteSource): static { $this->compteSource = $compteSource; return $this; }
    public function getCompteDestination(): ?Compte { return $this->compteDestination; }
    public function setCompteDestination(?Compte $compteDestination): static { $this->compteDestination = $compteDestination; return $this; }
    public function getMontant(): string { return $this->montant; }
    public function setMontant(string $montant): static { $this->montant = $montant; return $this; }
    public function getDevise(): ?string { return $this->devise; }
    public function setDevise(?string $devise): static { $this->devise = $devise; return $this; }
    public function getMotif(): ?string { return $this->motif; }
    public function setMotif(?string $motif): static { $this->motif = $motif; return $this; }
    public function getReference(): ?string { return $this->reference; }
    public function setReference(?string $reference): static { $this->reference = $reference; return $this; }
    public function getStatut(): ?string { return $this->statut; }
    public function setStatut(?string $statut): static { $this->statut = $statut; return $this; }
    public function getDateCreation(): ?\DateTimeInterface { return $this->dateCreation; }
    public function setDateCreation(?\DateTimeInterface $dateCreation): static { $this->dateCreation = $dateCreation; return $this; }
    public function getDateExecution(): ?\DateTimeInterface { return $this->dateExecution; }
    public function setDateExecution(?\DateTimeInterface $dateExecution): static { $this->dateExecution = $dateExecution; return $this; }
    public function getTransactionDebit(): ?Transaction { return $this->transactionDebit; }
    public function setTransactionDebit(?Transaction $transactionDebit): static { $this->transactionDebit = $transactionDebit; return $this; }
    public function getTransactionCredit(): ?Transaction { return $this->transactionCredit; }
    public function setTransactionCredit(?Transaction $transactionCredit): static { $this->transactionCredit = $transactionCredit; return $this; }
}
