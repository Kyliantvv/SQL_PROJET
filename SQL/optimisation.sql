-- Test 1 : EXPLAIN ANALYZE sans index sur client_id
DROP INDEX IF EXISTS idx_comptes_client_id;

EXPLAIN ANALYZE
SELECT * FROM comptes WHERE client_id = 1;

-- Recréer l'index
CREATE INDEX idx_comptes_client_id ON comptes(client_id);

-- Test 2 : EXPLAIN ANALYZE avec index sur client_id
EXPLAIN ANALYZE
SELECT * FROM comptes WHERE client_id = 1;

-- Test 3 : EXPLAIN ANALYZE sur transactions sans index de date
DROP INDEX IF EXISTS idx_transactions_date;

EXPLAIN ANALYZE
SELECT * FROM transactions WHERE date_transaction > '2026-01-01';

-- Recréer l'index
CREATE INDEX idx_transactions_date ON transactions(date_transaction);

-- Test 4 : EXPLAIN ANALYZE avec index de date
EXPLAIN ANALYZE
SELECT * FROM transactions WHERE date_transaction > '2026-01-01';

-- Test 5 : EXPLAIN ANALYZE jointure clients/comptes/transactions
EXPLAIN ANALYZE
SELECT c.nom, c.prenom, COUNT(t.id) AS nb_transactions
FROM clients c
JOIN comptes co ON co.client_id = c.id
JOIN transactions t ON t.compte_source_id = co.id
GROUP BY c.nom, c.prenom;
