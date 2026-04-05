<?php

namespace App\Entity;

use ApiPlatform\Metadata\ApiResource;
use ApiPlatform\Metadata\Get;
use ApiPlatform\Metadata\GetCollection;
use App\Repository\LimiteTransactionRepository;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\Serializer\Annotation\Groups;

#[ORM\Entity(repositoryClass: LimiteTransactionRepository::class)]
#[ORM\Table(name: 'limites_transaction')]
#[ApiResource(
    operations: [
        new GetCollection(
            normalizationContext: ['groups' => ['limite:list']],
        ),
        new Get(
            normalizationContext: ['groups' => ['limite:read']],
        ),
    ],
    paginationEnabled: true,
    paginationItemsPerPage: 20,
)]
class LimiteTransaction
{
    #[ORM\Id]
    #[ORM\GeneratedValue(strategy: 'IDENTITY')]
    #[ORM\Column(name: 'id_limite', type: 'integer')]
    #[Groups(['limite:list', 'limite:read'])]
    private ?int $id = null;

    #[ORM\ManyToOne(targetEntity: Compte::class)]
    #[ORM\JoinColumn(name: 'id_compte', referencedColumnName: 'id_compte')]
    #[Groups(['limite:list', 'limite:read'])]
    private ?Compte $compte = null;

    #[ORM\ManyToOne(targetEntity: TypeTransaction::class)]
    #[ORM\JoinColumn(name: 'id_type_transaction', referencedColumnName: 'id_type', nullable: true)]
    #[Groups(['limite:list', 'limite:read'])]
    private ?TypeTransaction $typeTransaction = null;

    #[ORM\Column(name: 'montant_max_par_transaction', type: 'decimal', precision: 15, scale: 2, nullable: true)]
    #[Groups(['limite:list', 'limite:read'])]
    private ?string $montantMaxParTransaction = null;

    #[ORM\Column(name: 'montant_max_journalier', type: 'decimal', precision: 15, scale: 2, nullable: true)]
    #[Groups(['limite:read'])]
    private ?string $montantMaxJournalier = null;

    #[ORM\Column(name: 'montant_max_mensuel', type: 'decimal', precision: 15, scale: 2, nullable: true)]
    #[Groups(['limite:read'])]
    private ?string $montantMaxMensuel = null;

    #[ORM\Column(name: 'nombre_max_transactions_jour', type: 'integer', nullable: true)]
    #[Groups(['limite:read'])]
    private ?int $nombreMaxTransactionsJour = null;

    #[ORM\Column(name: 'actif', type: 'boolean', nullable: true, options: ['default' => true])]
    #[Groups(['limite:list', 'limite:read'])]
    private ?bool $actif = true;

    #[ORM\Column(name: 'date_debut', type: 'date', nullable: true)]
    #[Groups(['limite:read'])]
    private ?\DateTimeInterface $dateDebut = null;

    #[ORM\Column(name: 'date_fin', type: 'date', nullable: true)]
    #[Groups(['limite:read'])]
    private ?\DateTimeInterface $dateFin = null;

    public function getId(): ?int { return $this->id; }
    public function getCompte(): ?Compte { return $this->compte; }
    public function setCompte(?Compte $compte): static { $this->compte = $compte; return $this; }
    public function getTypeTransaction(): ?TypeTransaction { return $this->typeTransaction; }
    public function setTypeTransaction(?TypeTransaction $typeTransaction): static { $this->typeTransaction = $typeTransaction; return $this; }
    public function getMontantMaxParTransaction(): ?string { return $this->montantMaxParTransaction; }
    public function setMontantMaxParTransaction(?string $v): static { $this->montantMaxParTransaction = $v; return $this; }
    public function getMontantMaxJournalier(): ?string { return $this->montantMaxJournalier; }
    public function setMontantMaxJournalier(?string $v): static { $this->montantMaxJournalier = $v; return $this; }
    public function getMontantMaxMensuel(): ?string { return $this->montantMaxMensuel; }
    public function setMontantMaxMensuel(?string $v): static { $this->montantMaxMensuel = $v; return $this; }
    public function getNombreMaxTransactionsJour(): ?int { return $this->nombreMaxTransactionsJour; }
    public function setNombreMaxTransactionsJour(?int $v): static { $this->nombreMaxTransactionsJour = $v; return $this; }
    public function isActif(): ?bool { return $this->actif; }
    public function setActif(?bool $actif): static { $this->actif = $actif; return $this; }
    public function getDateDebut(): ?\DateTimeInterface { return $this->dateDebut; }
    public function setDateDebut(?\DateTimeInterface $v): static { $this->dateDebut = $v; return $this; }
    public function getDateFin(): ?\DateTimeInterface { return $this->dateFin; }
    public function setDateFin(?\DateTimeInterface $v): static { $this->dateFin = $v; return $this; }
}
