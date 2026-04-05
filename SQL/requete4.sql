-- Classement des comptes par activité et solde moyen
WITH activite_comptes AS (
  SELECT
    co.id AS compte_id,
    co.numero_compte,
    c.nom,
    c.prenom,
    tc.libelle AS type_compte,
    co.solde,
    COUNT(t.id) AS nb_transactions,
    COALESCE(SUM(t.montant), 0) AS volume_total
  FROM comptes co
  JOIN clients c ON c.id = co.client_id
  JOIN types_compte tc ON tc.id = co.type_compte_id
  LEFT JOIN transactions t ON t.compte_source_id = co.id AND t.statut = 'validee'
  GROUP BY co.id, co.numero_compte, c.nom, c.prenom, tc.libelle, co.solde
)
SELECT
  numero_compte,
  nom,
  prenom,
  type_compte,
  solde,
  nb_transactions,
  volume_total,
  RANK() OVER (ORDER BY nb_transactions DESC) AS rang_activite,
  RANK() OVER (ORDER BY solde DESC) AS rang_solde
FROM activite_comptes
ORDER BY rang_activite;
