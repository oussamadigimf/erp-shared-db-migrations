# erp-shared-db-migrations

The **single owner of the shared database schema** (`new_erp_shared`) for the
**AbouNaja ERP**. Every backend service connects to this one MySQL database, but
only this repo defines its migrations — no other service carries migrations of
its own.

> This is a migrations-and-models app, not a runtime HTTP service: there are no
> client API routes. You run its migrations, and its Eloquent models in
> `app/Models/` serve as a shared reference for the schema.

## Why a separate migrations repo

The ERP services share one database. Centralizing the schema here gives a single
source of truth, avoids migration collisions between independently-deployed
services, and lets every service stay schema-light (API-only, no local
migrations).

## Tables it owns

Defined by the migrations in `database/migrations/`:

- **Identity & framework** — `tenants`, `users` (+ `password_reset_tokens`,
  `sessions`; carries the account-lockout columns `failed_login_attempts` /
  `locked_until` / `last_failed_login_at`, and the legacy `roles` column has been
  dropped — RBAC now lives in the Spatie roles/permissions tables), `cache`
  (+ `cache_locks`), `jobs` (+ `job_batches`, `failed_jobs`).
- **Auth & RBAC** — `personal_access_tokens` (Sanctum) and the Spatie permission
  tables `roles`, `permissions`, `role_has_permissions`, `model_has_roles`,
  `model_has_permissions` (teams=true with `team_foreign_key=tenant_id`). These
  tables were originally created by auth-service and have been moved here as the
  single owner of the shared schema. `migrate:fresh` must only ever be run from
  this repo, never from a service.
- **Reference data** — `currencies`, `countries`, `country_groups`,
  `country_country_group`, `cities`, `languages`, `categories`, `addresses`.
- **Domain & configuration** — `financial_configurations`,
  `jurisdiction_settings`, `operational_settings`, `watch_configrations`,
  `regional_ip_rule_engines`, `charges`, `charge_discounts`, `charge_shares`
  (+ `charge_share_items`), `agent_charge_shares`, `soc_agent_selections`,
  `country_group_charges`, `service_templates`.

Each table has a matching Eloquent model in `app/Models/`.

## Usage

```bash
composer setup            # install deps, copy .env, generate APP_KEY, migrate
# or, against an existing database:
php artisan migrate --force
```

Point it at the shared database — set `DB_DATABASE=new_erp_shared` (with matching
host/credentials), the same DB every service connects to.

## Stack

- Laravel 13.11.2 on PHP `^8.3` — migrations + Eloquent models only
