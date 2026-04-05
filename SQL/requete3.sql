-- Evolution mensuelle des dépôts et virements
WITH evolution_mensuelle AS (
  SELECT
    DATE_TRUNC('month', t.date_transaction) AS mois,
    tt.libelle AS type_transaction,
    COUNT(t.id) AS nb_transactions,
    SUM(t.montant) AS volume_total,
    AVG(t.montant) AS montant_moyen
  FROM transactions t
  JOIN types_transaction tt ON tt.id = t.type_transaction_id
  WHERE t.statut = 'validee'
  GROUP BY DATE_TRUNC('month', t.date_transaction), tt.libelle
)
SELECT
  TO_CHAR(mois, 'YYYY-MM') AS mois,
  type_transaction,
  nb_transactions,
  volume_total,
  ROUND(montant_moyen, 2) AS montant_moyen,
  SUM(volume_total) OVER (
    PARTITION BY type_transaction 
    ORDER BY mois
  ) AS volume_cumule
FROM evolution_mensuelle
ORDER BY mois, type_transaction;
