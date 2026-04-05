<?php

namespace App\Entity;

use ApiPlatform\Metadata\ApiFilter;
use ApiPlatform\Metadata\ApiResource;
use ApiPlatform\Metadata\Get;
use ApiPlatform\Metadata\GetCollection;
use ApiPlatform\Doctrine\Orm\Filter\OrderFilter;
use ApiPlatform\Doctrine\Orm\Filter\SearchFilter;
use ApiPlatform\Doctrine\Orm\Filter\DateFilter;
use App\Repository\AuditLogRepository;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\Serializer\Annotation\Groups;

#[ORM\Entity(repositoryClass: AuditLogRepository::class)]
#[ORM\Table(name: 'audit_logs')]
#[ApiResource(
    operations: [
        new GetCollection(
            normalizationContext: ['groups' => ['audit:list']],
        ),
        new Get(
            normalizationContext: ['groups' => ['audit:read']],
        ),
    ],
    paginationEnabled: true,
    paginationItemsPerPage: 50,
)]
#[ApiFilter(SearchFilter::class, properties: ['action' => 'partial', 'tableAffectee' => 'exact'])]
#[ApiFilter(OrderFilter::class, properties: ['dateAction'])]
#[ApiFilter(DateFilter::class, properties: ['dateAction'])]
class AuditLog
{
    #[ORM\Id]
    #[ORM\GeneratedValue(strategy: 'IDENTITY')]
    #[ORM\Column(name: 'id_log', type: 'integer')]
    #[Groups(['audit:list', 'audit:read'])]
    private ?int $id = null;

    #[ORM\Column(name: 'table_affectee', type: 'string', length: 50)]
    #[Groups(['audit:list', 'audit:read'])]
    private string $tableAffectee;

    #[ORM\Column(name: 'id_enregistrement', type: 'integer', nullable: true)]
    #[Groups(['audit:list', 'audit:read'])]
    private ?int $idEnregistrement = null;

    #[ORM\Column(name: 'action', type: 'string', length: 10)]
    #[Groups(['audit:list', 'audit:read'])]
    private string $action;

    #[ORM\Column(name: 'anciennes_valeurs', type: 'json', nullable: true)]
    #[Groups(['audit:read'])]
    private ?array $anciennesValeurs = null;

    #[ORM\Column(name: 'nouvelles_valeurs', type: 'json', nullable: true)]
    #[Groups(['audit:read'])]
    private ?array $nouvellesValeurs = null;

    #[ORM\Column(name: 'date_action', type: 'datetime', nullable: true)]
    #[Groups(['audit:list', 'audit:read'])]
    private ?\DateTimeInterface $dateAction = null;

    #[ORM\Column(name: 'utilisateur_db', type: 'string', length: 100, nullable: true)]
    #[Groups(['audit:list', 'audit:read'])]
    private ?string $utilisateurDb = null;

    #[ORM\Column(name: 'adresse_ip', type: 'string', length: 45, nullable: true)]
    #[Groups(['audit:read'])]
    private ?string $adresseIp = null;

    public function getId(): ?int { return $this->id; }
    public function getTableAffectee(): string { return $this->tableAffectee; }
    public function setTableAffectee(string $tableAffectee): static { $this->tableAffectee = $tableAffectee; return $this; }
    public function getIdEnregistrement(): ?int { return $this->idEnregistrement; }
    public function setIdEnregistrement(?int $idEnregistrement): static { $this->idEnregistrement = $idEnregistrement; return $this; }
    public function getAction(): string { return $this->action; }
    public function setAction(string $action): static { $this->action = $action; return $this; }
    public function getAnciennesValeurs(): ?array { return $this->anciennesValeurs; }
    public function setAnciennesValeurs(?array $anciennesValeurs): static { $this->anciennesValeurs = $anciennesValeurs; return $this; }
    public function getNouvellesValeurs(): ?array { return $this->nouvellesValeurs; }
    public function setNouvellesValeurs(?array $nouvellesValeurs): static { $this->nouvellesValeurs = $nouvellesValeurs; return $this; }
    public function getDateAction(): ?\DateTimeInterface { return $this->dateAction; }
    public function setDateAction(?\DateTimeInterface $dateAction): static { $this->dateAction = $dateAction; return $this; }
    public function getUtilisateurDb(): ?string { return $this->utilisateurDb; }
    public function setUtilisateurDb(?string $utilisateurDb): static { $this->utilisateurDb = $utilisateurDb; return $this; }
    public function getAdresseIp(): ?string { return $this->adresseIp; }
    public function setAdresseIp(?string $adresseIp): static { $this->adresseIp = $adresseIp; return $this; }
}
