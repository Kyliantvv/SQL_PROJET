-- Détection de transactions suspectes
-- (montant élevé ou compte avec beaucoup de transactions en peu de temps)
WITH stats_comptes AS (
  SELECT
    co.id AS compte_id,
    c.nom,
    c.prenom,
    COUNT(t.id) AS nb_transactions,
    SUM(t.montant) AS total_depense,
    AVG(t.montant) AS moyenne_transaction,
    MAX(t.montant) AS transaction_max
  FROM clients c
  JOIN comptes co ON co.client_id = c.id
  JOIN transactions t ON t.compte_source_id = co.id
  WHERE t.statut = 'validee'
  GROUP BY co.id, c.nom, c.prenom
),
moyenne_globale AS (
  SELECT AVG(total_depense) AS moy_globale
  FROM stats_comptes
)
SELECT
  s.nom,
  s.prenom,
  s.nb_transactions,
  s.total_depense,
  s.transaction_max,
  ROUND(s.total_depense / m.moy_globale * 100, 2) AS pct_vs_moyenne,
  CASE
    WHEN s.transaction_max > 1000 THEN 'SUSPECT - Transaction elevee'
    WHEN s.nb_transactions > 5 THEN 'SUSPECT - Activite elevee'
    ELSE 'Normal'
  END AS statut_risque
FROM stats_comptes s, moyenne_globale m
ORDER BY s.total_depense DESC;
