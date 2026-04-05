--
-- PostgreSQL database dump
--

\restrict Tfdnnfv5BrwigixMAFDuKCQU73QEw7PAbmTBV0My2Fi2ckyEOC1bGMf19UiH86N

-- Dumped from database version 16.13 (Homebrew)
-- Dumped by pg_dump version 16.13 (Homebrew)

SET statement_timeout = 0;
SET lock_timeout = 0;
SET idle_in_transaction_session_timeout = 0;
SET client_encoding = 'UTF8';
SET standard_conforming_strings = on;
SELECT pg_catalog.set_config('search_path', '', false);
SET check_function_bodies = false;
SET xmloption = content;
SET client_min_messages = warning;
SET row_security = off;

--
-- Name: effectuer_virement(integer, integer, numeric, text); Type: PROCEDURE; Schema: public; Owner: kylian
--

CREATE PROCEDURE public.effectuer_virement(IN p_compte_source_id integer, IN p_compte_destination_id integer, IN p_montant numeric, IN p_motif text)
    LANGUAGE plpgsql
    AS $$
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
$$;


ALTER PROCEDURE public.effectuer_virement(IN p_compte_source_id integer, IN p_compte_destination_id integer, IN p_montant numeric, IN p_motif text) OWNER TO kylian;

SET default_tablespace = '';

SET default_table_access_method = heap;

--
-- Name: audit_logs; Type: TABLE; Schema: public; Owner: kylian
--

CREATE TABLE public.audit_logs (
    id integer NOT NULL,
    table_cible character varying(50) NOT NULL,
    operation character varying(10) NOT NULL,
    enregistrement_id integer NOT NULL,
    details jsonb,
    effectue_par character varying(100),
    date_operation timestamp without time zone DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT audit_logs_operation_check CHECK (((operation)::text = ANY ((ARRAY['INSERT'::character varying, 'UPDATE'::character varying, 'DELETE'::character varying])::text[])))
);


ALTER TABLE public.audit_logs OWNER TO kylian;

--
-- Name: audit_logs_id_seq; Type: SEQUENCE; Schema: public; Owner: kylian
--

CREATE SEQUENCE public.audit_logs_id_seq
    AS integer
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


ALTER SEQUENCE public.audit_logs_id_seq OWNER TO kylian;

--
-- Name: audit_logs_id_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: kylian
--

ALTER SEQUENCE public.audit_logs_id_seq OWNED BY public.audit_logs.id;


--
-- Name: beneficiaires; Type: TABLE; Schema: public; Owner: kylian
--

CREATE TABLE public.beneficiaires (
    id integer NOT NULL,
    client_id integer NOT NULL,
    nom character varying(100) NOT NULL,
    iban character varying(34) NOT NULL,
    date_ajout timestamp without time zone DEFAULT CURRENT_TIMESTAMP
);


ALTER TABLE public.beneficiaires OWNER TO kylian;

--
-- Name: beneficiaires_id_seq; Type: SEQUENCE; Schema: public; Owner: kylian
--

CREATE SEQUENCE public.beneficiaires_id_seq
    AS integer
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


ALTER SEQUENCE public.beneficiaires_id_seq OWNER TO kylian;

--
-- Name: beneficiaires_id_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: kylian
--

ALTER SEQUENCE public.beneficiaires_id_seq OWNED BY public.beneficiaires.id;


--
-- Name: cartes_bancaires; Type: TABLE; Schema: public; Owner: kylian
--

CREATE TABLE public.cartes_bancaires (
    id integer NOT NULL,
    compte_id integer NOT NULL,
    numero_masque character varying(20) NOT NULL,
    date_expiration date NOT NULL,
    statut character varying(20) DEFAULT 'active'::character varying,
    CONSTRAINT cartes_bancaires_statut_check CHECK (((statut)::text = ANY ((ARRAY['active'::character varying, 'bloquee'::character varying, 'expiree'::character varying])::text[])))
);


ALTER TABLE public.cartes_bancaires OWNER TO kylian;

--
-- Name: cartes_bancaires_id_seq; Type: SEQUENCE; Schema: public; Owner: kylian
--

CREATE SEQUENCE public.cartes_bancaires_id_seq
    AS integer
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


ALTER SEQUENCE public.cartes_bancaires_id_seq OWNER TO kylian;

--
-- Name: cartes_bancaires_id_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: kylian
--

ALTER SEQUENCE public.cartes_bancaires_id_seq OWNED BY public.cartes_bancaires.id;


--
-- Name: clients; Type: TABLE; Schema: public; Owner: kylian
--

CREATE TABLE public.clients (
    id integer NOT NULL,
    nom character varying(100) NOT NULL,
    prenom character varying(100) NOT NULL,
    email character varying(255) NOT NULL,
    telephone character varying(20),
    date_naissance date NOT NULL,
    date_inscription timestamp without time zone DEFAULT CURRENT_TIMESTAMP
);


ALTER TABLE public.clients OWNER TO kylian;

--
-- Name: clients_id_seq; Type: SEQUENCE; Schema: public; Owner: kylian
--

CREATE SEQUENCE public.clients_id_seq
    AS integer
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


ALTER SEQUENCE public.clients_id_seq OWNER TO kylian;

--
-- Name: clients_id_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: kylian
--

ALTER SEQUENCE public.clients_id_seq OWNED BY public.clients.id;


--
-- Name: comptes; Type: TABLE; Schema: public; Owner: kylian
--

CREATE TABLE public.comptes (
    id integer NOT NULL,
    client_id integer NOT NULL,
    type_compte_id integer NOT NULL,
    numero_compte character varying(34) NOT NULL,
    solde numeric(15,2) DEFAULT 0,
    devise character varying(3) DEFAULT 'EUR'::character varying,
    statut character varying(20) DEFAULT 'actif'::character varying,
    date_ouverture timestamp without time zone DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT comptes_solde_check CHECK ((solde >= (0)::numeric)),
    CONSTRAINT comptes_statut_check CHECK (((statut)::text = ANY ((ARRAY['actif'::character varying, 'bloque'::character varying, 'ferme'::character varying])::text[])))
);


ALTER TABLE public.comptes OWNER TO kylian;

--
-- Name: comptes_id_seq; Type: SEQUENCE; Schema: public; Owner: kylian
--

CREATE SEQUENCE public.comptes_id_seq
    AS integer
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


ALTER SEQUENCE public.comptes_id_seq OWNER TO kylian;

--
-- Name: comptes_id_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: kylian
--

ALTER SEQUENCE public.comptes_id_seq OWNED BY public.comptes.id;


--
-- Name: limites_transaction; Type: TABLE; Schema: public; Owner: kylian
--

CREATE TABLE public.limites_transaction (
    id integer NOT NULL,
    compte_id integer NOT NULL,
    type_transaction_id integer NOT NULL,
    montant_max numeric(15,2) NOT NULL,
    periode character varying(20) DEFAULT 'journalier'::character varying,
    CONSTRAINT limites_transaction_montant_max_check CHECK ((montant_max > (0)::numeric)),
    CONSTRAINT limites_transaction_periode_check CHECK (((periode)::text = ANY ((ARRAY['journalier'::character varying, 'mensuel'::character varying])::text[])))
);


ALTER TABLE public.limites_transaction OWNER TO kylian;

--
-- Name: limites_transaction_id_seq; Type: SEQUENCE; Schema: public; Owner: kylian
--

CREATE SEQUENCE public.limites_transaction_id_seq
    AS integer
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


ALTER SEQUENCE public.limites_transaction_id_seq OWNER TO kylian;

--
-- Name: limites_transaction_id_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: kylian
--

ALTER SEQUENCE public.limites_transaction_id_seq OWNED BY public.limites_transaction.id;


--
-- Name: transactions; Type: TABLE; Schema: public; Owner: kylian
--

CREATE TABLE public.transactions (
    id integer NOT NULL,
    compte_source_id integer,
    compte_destination_id integer,
    type_transaction_id integer NOT NULL,
    montant numeric(15,2) NOT NULL,
    devise character varying(3) DEFAULT 'EUR'::character varying,
    statut character varying(20) DEFAULT 'en_attente'::character varying,
    libelle character varying(255),
    date_transaction timestamp without time zone DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT transactions_montant_check CHECK ((montant > (0)::numeric)),
    CONSTRAINT transactions_statut_check CHECK (((statut)::text = ANY ((ARRAY['en_attente'::character varying, 'validee'::character varying, 'rejetee'::character varying])::text[])))
);


ALTER TABLE public.transactions OWNER TO kylian;

--
-- Name: transactions_id_seq; Type: SEQUENCE; Schema: public; Owner: kylian
--

CREATE SEQUENCE public.transactions_id_seq
    AS integer
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


ALTER SEQUENCE public.transactions_id_seq OWNER TO kylian;

--
-- Name: transactions_id_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: kylian
--

ALTER SEQUENCE public.transactions_id_seq OWNED BY public.transactions.id;


--
-- Name: types_compte; Type: TABLE; Schema: public; Owner: kylian
--

CREATE TABLE public.types_compte (
    id integer NOT NULL,
    libelle character varying(50) NOT NULL
);


ALTER TABLE public.types_compte OWNER TO kylian;

--
-- Name: types_compte_id_seq; Type: SEQUENCE; Schema: public; Owner: kylian
--

CREATE SEQUENCE public.types_compte_id_seq
    AS integer
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


ALTER SEQUENCE public.types_compte_id_seq OWNER TO kylian;

--
-- Name: types_compte_id_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: kylian
--

ALTER SEQUENCE public.types_compte_id_seq OWNED BY public.types_compte.id;


--
-- Name: types_transaction; Type: TABLE; Schema: public; Owner: kylian
--

CREATE TABLE public.types_transaction (
    id integer NOT NULL,
    libelle character varying(50) NOT NULL
);


ALTER TABLE public.types_transaction OWNER TO kylian;

--
-- Name: types_transaction_id_seq; Type: SEQUENCE; Schema: public; Owner: kylian
--

CREATE SEQUENCE public.types_transaction_id_seq
    AS integer
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


ALTER SEQUENCE public.types_transaction_id_seq OWNER TO kylian;

--
-- Name: types_transaction_id_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: kylian
--

ALTER SEQUENCE public.types_transaction_id_seq OWNED BY public.types_transaction.id;


--
-- Name: virements; Type: TABLE; Schema: public; Owner: kylian
--

CREATE TABLE public.virements (
    id integer NOT NULL,
    transaction_id integer NOT NULL,
    reference character varying(50) NOT NULL,
    motif character varying(255)
);


ALTER TABLE public.virements OWNER TO kylian;

--
-- Name: virements_id_seq; Type: SEQUENCE; Schema: public; Owner: kylian
--

CREATE SEQUENCE public.virements_id_seq
    AS integer
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


ALTER SEQUENCE public.virements_id_seq OWNER TO kylian;

--
-- Name: virements_id_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: kylian
--

ALTER SEQUENCE public.virements_id_seq OWNED BY public.virements.id;


--
-- Name: audit_logs id; Type: DEFAULT; Schema: public; Owner: kylian
--

ALTER TABLE ONLY public.audit_logs ALTER COLUMN id SET DEFAULT nextval('public.audit_logs_id_seq'::regclass);


--
-- Name: beneficiaires id; Type: DEFAULT; Schema: public; Owner: kylian
--

ALTER TABLE ONLY public.beneficiaires ALTER COLUMN id SET DEFAULT nextval('public.beneficiaires_id_seq'::regclass);


--
-- Name: cartes_bancaires id; Type: DEFAULT; Schema: public; Owner: kylian
--

ALTER TABLE ONLY public.cartes_bancaires ALTER COLUMN id SET DEFAULT nextval('public.cartes_bancaires_id_seq'::regclass);


--
-- Name: clients id; Type: DEFAULT; Schema: public; Owner: kylian
--

ALTER TABLE ONLY public.clients ALTER COLUMN id SET DEFAULT nextval('public.clients_id_seq'::regclass);


--
-- Name: comptes id; Type: DEFAULT; Schema: public; Owner: kylian
--

ALTER TABLE ONLY public.comptes ALTER COLUMN id SET DEFAULT nextval('public.comptes_id_seq'::regclass);


--
-- Name: limites_transaction id; Type: DEFAULT; Schema: public; Owner: kylian
--

ALTER TABLE ONLY public.limites_transaction ALTER COLUMN id SET DEFAULT nextval('public.limites_transaction_id_seq'::regclass);


--
-- Name: transactions id; Type: DEFAULT; Schema: public; Owner: kylian
--

ALTER TABLE ONLY public.transactions ALTER COLUMN id SET DEFAULT nextval('public.transactions_id_seq'::regclass);


--
-- Name: types_compte id; Type: DEFAULT; Schema: public; Owner: kylian
--

ALTER TABLE ONLY public.types_compte ALTER COLUMN id SET DEFAULT nextval('public.types_compte_id_seq'::regclass);


--
-- Name: types_transaction id; Type: DEFAULT; Schema: public; Owner: kylian
--

ALTER TABLE ONLY public.types_transaction ALTER COLUMN id SET DEFAULT nextval('public.types_transaction_id_seq'::regclass);


--
-- Name: virements id; Type: DEFAULT; Schema: public; Owner: kylian
--

ALTER TABLE ONLY public.virements ALTER COLUMN id SET DEFAULT nextval('public.virements_id_seq'::regclass);


--
-- Data for Name: audit_logs; Type: TABLE DATA; Schema: public; Owner: kylian
--

COPY public.audit_logs (id, table_cible, operation, enregistrement_id, details, effectue_par, date_operation) FROM stdin;
1	virements	INSERT	21	{"motif": "Test virement normal", "source": 1, "montant": 200.00, "destination": 3}	kylian	2026-04-04 00:40:01.782096
\.


--
-- Data for Name: beneficiaires; Type: TABLE DATA; Schema: public; Owner: kylian
--

COPY public.beneficiaires (id, client_id, nom, iban, date_ajout) FROM stdin;
1	1	Bob Martin	FR7612345600000003	2026-04-04 00:39:40.773207
2	1	Claire Bernard	FR7612345600000004	2026-04-04 00:39:40.773207
3	2	Alice Dupont	FR7612345600000001	2026-04-04 00:39:40.773207
4	4	Emma Durand	FR7612345600000007	2026-04-04 00:39:40.773207
5	1	Bob Martin	FR7612345600000003	2026-04-04 00:39:43.381371
6	1	Claire Bernard	FR7612345600000004	2026-04-04 00:39:43.381371
7	2	Alice Dupont	FR7612345600000001	2026-04-04 00:39:43.381371
8	4	Emma Durand	FR7612345600000007	2026-04-04 00:39:43.381371
\.


--
-- Data for Name: cartes_bancaires; Type: TABLE DATA; Schema: public; Owner: kylian
--

COPY public.cartes_bancaires (id, compte_id, numero_masque, date_expiration, statut) FROM stdin;
1	1	**** **** **** 1234	2026-12-31	active
2	3	**** **** **** 5678	2025-06-30	active
3	5	**** **** **** 9012	2027-03-31	active
4	7	**** **** **** 3456	2024-01-31	expiree
5	1	**** **** **** 1234	2026-12-31	active
6	3	**** **** **** 5678	2025-06-30	active
7	5	**** **** **** 9012	2027-03-31	active
8	7	**** **** **** 3456	2024-01-31	expiree
\.


--
-- Data for Name: clients; Type: TABLE DATA; Schema: public; Owner: kylian
--

COPY public.clients (id, nom, prenom, email, telephone, date_naissance, date_inscription) FROM stdin;
1	Dupont	Alice	alice@email.com	0601010101	1990-03-15	2026-04-04 00:39:40.765137
2	Martin	Bob	bob@email.com	0602020202	1985-07-22	2026-04-04 00:39:40.765137
3	Bernard	Claire	claire@email.com	0603030303	1992-11-08	2026-04-04 00:39:40.765137
4	Petit	David	david@email.com	0604040404	1988-01-30	2026-04-04 00:39:40.765137
5	Durand	Emma	emma@email.com	0605050505	1995-06-12	2026-04-04 00:39:40.765137
\.


--
-- Data for Name: comptes; Type: TABLE DATA; Schema: public; Owner: kylian
--

COPY public.comptes (id, client_id, type_compte_id, numero_compte, solde, devise, statut, date_ouverture) FROM stdin;
2	1	2	FR7612345600000002	12000.00	EUR	actif	2026-04-04 00:39:40.7671
4	3	1	FR7612345600000004	800.00	EUR	actif	2026-04-04 00:39:40.7671
5	4	1	FR7612345600000005	15000.00	EUR	actif	2026-04-04 00:39:40.7671
6	4	3	FR7612345600000006	45000.00	EUR	actif	2026-04-04 00:39:40.7671
7	5	1	FR7612345600000007	200.00	EUR	actif	2026-04-04 00:39:40.7671
1	1	1	FR7612345600000001	3300.00	EUR	actif	2026-04-04 00:39:40.7671
3	2	1	FR7612345600000003	4900.00	EUR	actif	2026-04-04 00:39:40.7671
\.


--
-- Data for Name: limites_transaction; Type: TABLE DATA; Schema: public; Owner: kylian
--

COPY public.limites_transaction (id, compte_id, type_transaction_id, montant_max, periode) FROM stdin;
\.


--
-- Data for Name: transactions; Type: TABLE DATA; Schema: public; Owner: kylian
--

COPY public.transactions (id, compte_source_id, compte_destination_id, type_transaction_id, montant, devise, statut, libelle, date_transaction) FROM stdin;
1	1	3	1	500.00	EUR	validee	Loyer mars	2026-04-04 00:39:40.769237
2	3	1	1	200.00	EUR	validee	Remboursement	2026-04-04 00:39:40.769237
3	5	1	1	1000.00	EUR	validee	Virement ami	2026-04-04 00:39:40.769237
4	1	4	1	150.00	EUR	validee	Cadeau	2026-04-04 00:39:40.769237
5	6	3	1	2000.00	EUR	validee	Facture fournisseur	2026-04-04 00:39:40.769237
6	4	7	1	300.00	EUR	validee	Aide loyer	2026-04-04 00:39:40.769237
7	7	3	1	50.00	EUR	rejetee	Solde insuffisant	2026-04-04 00:39:40.769237
8	2	5	1	800.00	EUR	validee	Investissement	2026-04-04 00:39:40.769237
9	5	2	1	500.00	EUR	validee	Epargne	2026-04-04 00:39:40.769237
10	1	3	1	250.00	EUR	validee	Courses	2026-04-04 00:39:40.769237
11	1	3	1	500.00	EUR	validee	Loyer mars	2026-04-04 00:39:43.379727
12	3	1	1	200.00	EUR	validee	Remboursement	2026-04-04 00:39:43.379727
13	5	1	1	1000.00	EUR	validee	Virement ami	2026-04-04 00:39:43.379727
14	1	4	1	150.00	EUR	validee	Cadeau	2026-04-04 00:39:43.379727
15	6	3	1	2000.00	EUR	validee	Facture fournisseur	2026-04-04 00:39:43.379727
16	4	7	1	300.00	EUR	validee	Aide loyer	2026-04-04 00:39:43.379727
17	7	3	1	50.00	EUR	rejetee	Solde insuffisant	2026-04-04 00:39:43.379727
18	2	5	1	800.00	EUR	validee	Investissement	2026-04-04 00:39:43.379727
19	5	2	1	500.00	EUR	validee	Epargne	2026-04-04 00:39:43.379727
20	1	3	1	250.00	EUR	validee	Courses	2026-04-04 00:39:43.379727
21	1	3	1	200.00	EUR	validee	Test virement normal	2026-04-04 00:40:01.782096
\.


--
-- Data for Name: types_compte; Type: TABLE DATA; Schema: public; Owner: kylian
--

COPY public.types_compte (id, libelle) FROM stdin;
1	courant
2	epargne
3	professionnel
4	courant
5	epargne
6	professionnel
7	courant
8	epargne
9	professionnel
\.


--
-- Data for Name: types_transaction; Type: TABLE DATA; Schema: public; Owner: kylian
--

COPY public.types_transaction (id, libelle) FROM stdin;
1	virement
2	depot
3	retrait
4	prelevement
5	virement
6	depot
7	retrait
8	prelevement
9	virement
10	depot
11	retrait
12	prelevement
\.


--
-- Data for Name: virements; Type: TABLE DATA; Schema: public; Owner: kylian
--

COPY public.virements (id, transaction_id, reference, motif) FROM stdin;
1	1	VIR-2024-001	Loyer mars
2	2	VIR-2024-002	Remboursement
3	3	VIR-2024-003	Virement ami
4	4	VIR-2024-004	Cadeau
5	5	VIR-2024-005	Facture fournisseur
7	21	VIR-2026-04-04-21	Test virement normal
\.


--
-- Name: audit_logs_id_seq; Type: SEQUENCE SET; Schema: public; Owner: kylian
--

SELECT pg_catalog.setval('public.audit_logs_id_seq', 1, true);


--
-- Name: beneficiaires_id_seq; Type: SEQUENCE SET; Schema: public; Owner: kylian
--

SELECT pg_catalog.setval('public.beneficiaires_id_seq', 8, true);


--
-- Name: cartes_bancaires_id_seq; Type: SEQUENCE SET; Schema: public; Owner: kylian
--

SELECT pg_catalog.setval('public.cartes_bancaires_id_seq', 8, true);


--
-- Name: clients_id_seq; Type: SEQUENCE SET; Schema: public; Owner: kylian
--

SELECT pg_catalog.setval('public.clients_id_seq', 6, true);


--
-- Name: comptes_id_seq; Type: SEQUENCE SET; Schema: public; Owner: kylian
--

SELECT pg_catalog.setval('public.comptes_id_seq', 8, true);


--
-- Name: limites_transaction_id_seq; Type: SEQUENCE SET; Schema: public; Owner: kylian
--

SELECT pg_catalog.setval('public.limites_transaction_id_seq', 1, false);


--
-- Name: transactions_id_seq; Type: SEQUENCE SET; Schema: public; Owner: kylian
--

SELECT pg_catalog.setval('public.transactions_id_seq', 21, true);


--
-- Name: types_compte_id_seq; Type: SEQUENCE SET; Schema: public; Owner: kylian
--

SELECT pg_catalog.setval('public.types_compte_id_seq', 9, true);


--
-- Name: types_transaction_id_seq; Type: SEQUENCE SET; Schema: public; Owner: kylian
--

SELECT pg_catalog.setval('public.types_transaction_id_seq', 12, true);


--
-- Name: virements_id_seq; Type: SEQUENCE SET; Schema: public; Owner: kylian
--

SELECT pg_catalog.setval('public.virements_id_seq', 7, true);


--
-- Name: audit_logs audit_logs_pkey; Type: CONSTRAINT; Schema: public; Owner: kylian
--

ALTER TABLE ONLY public.audit_logs
    ADD CONSTRAINT audit_logs_pkey PRIMARY KEY (id);


--
-- Name: beneficiaires beneficiaires_pkey; Type: CONSTRAINT; Schema: public; Owner: kylian
--

ALTER TABLE ONLY public.beneficiaires
    ADD CONSTRAINT beneficiaires_pkey PRIMARY KEY (id);


--
-- Name: cartes_bancaires cartes_bancaires_pkey; Type: CONSTRAINT; Schema: public; Owner: kylian
--

ALTER TABLE ONLY public.cartes_bancaires
    ADD CONSTRAINT cartes_bancaires_pkey PRIMARY KEY (id);


--
-- Name: clients clients_email_key; Type: CONSTRAINT; Schema: public; Owner: kylian
--

ALTER TABLE ONLY public.clients
    ADD CONSTRAINT clients_email_key UNIQUE (email);


--
-- Name: clients clients_pkey; Type: CONSTRAINT; Schema: public; Owner: kylian
--

ALTER TABLE ONLY public.clients
    ADD CONSTRAINT clients_pkey PRIMARY KEY (id);


--
-- Name: comptes comptes_numero_compte_key; Type: CONSTRAINT; Schema: public; Owner: kylian
--

ALTER TABLE ONLY public.comptes
    ADD CONSTRAINT comptes_numero_compte_key UNIQUE (numero_compte);


--
-- Name: comptes comptes_pkey; Type: CONSTRAINT; Schema: public; Owner: kylian
--

ALTER TABLE ONLY public.comptes
    ADD CONSTRAINT comptes_pkey PRIMARY KEY (id);


--
-- Name: limites_transaction limites_transaction_pkey; Type: CONSTRAINT; Schema: public; Owner: kylian
--

ALTER TABLE ONLY public.limites_transaction
    ADD CONSTRAINT limites_transaction_pkey PRIMARY KEY (id);


--
-- Name: transactions transactions_pkey; Type: CONSTRAINT; Schema: public; Owner: kylian
--

ALTER TABLE ONLY public.transactions
    ADD CONSTRAINT transactions_pkey PRIMARY KEY (id);


--
-- Name: types_compte types_compte_pkey; Type: CONSTRAINT; Schema: public; Owner: kylian
--

ALTER TABLE ONLY public.types_compte
    ADD CONSTRAINT types_compte_pkey PRIMARY KEY (id);


--
-- Name: types_transaction types_transaction_pkey; Type: CONSTRAINT; Schema: public; Owner: kylian
--

ALTER TABLE ONLY public.types_transaction
    ADD CONSTRAINT types_transaction_pkey PRIMARY KEY (id);


--
-- Name: virements virements_pkey; Type: CONSTRAINT; Schema: public; Owner: kylian
--

ALTER TABLE ONLY public.virements
    ADD CONSTRAINT virements_pkey PRIMARY KEY (id);


--
-- Name: virements virements_reference_key; Type: CONSTRAINT; Schema: public; Owner: kylian
--

ALTER TABLE ONLY public.virements
    ADD CONSTRAINT virements_reference_key UNIQUE (reference);


--
-- Name: virements virements_transaction_id_key; Type: CONSTRAINT; Schema: public; Owner: kylian
--

ALTER TABLE ONLY public.virements
    ADD CONSTRAINT virements_transaction_id_key UNIQUE (transaction_id);


--
-- Name: idx_comptes_client_id; Type: INDEX; Schema: public; Owner: kylian
--

CREATE INDEX idx_comptes_client_id ON public.comptes USING btree (client_id);


--
-- Name: idx_transactions_date; Type: INDEX; Schema: public; Owner: kylian
--

CREATE INDEX idx_transactions_date ON public.transactions USING btree (date_transaction);


--
-- Name: idx_transactions_destination; Type: INDEX; Schema: public; Owner: kylian
--

CREATE INDEX idx_transactions_destination ON public.transactions USING btree (compte_destination_id);


--
-- Name: idx_transactions_source; Type: INDEX; Schema: public; Owner: kylian
--

CREATE INDEX idx_transactions_source ON public.transactions USING btree (compte_source_id);


--
-- Name: idx_transactions_statut; Type: INDEX; Schema: public; Owner: kylian
--

CREATE INDEX idx_transactions_statut ON public.transactions USING btree (statut);


--
-- Name: idx_virements_transaction_id; Type: INDEX; Schema: public; Owner: kylian
--

CREATE INDEX idx_virements_transaction_id ON public.virements USING btree (transaction_id);


--
-- Name: beneficiaires beneficiaires_client_id_fkey; Type: FK CONSTRAINT; Schema: public; Owner: kylian
--

ALTER TABLE ONLY public.beneficiaires
    ADD CONSTRAINT beneficiaires_client_id_fkey FOREIGN KEY (client_id) REFERENCES public.clients(id) ON DELETE CASCADE;


--
-- Name: cartes_bancaires cartes_bancaires_compte_id_fkey; Type: FK CONSTRAINT; Schema: public; Owner: kylian
--

ALTER TABLE ONLY public.cartes_bancaires
    ADD CONSTRAINT cartes_bancaires_compte_id_fkey FOREIGN KEY (compte_id) REFERENCES public.comptes(id) ON DELETE CASCADE;


--
-- Name: comptes comptes_client_id_fkey; Type: FK CONSTRAINT; Schema: public; Owner: kylian
--

ALTER TABLE ONLY public.comptes
    ADD CONSTRAINT comptes_client_id_fkey FOREIGN KEY (client_id) REFERENCES public.clients(id) ON DELETE RESTRICT;


--
-- Name: comptes comptes_type_compte_id_fkey; Type: FK CONSTRAINT; Schema: public; Owner: kylian
--

ALTER TABLE ONLY public.comptes
    ADD CONSTRAINT comptes_type_compte_id_fkey FOREIGN KEY (type_compte_id) REFERENCES public.types_compte(id);


--
-- Name: limites_transaction limites_transaction_compte_id_fkey; Type: FK CONSTRAINT; Schema: public; Owner: kylian
--

ALTER TABLE ONLY public.limites_transaction
    ADD CONSTRAINT limites_transaction_compte_id_fkey FOREIGN KEY (compte_id) REFERENCES public.comptes(id);


--
-- Name: limites_transaction limites_transaction_type_transaction_id_fkey; Type: FK CONSTRAINT; Schema: public; Owner: kylian
--

ALTER TABLE ONLY public.limites_transaction
    ADD CONSTRAINT limites_transaction_type_transaction_id_fkey FOREIGN KEY (type_transaction_id) REFERENCES public.types_transaction(id);


--
-- Name: transactions transactions_compte_destination_id_fkey; Type: FK CONSTRAINT; Schema: public; Owner: kylian
--

ALTER TABLE ONLY public.transactions
    ADD CONSTRAINT transactions_compte_destination_id_fkey FOREIGN KEY (compte_destination_id) REFERENCES public.comptes(id);


--
-- Name: transactions transactions_compte_source_id_fkey; Type: FK CONSTRAINT; Schema: public; Owner: kylian
--

ALTER TABLE ONLY public.transactions
    ADD CONSTRAINT transactions_compte_source_id_fkey FOREIGN KEY (compte_source_id) REFERENCES public.comptes(id);


--
-- Name: transactions transactions_type_transaction_id_fkey; Type: FK CONSTRAINT; Schema: public; Owner: kylian
--

ALTER TABLE ONLY public.transactions
    ADD CONSTRAINT transactions_type_transaction_id_fkey FOREIGN KEY (type_transaction_id) REFERENCES public.types_transaction(id);


--
-- Name: virements virements_transaction_id_fkey; Type: FK CONSTRAINT; Schema: public; Owner: kylian
--

ALTER TABLE ONLY public.virements
    ADD CONSTRAINT virements_transaction_id_fkey FOREIGN KEY (transaction_id) REFERENCES public.transactions(id);


--
-- PostgreSQL database dump complete
--

\unrestrict Tfdnnfv5BrwigixMAFDuKCQU73QEw7PAbmTBV0My2Fi2ckyEOC1bGMf19UiH86N

