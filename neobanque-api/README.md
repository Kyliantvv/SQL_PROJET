# API Néobanque — Projet Final SQL

API REST complète pour une néobanque, construite avec **Symfony 8**, **API Platform 4** et **PostgreSQL**.

---

## Stack technique

| Composant | Version |
|-----------|---------|
| PHP | 8.5+ |
| Symfony | 8.0 |
| API Platform | 4.3 |
| Doctrine ORM | 3.6 |
| PostgreSQL | 16 |
| NelmioCorsBundle | 2.6 |

---

## Installation

### 1. Cloner / naviguer dans le répertoire

```bash
cd neobanque-api
```

### 2. Installer les dépendances

```bash
composer install
```

### 3. Configurer la base de données

Editer le fichier `.env` et renseigner votre mot de passe PostgreSQL :

```dotenv
DATABASE_URL="postgresql://kylian:VOTRE_MOT_DE_PASSE@127.0.0.1:5432/neobanque?serverVersion=16&charset=utf8"
```

> La base `neobanque` et toutes ses tables doivent déjà exister.  
> Doctrine ne crée **rien** — il se contente de mapper les entités sur les tables existantes.

### 4. Vider le cache

```bash
php bin/console cache:clear
```

### 5. Lancer le serveur de développement

```bash
# Avec le CLI Symfony (recommandé)
symfony server:start

# Ou avec le serveur PHP intégré
php -S localhost:8000 -t public/
```

L'API sera disponible sur **http://localhost:8000/api**

---

## Documentation interactive

Ouvrir **http://localhost:8000/api** dans un navigateur pour accéder à l'interface Swagger/Hydra générée automatiquement par API Platform.

---

## Endpoints

### Clients

```bash
# Lister tous les clients (paginé, 20 par page)
curl http://localhost:8000/api/clients \
  -H "Accept: application/json"

# Détail d'un client avec ses comptes
curl http://localhost:8000/api/clients/1 \
  -H "Accept: application/json"

# Page 2
curl "http://localhost:8000/api/clients?page=2" \
  -H "Accept: application/json"
```

### Comptes

```bash
# Lister tous les comptes
curl http://localhost:8000/api/comptes \
  -H "Accept: application/json"

# Détail d'un compte avec ses transactions
curl http://localhost:8000/api/comptes/1 \
  -H "Accept: application/json"

# Filtrer par statut
curl "http://localhost:8000/api/comptes?statut=actif" \
  -H "Accept: application/json"

# Filtrer par client
curl "http://localhost:8000/api/comptes?client=1" \
  -H "Accept: application/json"

# Trier par solde décroissant
curl "http://localhost:8000/api/comptes?order[solde]=desc" \
  -H "Accept: application/json"
```

### Transactions

```bash
# Lister toutes les transactions (30 par page)
curl http://localhost:8000/api/transactions \
  -H "Accept: application/json"

# Filtrer par compte
curl "http://localhost:8000/api/transactions?compte=1" \
  -H "Accept: application/json"

# Filtrer par statut
curl "http://localhost:8000/api/transactions?statut=completee" \
  -H "Accept: application/json"

# Trier par date décroissante
curl "http://localhost:8000/api/transactions?order[dateTransaction]=desc" \
  -H "Accept: application/json"

# Filtrer par plage de dates
curl "http://localhost:8000/api/transactions?dateTransaction[after]=2024-01-01&dateTransaction[before]=2024-12-31" \
  -H "Accept: application/json"

# Trier par montant décroissant, page 2
curl "http://localhost:8000/api/transactions?order[montant]=desc&page=2" \
  -H "Accept: application/json"
```

### Virements — POST (appelle la procédure stockée PostgreSQL)

```bash
# Effectuer un virement
curl -X POST http://localhost:8000/api/virements \
  -H "Content-Type: application/json" \
  -H "Accept: application/json" \
  -d '{
    "idCompteSource": 1,
    "idCompteDestination": 2,
    "montant": 150.00,
    "motif": "Remboursement restaurant"
  }'

# Réponse en cas de succès (HTTP 201)
# {
#   "success": true,
#   "message": "Virement effectué avec succès",
#   "id_virement": 42,
#   "reference": "VIR-20240101-XXXX",
#   "statut": "execute"
# }

# Réponse en cas d'erreur (HTTP 422)
# {
#   "success": false,
#   "message": "Solde insuffisant"
# }
```

### Lister les virements

```bash
curl http://localhost:8000/api/virements \
  -H "Accept: application/json"
```

### Bénéficiaires

```bash
curl http://localhost:8000/api/beneficiaires \
  -H "Accept: application/json"

curl http://localhost:8000/api/beneficiaires/1 \
  -H "Accept: application/json"
```

### Cartes bancaires

```bash
curl http://localhost:8000/api/carte_bancaires \
  -H "Accept: application/json"

curl http://localhost:8000/api/carte_bancaires/1 \
  -H "Accept: application/json"
```

### Limites de transaction

```bash
curl http://localhost:8000/api/limite_transactions \
  -H "Accept: application/json"
```

### Journal d'audit

```bash
# Lister tous les logs (50 par page)
curl http://localhost:8000/api/audit_logs \
  -H "Accept: application/json"

# Filtrer par table
curl "http://localhost:8000/api/audit_logs?tableAffectee=virements" \
  -H "Accept: application/json"

# Filtrer par action
curl "http://localhost:8000/api/audit_logs?action=INSERT" \
  -H "Accept: application/json"

# Trier par date décroissante
curl "http://localhost:8000/api/audit_logs?order[dateAction]=desc" \
  -H "Accept: application/json"
```

### Types de compte

```bash
curl http://localhost:8000/api/type_comptes \
  -H "Accept: application/json"
```

### Types de transaction

```bash
curl http://localhost:8000/api/type_transactions \
  -H "Accept: application/json"
```

---

## Pagination

Tous les endpoints supportent la pagination via le paramètre `?page=N`.

| Endpoint | Items par page |
|----------|---------------|
| `/api/clients` | 20 |
| `/api/comptes` | 20 |
| `/api/transactions` | 30 |
| `/api/virements` | 20 |
| `/api/audit_logs` | 50 |

Personnaliser : `?page=1&itemsPerPage=10` (max 100)

---

## Formats de réponse

Par défaut l'API répond en **JSON-LD** (`application/ld+json`).  
Pour obtenir du JSON pur : ajouter `-H "Accept: application/json"` ou `.json` à l'URL.

```bash
curl http://localhost:8000/api/clients.json
# ou
curl http://localhost:8000/api/clients -H "Accept: application/json"
```

---

## Structure du projet

```
src/
├── Controller/
│   └── VirementController.php     # POST /api/virements (procédure stockée)
├── Dto/
│   └── VirementInput.php          # Validation du payload virement
├── Entity/
│   ├── AuditLog.php
│   ├── Beneficiaire.php
│   ├── CarteBancaire.php
│   ├── Client.php
│   ├── Compte.php
│   ├── LimiteTransaction.php
│   ├── Transaction.php
│   ├── TypeCompte.php
│   ├── TypeTransaction.php
│   └── Virement.php
├── Repository/                    # Repositories Doctrine (un par entité)
└── Service/
    └── VirementService.php        # Appel DBAL à la procédure stockée
```

---

## Notes importantes

- Les entités Doctrine sont **mappées** sur les tables existantes — aucune migration n'est lancée.
- Le `POST /api/virements` appelle la procédure stockée `effectuer_virement` via Doctrine DBAL.
- CORS est configuré pour autoriser `localhost` sur tous les ports.
- La procédure stockée doit avoir la signature : `effectuer_virement(p_id_compte_source INT, p_id_compte_destination INT, p_montant NUMERIC, p_motif TEXT)`
