-- Détection d'anomalies : variation brutale du comportement
WITH transactions_par_compte AS (
  SELECT
    co.id AS compte_id,
    c.nom,
    c.prenom,
    t.montant,
    t.date_transaction,
    LAG(t.montant) OVER (
      PARTITION BY co.id 
      ORDER BY t.date_transaction
    ) AS montant_precedent,
    AVG(t.montant) OVER (
      PARTITION BY co.id
    ) AS montant_moyen
  FROM comptes co
  JOIN clients c ON c.id = co.client_id
  JOIN transactions t ON t.compte_source_id = co.id
  WHERE t.statut = 'validee'
)
SELECT
  nom,
  prenom,
  montant,
  montant_precedent,
  ROUND(montant_moyen, 2) AS montant_moyen,
  CASE
    WHEN montant_precedent IS NULL THEN 'Premiere transaction'
    WHEN montant > montant_precedent * 2 THEN 'ANOMALIE - Hausse brutale'
    WHEN montant < montant_precedent * 0.5 THEN 'ANOMALIE - Baisse brutale'
    ELSE 'Normal'
  END AS diagnostic
FROM transactions_par_compte
ORDER BY nom, date_transaction;
