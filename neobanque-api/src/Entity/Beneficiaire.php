<?php

namespace App\Entity;

use ApiPlatform\Metadata\ApiResource;
use ApiPlatform\Metadata\Get;
use ApiPlatform\Metadata\GetCollection;
use App\Repository\BeneficiaireRepository;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\Serializer\Annotation\Groups;

#[ORM\Entity(repositoryClass: BeneficiaireRepository::class)]
#[ORM\Table(name: 'beneficiaires')]
#[ApiResource(
    operations: [
        new GetCollection(
            normalizationContext: ['groups' => ['beneficiaire:list']],
        ),
        new Get(
            normalizationContext: ['groups' => ['beneficiaire:read']],
        ),
    ],
    paginationEnabled: true,
    paginationItemsPerPage: 20,
)]
class Beneficiaire
{
    #[ORM\Id]
    #[ORM\GeneratedValue(strategy: 'IDENTITY')]
    #[ORM\Column(name: 'id_beneficiaire', type: 'integer')]
    #[Groups(['beneficiaire:list', 'beneficiaire:read'])]
    private ?int $id = null;

    #[ORM\ManyToOne(targetEntity: Client::class)]
    #[ORM\JoinColumn(name: 'id_client', referencedColumnName: 'id_client')]
    #[Groups(['beneficiaire:list', 'beneficiaire:read'])]
    private ?Client $client = null;

    #[ORM\Column(name: 'nom_beneficiaire', type: 'string', length: 200)]
    #[Groups(['beneficiaire:list', 'beneficiaire:read'])]
    private string $nomBeneficiaire;

    #[ORM\Column(name: 'iban', type: 'string', length: 34)]
    #[Groups(['beneficiaire:list', 'beneficiaire:read'])]
    private string $iban;

    #[ORM\Column(name: 'bic', type: 'string', length: 11, nullable: true)]
    #[Groups(['beneficiaire:read'])]
    private ?string $bic = null;

    #[ORM\Column(name: 'banque', type: 'string', length: 100, nullable: true)]
    #[Groups(['beneficiaire:read'])]
    private ?string $banque = null;

    #[ORM\Column(name: 'alias', type: 'string', length: 100, nullable: true)]
    #[Groups(['beneficiaire:list', 'beneficiaire:read'])]
    private ?string $alias = null;

    #[ORM\Column(name: 'statut', type: 'string', length: 20, nullable: true, options: ['default' => 'actif'])]
    #[Groups(['beneficiaire:list', 'beneficiaire:read'])]
    private ?string $statut = 'actif';

    #[ORM\Column(name: 'date_ajout', type: 'datetime', nullable: true)]
    #[Groups(['beneficiaire:read'])]
    private ?\DateTimeInterface $dateAjout = null;

    public function getId(): ?int { return $this->id; }
    public function getClient(): ?Client { return $this->client; }
    public function setClient(?Client $client): static { $this->client = $client; return $this; }
    public function getNomBeneficiaire(): string { return $this->nomBeneficiaire; }
    public function setNomBeneficiaire(string $nomBeneficiaire): static { $this->nomBeneficiaire = $nomBeneficiaire; return $this; }
    public function getIban(): string { return $this->iban; }
    public function setIban(string $iban): static { $this->iban = $iban; return $this; }
    public function getBic(): ?string { return $this->bic; }
    public function setBic(?string $bic): static { $this->bic = $bic; return $this; }
    public function getBanque(): ?string { return $this->banque; }
    public function setBanque(?string $banque): static { $this->banque = $banque; return $this; }
    public function getAlias(): ?string { return $this->alias; }
    public function setAlias(?string $alias): static { $this->alias = $alias; return $this; }
    public function getStatut(): ?string { return $this->statut; }
    public function setStatut(?string $statut): static { $this->statut = $statut; return $this; }
    public function getDateAjout(): ?\DateTimeInterface { return $this->dateAjout; }
    public function setDateAjout(?\DateTimeInterface $dateAjout): static { $this->dateAjout = $dateAjout; return $this; }
}
