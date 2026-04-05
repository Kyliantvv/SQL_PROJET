<?php

namespace App\Service;

use App\Dto\VirementInput;
use Doctrine\DBAL\Connection;

class VirementService
{
    public function __construct(private readonly Connection $connection)
    {
    }

    /**
     * Appelle la procédure stockée PostgreSQL effectuer_virement.
     *
     * La procédure doit avoir la signature :
     *   effectuer_virement(p_id_compte_source INT, p_id_compte_destination INT,
     *                       p_montant NUMERIC, p_motif TEXT)
     *
     * @return array{success: bool, message: string, id_virement?: int}
     */
    public function effectuer(VirementInput $input): array
    {
        try {
            $this->connection->executeStatement(
                'CALL effectuer_virement(:source, :destination, :montant, :motif)',
                [
                    'source'      => $input->idCompteSource,
                    'destination' => $input->idCompteDestination,
                    'montant'     => $input->montant,
                    'motif'       => $input->motif ?? '',
                ]
            );

            // Récupère le dernier virement créé entre ces deux comptes
            $row = $this->connection->fetchAssociative(
                'SELECT id_virement, reference, statut
                 FROM virements
                 WHERE id_compte_source = :source
                   AND id_compte_destination = :destination
                 ORDER BY date_creation DESC
                 LIMIT 1',
                [
                    'source'      => $input->idCompteSource,
                    'destination' => $input->idCompteDestination,
                ]
            );

            return [
                'success'     => true,
                'message'     => 'Virement effectué avec succès',
                'id_virement' => $row ? (int) $row['id_virement'] : null,
                'reference'   => $row ? $row['reference'] : null,
                'statut'      => $row ? $row['statut'] : null,
            ];
        } catch (\Throwable $e) {
            return [
                'success' => false,
                'message' => $e->getMessage(),
            ];
        }
    }
}
