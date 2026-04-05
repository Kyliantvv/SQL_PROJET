-- Test 1 : Virement normal avec COMMIT
BEGIN;

UPDATE comptes SET solde = solde - 500 WHERE id = 1;
UPDATE comptes SET solde = solde + 500 WHERE id = 3;

-- Vérifier les soldes avant commit
SELECT id, numero_compte, solde FROM comptes WHERE id IN (1, 3);

COMMIT;

-- Vérifier les soldes après commit
SELECT id, numero_compte, solde FROM comptes WHERE id IN (1, 3);


-- Test 2 : Virement avec erreur et ROLLBACK
BEGIN;

UPDATE comptes SET solde = solde - 100 WHERE id = 1;
UPDATE comptes SET solde = solde + 100 WHERE id = 3;

-- Simuler une erreur : on rollback
ROLLBACK;

-- Vérifier que les soldes n'ont pas changé
SELECT id, numero_compte, solde FROM comptes WHERE id IN (1, 3);


-- Test 3 : Virement bloqué par contrainte solde négatif
BEGIN;

UPDATE comptes SET solde = solde - 999999 WHERE id = 7;

-- Cette ligne va échouer car solde ne peut pas être négatif
SELECT id, numero_compte, solde FROM comptes WHERE id = 7;

ROLLBACK;

-- Vérifier que le solde est intact
SELECT id, numero_compte, solde FROM comptes WHERE id = 7;
