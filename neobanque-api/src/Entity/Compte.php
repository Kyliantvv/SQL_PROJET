<?php

namespace App\Entity;

use ApiPlatform\Metadata\ApiFilter;
use ApiPlatform\Metadata\ApiResource;
use ApiPlatform\Metadata\Get;
use ApiPlatform\Metadata\GetCollection;
use ApiPlatform\Doctrine\Orm\Filter\OrderFilter;
use ApiPlatform\Doctrine\Orm\Filter\SearchFilter;
use App\Repository\CompteRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\Serializer\Annotation\Groups;

#[ORM\Entity(repositoryClass: CompteRepository::class)]
#[ORM\Table(name: 'comptes')]
#[ApiResource(
    operations: [
        new GetCollection(
            normalizationContext: ['groups' => ['compte:list']],
        ),
        new Get(
            normalizationContext: ['groups' => ['compte:read']],
        ),
    ],
    paginationEnabled: true,
    paginationItemsPerPage: 20,
)]
#[ApiFilter(SearchFilter::class, properties: ['statut' => 'exact', 'client' => 'exact'])]
#[ApiFilter(OrderFilter::class, properties: ['solde', 'dateOuverture'])]
class Compte
{
    #[ORM\Id]
    #[ORM\GeneratedValue(strategy: 'IDENTITY')]
    #[ORM\Column(name: 'id_compte', type: 'integer')]
    #[Groups(['compte:list', 'compte:read', 'client:read', 'transaction:read', 'virement:read'])]
    private ?int $id = null;

    #[ORM\ManyToOne(targetEntity: Client::class, inversedBy: 'comptes')]
    #[ORM\JoinColumn(name: 'id_client', referencedColumnName: 'id_client')]
    #[Groups(['compte:list', 'compte:read'])]
    private ?Client $client = null;

    #[ORM\ManyToOne(targetEntity: TypeCompte::class, inversedBy: 'comptes')]
    #[ORM\JoinColumn(name: 'id_type', referencedColumnName: 'id_type')]
    #[Groups(['compte:list', 'compte:read'])]
    private ?TypeCompte $typeCompte = null;

    #[ORM\Column(name: 'numero_compte', type: 'string', length: 34, unique: true)]
    #[Groups(['compte:list', 'compte:read', 'client:read', 'transaction:read', 'virement:read'])]
    private string $numeroCompte;

    #[ORM\Column(name: 'solde', type: 'decimal', precision: 15, scale: 2, nullable: true, options: ['default' => '0.00'])]
    #[Groups(['compte:list', 'compte:read', 'client:read'])]
    private ?string $solde = '0.00';

    #[ORM\Column(name: 'devise', type: 'string', length: 3, nullable: true, options: ['default' => 'EUR'])]
    #[Groups(['compte:list', 'compte:read'])]
    private ?string $devise = 'EUR';

    #[ORM\Column(name: 'statut', type: 'string', length: 20, nullable: true, options: ['default' => 'actif'])]
    #[Groups(['compte:list', 'compte:read'])]
    private ?string $statut = 'actif';

    #[ORM\Column(name: 'date_ouverture', type: 'datetime', nullable: true)]
    #[Groups(['compte:list', 'compte:read'])]
    private ?\DateTimeInterface $dateOuverture = null;

    #[ORM\Column(name: 'date_fermeture', type: 'datetime', nullable: true)]
    #[Groups(['compte:read'])]
    private ?\DateTimeInterface $dateFermeture = null;

    #[ORM\Column(name: 'plafond_decouvert', type: 'decimal', precision: 10, scale: 2, nullable: true, options: ['default' => '0.00'])]
    #[Groups(['compte:read'])]
    private ?string $plafondDecouvert = '0.00';

    #[ORM\OneToMany(mappedBy: 'compte', targetEntity: Transaction::class)]
    #[Groups(['compte:read'])]
    private Collection $transactions;

    public function __construct()
    {
        $this->transactions = new ArrayCollection();
    }

    public function getId(): ?int { return $this->id; }
    public function getClient(): ?Client { return $this->client; }
    public function setClient(?Client $client): static { $this->client = $client; return $this; }
    public function getTypeCompte(): ?TypeCompte { return $this->typeCompte; }
    public function setTypeCompte(?TypeCompte $typeCompte): static { $this->typeCompte = $typeCompte; return $this; }
    public function getNumeroCompte(): string { return $this->numeroCompte; }
    public function setNumeroCompte(string $numeroCompte): static { $this->numeroCompte = $numeroCompte; return $this; }
    public function getSolde(): ?string { return $this->solde; }
    public function setSolde(?string $solde): static { $this->solde = $solde; return $this; }
    public function getDevise(): ?string { return $this->devise; }
    public function setDevise(?string $devise): static { $this->devise = $devise; return $this; }
    public function getStatut(): ?string { return $this->statut; }
    public function setStatut(?string $statut): static { $this->statut = $statut; return $this; }
    public function getDateOuverture(): ?\DateTimeInterface { return $this->dateOuverture; }
    public function setDateOuverture(?\DateTimeInterface $dateOuverture): static { $this->dateOuverture = $dateOuverture; return $this; }
    public function getDateFermeture(): ?\DateTimeInterface { return $this->dateFermeture; }
    public function setDateFermeture(?\DateTimeInterface $dateFermeture): static { $this->dateFermeture = $dateFermeture; return $this; }
    public function getPlafondDecouvert(): ?string { return $this->plafondDecouvert; }
    public function setPlafondDecouvert(?string $plafondDecouvert): static { $this->plafondDecouvert = $plafondDecouvert; return $this; }
    public function getTransactions(): Collection { return $this->transactions; }
}
