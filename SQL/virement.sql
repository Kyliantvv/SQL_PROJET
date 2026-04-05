CREATE OR REPLACE PROCEDURE effectuer_virement(
  p_compte_source_id INT,
  p_compte_destination_id INT,
  p_montant NUMERIC,
  p_motif TEXT
)
LANGUAGE plpgsql
AS $proc$
DECLARE
  v_solde_source NUMERIC(15,2);
  v_transaction_id INT;
  v_reference VARCHAR(50);
BEGIN
  IF NOT EXISTS (SELECT 1 FROM comptes WHERE id = p_compte_source_id AND statut = 'actif') THEN
    RAISE EXCEPTION 'Compte source introuvable ou inactif';
  END IF;

  IF NOT EXISTS (SELECT 1 FROM comptes WHERE id = p_compte_destination_id AND statut = 'actif') THEN
    RAISE EXCEPTION 'Compte destination introuvable ou inactif';
  END IF;

  SELECT solde INTO v_solde_source
  FROM comptes
  WHERE id = p_compte_source_id;

  IF v_solde_source < p_montant THEN
    RAISE EXCEPTION 'Solde insuffisant : solde=%, montant demande=%', v_solde_source, p_montant;
  END IF;

  UPDATE comptes SET solde = solde - p_montant WHERE id = p_compte_source_id;
  UPDATE comptes SET solde = solde + p_montant WHERE id = p_compte_destination_id;

  INSERT INTO transactions (
    compte_source_id, compte_destination_id, type_transaction_id, montant, statut, libelle
  ) VALUES (
    p_compte_source_id, p_compte_destination_id, 1, p_montant, 'validee', p_motif
  ) RETURNING id INTO v_transaction_id;

  v_reference := 'VIR-' || TO_CHAR(NOW(), 'YYYY-MM-DD') || '-' || v_transaction_id;

  INSERT INTO virements (transaction_id, reference, motif)
  VALUES (v_transaction_id, v_reference, p_motif);

  INSERT INTO audit_logs (table_cible, operation, enregistrement_id, details, effectue_par)
  VALUES (
    'virements', 'INSERT', v_transaction_id,
    jsonb_build_object(
      'source', p_compte_source_id,
      'destination', p_compte_destination_id,
      'montant', p_montant,
      'motif', p_motif
    ),
    current_user
  );

  RAISE NOTICE 'Virement effectue avec succes : reference %', v_reference;

EXCEPTION
  WHEN OTHERS THEN
    RAISE EXCEPTION 'Erreur lors du virement : %', SQLERRM;
END;
$proc$;
