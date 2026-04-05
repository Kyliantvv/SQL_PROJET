<?php

namespace App\Entity;

use ApiPlatform\Metadata\ApiResource;
use ApiPlatform\Metadata\Get;
use ApiPlatform\Metadata\GetCollection;
use App\Repository\TypeTransactionRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\Serializer\Annotation\Groups;

#[ORM\Entity(repositoryClass: TypeTransactionRepository::class)]
#[ORM\Table(name: 'types_transaction')]
#[ApiResource(
    operations: [
        new GetCollection(),
        new Get(),
    ],
    normalizationContext: ['groups' => ['type_transaction:read']],
)]
class TypeTransaction
{
    #[ORM\Id]
    #[ORM\GeneratedValue(strategy: 'IDENTITY')]
    #[ORM\Column(name: 'id_type', type: 'integer')]
    #[Groups(['type_transaction:read', 'transaction:read'])]
    private ?int $id = null;

    #[ORM\Column(name: 'nom_type', type: 'string', length: 50)]
    #[Groups(['type_transaction:read', 'transaction:read'])]
    private string $nomType;

    #[ORM\Column(name: 'description', type: 'text', nullable: true)]
    #[Groups(['type_transaction:read'])]
    private ?string $description = null;

    #[ORM\Column(name: 'sens', type: 'string', length: 10, nullable: true)]
    #[Groups(['type_transaction:read', 'transaction:read'])]
    private ?string $sens = null;

    #[ORM\OneToMany(mappedBy: 'typeTransaction', targetEntity: Transaction::class)]
    private Collection $transactions;

    public function __construct()
    {
        $this->transactions = new ArrayCollection();
    }

    public function getId(): ?int { return $this->id; }
    public function getNomType(): string { return $this->nomType; }
    public function setNomType(string $nomType): static { $this->nomType = $nomType; return $this; }
    public function getDescription(): ?string { return $this->description; }
    public function setDescription(?string $description): static { $this->description = $description; return $this; }
    public function getSens(): ?string { return $this->sens; }
    public function setSens(?string $sens): static { $this->sens = $sens; return $this; }
    public function getTransactions(): Collection { return $this->transactions; }
}
