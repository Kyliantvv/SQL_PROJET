<?php

namespace App\Dto;

use Symfony\Component\Validator\Constraints as Assert;

final class VirementInput
{
    #[Assert\NotNull]
    #[Assert\Positive]
    public int $idCompteSource;

    #[Assert\NotNull]
    #[Assert\Positive]
    public int $idCompteDestination;

    #[Assert\NotNull]
    #[Assert\Positive]
    public float $montant;

    public ?string $motif = null;
}
