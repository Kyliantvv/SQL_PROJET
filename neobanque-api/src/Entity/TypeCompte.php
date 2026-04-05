<?php

namespace App\Entity;

use ApiPlatform\Metadata\ApiResource;
use ApiPlatform\Metadata\Get;
use ApiPlatform\Metadata\GetCollection;
use App\Repository\TypeCompteRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\Serializer\Annotation\Groups;

#[ORM\Entity(repositoryClass: TypeCompteRepository::class)]
#[ORM\Table(name: 'types_compte')]
#[ApiResource(
    operations: [
        new GetCollection(),
        new Get(),
    ],
    normalizationContext: ['groups' => ['type_compte:read']],
)]
class TypeCompte
{
    #[ORM\Id]
    #[ORM\GeneratedValue(strategy: 'IDENTITY')]
    #[ORM\Column(name: 'id_type', type: 'integer')]
    #[Groups(['type_compte:read', 'compte:read'])]
    private ?int $id = null;

    #[ORM\Column(name: 'nom_type', type: 'string', length: 50)]
    #[Groups(['type_compte:read', 'compte:read'])]
    private string $nomType;

    #[ORM\Column(name: 'description', type: 'text', nullable: true)]
    #[Groups(['type_compte:read'])]
    private ?string $description = null;

    #[ORM\Column(name: 'taux_interet', type: 'decimal', precision: 5, scale: 2, nullable: true)]
    #[Groups(['type_compte:read', 'compte:read'])]
    private ?string $tauxInteret = null;

    #[ORM\OneToMany(mappedBy: 'typeCompte', targetEntity: Compte::class)]
    private Collection $comptes;

    public function __construct()
    {
        $this->comptes = new ArrayCollection();
    }

    public function getId(): ?int { return $this->id; }
    public function getNomType(): string { return $this->nomType; }
    public function setNomType(string $nomType): static { $this->nomType = $nomType; return $this; }
    public function getDescription(): ?string { return $this->description; }
    public function setDescription(?string $description): static { $this->description = $description; return $this; }
    public function getTauxInteret(): ?string { return $this->tauxInteret; }
    public function setTauxInteret(?string $tauxInteret): static { $this->tauxInteret = $tauxInteret; return $this; }
    public function getComptes(): Collection { return $this->comptes; }
}
