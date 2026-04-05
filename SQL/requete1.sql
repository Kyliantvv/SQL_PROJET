WITH volume_par_client AS (
  SELECT 
    c.id,
    c.nom,
    c.prenom,
    COUNT(t.id) AS nombre_transactions,
    SUM(t.montant) AS volume_total
  FROM clients c
  JOIN comptes co ON co.client_id = c.id
  JOIN transactions t ON t.compte_source_id = co.id
  WHERE t.statut = 'validee'
  GROUP BY c.id, c.nom, c.prenom
)
SELECT 
  nom,
  prenom,
  nombre_transactions,
  volume_total,
  RANK() OVER (ORDER BY volume_total DESC) AS classement
FROM volume_par_client
ORDER BY classement
LIMIT 10;
