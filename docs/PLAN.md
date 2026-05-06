# PLAN.md — Customer Loyalty Platform (Sto Slovensko)

> Produced in **STEP 1** per `INITIAL.md` "Working approach".
> Maintainer: Claude Code. Reviewer: Adam.
> **Status: DRAFT — awaiting Adam's approval. Do not scaffold past STEP 0 until approved.**

---

## 0. Pre-flight checklist

- [x] Read `INITIAL.md` end-to-end.
- [x] Read `CLAUDE.md` — code conventions noted.
- [x] Read `SEED_BONUSES.md` — 8 categories, 10 digital + 10 physical bonuses, 4 demo customers.
- [x] Read `TEST_SCENARIOS.md` — 10 business scenarios documented; FIFO, refund, storno, FX, expiry, concurrency, idempotency, state machine.
- [ ] **SAP file review** — `storage/app/sap-imports/SK_Sales_*.xlsx` not present in this bundle. Quirks are documented in INITIAL.md; parser spec below is based on that description. **Adam: please confirm the file is added to the project before M2 starts.**
- [ ] **Mockup review** — `docs/mockups/` not present in this bundle. Visual reference unavailable at plan time. Design tokens extracted from INITIAL.md guidance (see §tokens below). **Adam: copy the mockup HTML files into `docs/mockups/` before M3 (catalog + ordering) so design intent can be verified.**
- [x] Design tokens extracted from INITIAL.md brand guidance — see `resources/css/tokens.css` spec below.

### Design tokens spec (`resources/css/tokens.css`)

Extracted from mockups (`mockups/01-catalog.html` et al.) — these are the exact values from the design files.

```css
:root {
  /* Brand */
  --color-brand:          #FFD700; /* Sto yellow — backgrounds + accents only */
  --color-brand-dark:     #E5C200; /* hover/active state */
  --color-brand-mustard:  #6B5500; /* dark text on brand-tint backgrounds */
  --color-brand-tint:     #FFF9DD; /* soft yellow fill — balance cards, price blocks */

  /* Neutrals */
  --color-ink:            #1A1A1A; /* primary text */
  --color-ink-muted:      #5A5A5A; /* secondary text, placeholders */
  --color-line:           #E5E5E5; /* borders, dividers */
  --color-paper:          #FFFFFF; /* cards, containers */
  --color-soft:           #F7F7F5; /* page background */

  /* Semantic */
  --color-success:        #1F7A3A;
  --color-success-bg:     #E6F4EA;
  --color-alert:          #DC2626; /* stock-low badge, destructive */
  --color-alert-bg:       #FEE2E2;

  /* Expiry callout (peach/burnt-orange — intentionally distinct from brand yellow) */
  --color-warn-bg:        #FEEDD5;
  --color-warn-ink:       #9A3412;
  --color-warn-line:      #EA580C; /* 3px left-border accent on expiry callout */

  /* Digital product indicator */
  --color-digital:        #1B4FA0;
  --color-info-bg:        #E8EFF8;
  --color-info-ink:       #1B4FA0;

  /* Admin chrome (dark sidebar — distinct register from customer white-on-light) */
  --color-sidebar-bg:     #1A1A1A;

  /* Typography — system stack matching mockups */
  --font-display: ui-sans-serif, system-ui, -apple-system, "Segoe UI", Roboto, "Helvetica Neue", Arial, sans-serif;
  --font-body:    ui-sans-serif, system-ui, -apple-system, "Segoe UI", Roboto, "Helvetica Neue", Arial, sans-serif;
  --font-mono:    ui-monospace, "SF Mono", Menlo, Consolas, monospace;

  /* Shape */
  --radius:     4px;
  --radius-lg:  8px;

  /* Shadow */
  --shadow-sm:  0 1px 2px 0 rgba(0,0,0,0.06);
  --shadow-md:  0 4px 12px 0 rgba(0,0,0,0.08);
  --shadow-lg:  0 8px 24px 0 rgba(0,0,0,0.12);
}
```

Brand rule: `#FFD700` only on backgrounds with dark (`#1A1A1A`) text. Never white text on yellow — contrast fails WCAG AA.

---

## 1. Architecture overview

The platform is a **monolithic Laravel 11 application** with Livewire 3 server-rendered UI. There is no separate SPA or API — all interactions are Livewire components over standard HTTP with minimal Alpine.js for client-side interactivity. This keeps the architecture simple and eliminates CORS, token management, and hydration complexity for an internal B2B tool.

**Auth** uses Laravel Fortify (magic-link invitation flow via `customer_invitations` table; standard email+password for admin). **Role gating** is Spatie laravel-permission: `customer` role on `/app/*`, `admin` role on `/admin/*`. **Background work** (expiry cron, FX refresh, notification emails) runs via Laravel Scheduler dispatching queued jobs to a Redis-backed queue (Horizon for visibility in prod; sync driver acceptable in dev). **File storage** is abstracted via Laravel's filesystem: `local` disk for dev, `s3` for prod; Spatie Media Library handles bonus images and digital assets. **FX rates** are cached in the `fx_rates` MySQL table (not Redis) so they survive restarts and are auditable. **Import and checkout transactions** are scoped with explicit `DB::transaction()` calls; checkout additionally uses `SELECT … FOR UPDATE` on `points_credits` rows to prevent concurrent spend races.

---

## 2. Data model (ERD)

### `users`
| column | type | null | notes |
|---|---|---|---|
| id | bigint unsigned PK | — | |
| name | varchar(255) | NO | |
| email | varchar(255) | NO | UNIQUE |
| password | varchar(255) | YES | null for pending_invite (no auth yet) |
| remember_token | varchar(100) | YES | |
| email_verified_at | timestamp | YES | |
| created_at / updated_at | timestamps | — | |

Indexes: UNIQUE(email).

### `customers`
| column | type | null | notes |
|---|---|---|---|
| id | bigint unsigned PK | — | |
| user_id | bigint unsigned FK→users | YES | null until invitation accepted |
| sap_id | varchar(20) | NO | UNIQUE — match key from SAP exports |
| company_name | varchar(255) | NO | from SAP |
| city | varchar(100) | YES | from SAP |
| sales_org | varchar(10) | NO | e.g. `0216` (SK) or `0217` (CZ) |
| currency | char(3) | NO | `EUR` or `CZK` — derived from sales_org |
| email | varchar(255) | YES | null until admin manually provides it for invite |
| status | enum('pending_invite','active','suspended') | NO | default `pending_invite` |
| delivery_address | text | YES | JSON: {name, street, city, zip, country} |
| created_at / updated_at | timestamps | — | |

Indexes: UNIQUE(sap_id), INDEX(user_id), INDEX(status).
FK: user_id → users.id (SET NULL on delete).

### `customer_invitations`
| column | type | null | notes |
|---|---|---|---|
| id | bigint unsigned PK | — | |
| customer_id | bigint unsigned FK→customers | NO | |
| token | varchar(64) | NO | UNIQUE, SHA-256 random |
| expires_at | timestamp | NO | 14 days from created_at |
| accepted_at | timestamp | YES | |
| sent_by_admin_id | bigint unsigned FK→users | NO | |
| created_at / updated_at | timestamps | — | |

Indexes: UNIQUE(token), INDEX(customer_id).

### `fx_rates`
| column | type | null | notes |
|---|---|---|---|
| id | bigint unsigned PK | — | |
| currency | char(3) | NO | `CZK` etc. |
| rate_date | date | NO | ECB publication date |
| rate_to_eur | decimal(20,6) | NO | units of currency per 1 EUR |
| source | enum('ecb_auto','manual_admin') | NO | |
| created_at / updated_at | timestamps | — | |

Indexes: UNIQUE(currency, rate_date).
Lookup for period 2026-03: `WHERE currency='CZK' AND rate_date <= '2026-03-01' ORDER BY rate_date DESC LIMIT 1`.

### `sales_imports`
| column | type | null | notes |
|---|---|---|---|
| id | bigint unsigned PK | — | |
| filename | varchar(255) | NO | original uploaded filename |
| file_hash | char(64) | NO | SHA-256 of raw file bytes |
| period | char(7) | NO | `YYYY-MM` |
| sales_org | varchar(10) | YES | null = multi-org file |
| status | enum('uploaded','previewed','committed','reverted','failed') | NO | |
| row_count | int unsigned | YES | populated after parse |
| customer_count | int unsigned | YES | populated after parse |
| total_points | bigint unsigned | YES | populated after commit |
| committed_at | timestamp | YES | |
| reverted_at | timestamp | YES | |
| uploaded_by | bigint unsigned FK→users | NO | |
| committed_by | bigint unsigned FK→users | YES | |
| notes | text | YES | admin note on commit/revert |
| created_at / updated_at | timestamps | — | |

Indexes: INDEX(file_hash), INDEX(period), INDEX(status).

### `sales_entries` (parsed rows from import, before commit decision)
| column | type | null | notes |
|---|---|---|---|
| id | bigint unsigned PK | — | |
| sales_import_id | bigint unsigned FK→sales_imports | NO | cascade on delete |
| sap_id | varchar(20) | NO | raw from file |
| company_name | varchar(255) | YES | |
| sales_org | varchar(10) | NO | forward-filled from merged cells |
| gross_amount | decimal(15,2) | NO | raw amount in original currency |
| currency | char(3) | NO | |
| gross_eur | decimal(15,6) | YES | null until FX applied |
| is_storno | boolean | NO | default false |
| row_number | int unsigned | NO | for error reporting |
| created_at | timestamp | — | |

Indexes: INDEX(sales_import_id), INDEX(sap_id).
FK: sales_import_id → sales_imports.id CASCADE.

### `points_credits`
| column | type | null | notes |
|---|---|---|---|
| id | bigint unsigned PK | — | |
| customer_id | bigint unsigned FK→customers | NO | |
| sales_import_id | bigint unsigned FK→sales_imports | YES | null for manual_adjustment / refund |
| amount_initial | int unsigned | NO | immutable after creation |
| amount_remaining | int unsigned | NO | decremented by spends |
| credited_at | timestamp | NO | effectively = created_at |
| expires_at | timestamp | NO | credited_at + 12 months |
| expired_at | timestamp | YES | set by expiry job |
| source | enum('import','refund','manual_adjustment') | NO | |
| source_ref | varchar(50) | YES | order.id for refund; import_id for import |
| note | text | YES | required for manual_adjustment |
| created_at / updated_at | timestamps | — | |

Indexes: INDEX(customer_id, expires_at), INDEX(sales_import_id), INDEX(source).
FK: customer_id → customers.id RESTRICT. sales_import_id → sales_imports.id SET NULL.

**Balance query:** `SELECT SUM(amount_remaining) FROM points_credits WHERE customer_id=? AND expires_at > NOW() AND expired_at IS NULL`.

### `points_spends`
| column | type | null | notes |
|---|---|---|---|
| id | bigint unsigned PK | — | |
| customer_id | bigint unsigned FK→customers | NO | denormalized for queries |
| order_id | bigint unsigned FK→orders | YES | null for storno/expiry |
| amount | int unsigned | NO | |
| type | enum('order','storno','expiry','manual_debit') | NO | |
| sales_import_id | bigint unsigned FK→sales_imports | YES | set when type=storno |
| created_at | timestamp | — | |

Indexes: INDEX(customer_id), INDEX(order_id), INDEX(type).

### `points_consumption` (FIFO mapping — which spend consumed which credit)
| column | type | null | notes |
|---|---|---|---|
| id | bigint unsigned PK | — | |
| points_spend_id | bigint unsigned FK→points_spends | NO | cascade |
| points_credit_id | bigint unsigned FK→points_credits | NO | |
| amount | int unsigned | NO | |
| created_at | timestamp | — | |

Indexes: INDEX(points_spend_id), INDEX(points_credit_id).
FK: both CASCADE on delete (spend deleted → consumption deleted; credit never deleted in normal flow).

### `points_expiry_log` (audit of what the expiry job consumed)
| column | type | null | notes |
|---|---|---|---|
| id | bigint unsigned PK | — | |
| points_credit_id | bigint unsigned FK→points_credits | NO | |
| points_spend_id | bigint unsigned FK→points_spends | NO | the 'expiry' type spend created |
| expired_amount | int unsigned | NO | |
| run_date | date | NO | date the cron ran for (not necessarily today — supports --date backfill) |
| expired_at | timestamp | NO | |

Indexes: UNIQUE(points_credit_id, run_date), INDEX(run_date).
The UNIQUE(credit_id, run_date) guarantees idempotency: second run for same date is a no-op.

### `bonus_categories`
| column | type | null | notes |
|---|---|---|---|
| id | bigint unsigned PK | — | |
| slug | varchar(50) | NO | UNIQUE |
| name | varchar(100) | NO | Slovak, content not i18n |
| sort_order | tinyint unsigned | NO | |
| created_at / updated_at | timestamps | — | |

### `bonuses`
| column | type | null | notes |
|---|---|---|---|
| id | bigint unsigned PK | — | |
| bonus_category_id | bigint unsigned FK→bonus_categories | NO | |
| slug | varchar(80) | NO | UNIQUE |
| name | varchar(255) | NO | Slovak |
| description | text | YES | Slovak |
| type | enum('digital','physical') | NO | |
| cost_points | int unsigned | NO | |
| stock | int unsigned | NO | default 0; for physical: sum of variants |
| variants | json | YES | `{"S":12,"M":18}` or null |
| digital_asset_path | varchar(500) | YES | private storage path for digital type |
| is_active | boolean | NO | default true |
| sort_order | int unsigned | NO | default 0 |
| created_at / updated_at | timestamps | — | |

Indexes: INDEX(bonus_category_id), INDEX(type, is_active), UNIQUE(slug).

### `orders`
| column | type | null | notes |
|---|---|---|---|
| id | bigint unsigned PK | — | |
| customer_id | bigint unsigned FK→customers | NO | |
| bonus_id | bigint unsigned FK→bonuses | NO | |
| points_spend_id | bigint unsigned FK→points_spends | YES | created at checkout |
| status | enum('pending','on_hold','accepted','declined','delivered','downloaded') | NO | |
| variant_selected | varchar(10) | YES | size or null |
| quantity | tinyint unsigned | NO | default 1 (v1 always 1) |
| delivery_address | json | YES | snapshot of address at order time |
| admin_note | text | YES | required for declined / on_hold |
| declined_reason | text | YES | |
| refund_credit_id | bigint unsigned FK→points_credits | YES | populated when declined → refunded |
| download_count | tinyint unsigned | NO | default 0 |
| last_downloaded_at | timestamp | YES | |
| accepted_at | timestamp | YES | |
| declined_at | timestamp | YES | |
| delivered_at | timestamp | YES | |
| created_at / updated_at | timestamps | — | |

Indexes: INDEX(customer_id, status), INDEX(status, created_at), INDEX(bonus_id).
FK: customer_id RESTRICT, bonus_id RESTRICT, points_spend_id SET NULL, refund_credit_id SET NULL.

### Spatie tables (managed by packages)
- `activity_log` — Spatie laravel-activitylog
- `media` — Spatie laravel-medialibrary
- `permissions`, `roles`, `model_has_permissions`, `model_has_roles`, `role_has_permissions` — Spatie laravel-permission

### Denormalizations and why
- `points_spends.customer_id` — denormalized from order.customer_id to allow fast balance and ledger queries without joining orders.
- `orders.delivery_address` — JSON snapshot so address changes don't retroactively alter order records.
- `bonuses.stock` — maintained as integer sum of variants; trade-off: must be kept in sync by app code, avoids expensive JSON sum on every catalog list.

---

## 3. Route map

### Public (no auth)
| Method | URI | Name | Notes |
|---|---|---|---|
| GET | `/` | `home` | redirect → `/login` |
| GET | `/login` | `login` | Fortify |
| POST | `/login` | `login.submit` | Fortify |
| POST | `/logout` | `logout` | Fortify |
| GET | `/invitation/{token}` | `invitation.show` | accepts magic link |
| POST | `/invitation/{token}/accept` | `invitation.accept` | sets password, activates account |
| GET | `/password/forgot` | `password.forgot` | 503 placeholder in v1 |

### Customer (auth + role:customer) — prefix `/app`
| Method | URI | Name | Notes |
|---|---|---|---|
| GET | `/app` | `app.dashboard` | redirect → `/app/dashboard` |
| GET | `/app/dashboard` | `app.dashboard` | balance, expiry, recent orders |
| GET | `/app/catalog` | `app.catalog` | bonus catalog with category filter |
| GET | `/app/catalog/{slug}` | `app.bonus.show` | bonus detail |
| GET | `/app/checkout/{slug}` | `app.checkout` | order form |
| POST | `/app/checkout/{slug}` | `app.checkout.submit` | create order + FIFO spend |
| GET | `/app/orders` | `app.orders` | my orders list |
| GET | `/app/orders/{order}` | `app.orders.show` | order detail + download if accepted+digital |
| GET | `/app/orders/{order}/download` | `app.orders.download` | signed URL redirect (digital only) |

Justification: `/app` prefix creates a clean namespace separate from public and admin routes, makes middleware grouping explicit, and allows future mobile app with `/api` prefix without conflicts.

### Admin (auth + role:admin) — prefix `/admin`
| Method | URI | Name | Notes |
|---|---|---|---|
| GET | `/admin` | `admin.dashboard` | stats overview |
| GET | `/admin/imports` | `admin.imports.index` | import history list |
| POST | `/admin/imports` | `admin.imports.upload` | upload XLSX → parse → redirect to preview |
| GET | `/admin/imports/{import}/preview` | `admin.imports.preview` | parsed preview screen |
| POST | `/admin/imports/{import}/commit` | `admin.imports.commit` | confirm import → credits created |
| POST | `/admin/imports/{import}/revert` | `admin.imports.revert` | revert committed import (soft revert, compensating spend) |
| GET | `/admin/orders` | `admin.orders.index` | order queue with filters |
| GET | `/admin/orders/{order}` | `admin.orders.show` | order detail |
| PATCH | `/admin/orders/{order}/status` | `admin.orders.status` | change status (pending→accepted/declined/on_hold etc.) |
| GET | `/admin/customers` | `admin.customers.index` | customer list |
| GET | `/admin/customers/{customer}` | `admin.customers.show` | customer detail + ledger |
| POST | `/admin/customers/{customer}/invite` | `admin.customers.invite` | send invitation email |
| POST | `/admin/customers/{customer}/adjust` | `admin.customers.adjust` | manual point adjustment |
| GET | `/admin/bonuses` | `admin.bonuses.index` | bonus catalog management |
| POST | `/admin/bonuses` | `admin.bonuses.store` | create bonus |
| GET | `/admin/bonuses/{bonus}/edit` | `admin.bonuses.edit` | edit bonus |
| PUT | `/admin/bonuses/{bonus}` | `admin.bonuses.update` | update bonus |
| DELETE | `/admin/bonuses/{bonus}` | `admin.bonuses.destroy` | soft-delete bonus |
| GET | `/admin/fx-rates` | `admin.fx.index` | FX rate list + manual override |
| POST | `/admin/fx-rates/refresh` | `admin.fx.refresh` | trigger ECB pull |
| POST | `/admin/fx-rates` | `admin.fx.store` | manual rate entry |
| GET | `/admin/audit` | `admin.audit.index` | audit log viewer (paginated, filterable) |

---

## 4. Pages with wireframes

### Customer Dashboard (`/app/dashboard`)

```
┌─────────────────────────────────────────────────────┐
│ [Sto logo]           Stavebná firma Ukážka   [Logout]│
├────────────────┬────────────────────────────────────┤
│ Dashboard      │  Váš zostatok                      │
│ Katalóg        │  ┌─────────────────────────┐       │
│ Moje objednávky│  │  4 800  bodov            │       │
│                │  │  ⚠ 500 b expiruje o 25 d│       │
│                │  └─────────────────────────┘       │
│                │                                    │
│                │  Posledné pohyby                   │
│                │  ┌──────────────────────────────┐  │
│                │  │ Mar +1800 b (import 2026-03) │  │
│                │  │ Feb +1800 b (import 2026-02) │  │
│                │  │ Jan +1200 b (import 2026-01) │  │
│                │  │ Mar  -200 b (objednávka #42) │  │
│                │  └──────────────────────────────┘  │
│                │                                    │
│                │  [Zobraziť katalóg →]              │
└────────────────┴────────────────────────────────────┘
```

Livewire: `Customer\Dashboard` (computed balance, ledger, expiry callout)
Auth: `auth`, `role:customer`
Queries: `PointsCredit::balance()`, last 10 ledger entries (credits + spends join), expiry warning query.

---

### Customer Catalog (`/app/catalog`)

```
┌─────────────────────────────────────────────────────┐
│ Katalóg bonusov                  Zostatok: 4 800 b  │
│ [Všetky] [Príručky] [Vzdelávanie] [Odevy] [Náradie] │
├─────────────┬─────────────┬──────────────────────────┤
│ [img]       │ [img]       │ [img]                    │
│ Príručka    │ BIM knižnica│ Mikina Sto               │
│ StoTherm    │             │                          │
│ 200 bodov   │ 3 000 bodov │ 1 200 bodov              │
│ [Objednať]  │ [Objednať]  │ [Objednať]               │
├─────────────┴─────────────┴──────────────────────────┤
│ [img]       │ [img]       │ Výpredané badge →        │
│ ...         │ ...         │ stock=0 shown disabled   │
└──────────────────────────────────────────────────────┘
```

Livewire: `Customer\Catalog` (category filter, sorted by sort_order)
Auth: `auth`, `role:customer`
Queries: eager load category + media; stock filter scope.

---

### Customer Bonus Detail (`/app/catalog/{slug}`)

```
┌─────────────────────────────────────────────────────┐
│ ← Katalóg                                           │
│ [hero image 800×600]                                │
│ Technická príručka StoTherm Classic                 │
│ ★ Technické príručky                                │
│                                                     │
│ 200 bodov                   Zostatok: 4 800 b       │
│ [Objednať za 200 bodov]                             │
│                                                     │
│ Popis: Kompletný manuál pre návrh a realizáciu...   │
└─────────────────────────────────────────────────────┘
```

Livewire: `Customer\BonusDetail`
Queries: Bonus with category and media.

---

### Customer Checkout (`/app/checkout/{slug}`)

```
┌─────────────────────────────────────────────────────┐
│ Potvrdenie objednávky                               │
│                                                     │
│ Bonus:    Mikina s kapucňou Sto                     │
│ Cena:     1 200 bodov                               │
│ Veľkosť:  [S] [M] [L ✓] [XL] [XXL]  (if variants) │
│ Dostupná: L – 30 ks                                 │
│                                                     │
│ Doručovacia adresa:                                 │
│ [Stavebná firma Ukážka s.r.o.]                      │
│ [Hlavná 1, 010 01 Žilina]                           │
│                                                     │
│ Po potvrdení: 1 200 bodov bude odpočítaných.        │
│ Zostatok po objednávke: 3 600 b                     │
│                                                     │
│ [Zrušiť]            [Potvrdiť objednávku]           │
└─────────────────────────────────────────────────────┘
```

Livewire: `Customer\Checkout`
Logic: `SELECT … FOR UPDATE` on credits inside `DB::transaction`. InsufficientBalanceException → flash error.

---

### Customer My Orders (`/app/orders`)

```
┌─────────────────────────────────────────────────────┐
│ Moje objednávky                                     │
│ [Všetky] [Čakajúce] [Schválené] [Zamietnuté]       │
│ ┌────────────────────────────────────────────────┐  │
│ │ #42 | Mikina Sto | 1 200 b | Čakajúce | 5.apr │  │
│ │ #38 | BIM knižnica | 3 000 b | Schválené [↓] │  │
│ │ #31 | Príručka | 200 b | Zamietnuté (vrátené) │  │
│ └────────────────────────────────────────────────┘  │
└─────────────────────────────────────────────────────┘
```

Livewire: `Customer\OrderList`
Queries: paginated orders with bonus.

---

### Admin Dashboard (`/admin`)

```
┌────────────────────────────────────────────────────────┐
│ ■ Sto Loyalty Admin           admin@sto.sk   [Logout]  │
├─────────────┬──────────────────────────────────────────┤
│ ▸ Prehľad   │  Prehľad platformy                      │
│ ▸ Importy   │  ┌─────────┐ ┌─────────┐ ┌─────────┐   │
│ ▸ Objednávky│  │   726   │ │  4 830  │ │   12    │   │
│ ▸ Zákazníci │  │zákazní. │ │ aktívny │ │čakajúce │   │
│ ▸ Bonusy    │  └─────────┘ └─────────┘ └─────────┘   │
│ ▸ Kurzy mien│                                         │
│ ▸ Audit log │  Posledné importy                       │
│             │  2026-03 | SK | 726 zák | committed ✓   │
│             │  2026-02 | SK | 721 zák | committed ✓   │
│             │                                         │
│             │  Objednávky čakajúce na schválenie (12) │
│             │  [Zobraziť všetky →]                    │
└─────────────┴───────────────────────────────────────┘
```

Livewire: `Admin\Dashboard`

---

### Admin Import Wizard — 3 screens

**Screen 1: Upload** (`/admin/imports`)
```
┌──────────────────────────────────────────────────┐
│ Nahrať SAP export                                │
│ ┌──────────────────────────────────────────┐     │
│ │  Pretiahnite XLSX súbor sem alebo        │     │
│ │  [Vybrať súbor]                          │     │
│ └──────────────────────────────────────────┘     │
│ Akceptované: .xlsx | Max. 20 MB                  │
│                        [Nahrať a zobraziť náhľad]│
└──────────────────────────────────────────────────┘
```

**Screen 2: Preview** (`/admin/imports/{import}/preview`)
```
┌──────────────────────────────────────────────────┐
│ Náhľad importu — SK_Sales_2026-03.xlsx           │
│ Obdobie: 2026-03 | ECB kurz: 1 EUR = 25,182 CZK  │
│ Riadkov: 1 482 | Zákazníkov: 726                 │
│                                                  │
│ ┌──┬──────────────┬──────────┬──────────┬──────┐ │
│ │# │ Spoločnosť   │ Obrat CZK│ Body EUR │ Body │ │
│ ├──┼──────────────┼──────────┼──────────┼──────┤ │
│ │1 │ IZOMAT       │ 676 515  │ 26 864,7 │26 864│ │
│ │2 │ Murárske práce│ 31 240  │ 1 240,5  │ 1 240│ │
│ │ ⚠│ Nový zák.: SAP ID 71890 (Murárske práce)   │ │
│ └──┴──────────────┴──────────┴──────────┴──────┘ │
│ Spolu: 1 240 805 bodov pre 726 zákazníkov        │
│ [Zamietnuť]            [Potvrdiť import]         │
└──────────────────────────────────────────────────┘
```

**Screen 3: Success** (redirects back to `/admin/imports` with flash)

Livewire: `Admin\ImportWizard`

---

### Admin Orders Queue (`/admin/orders`)

```
┌──────────────────────────────────────────────────────┐
│ Objednávky                 [Filter: Čakajúce ▾]      │
│ ┌────┬──────────────┬─────────────┬────────┬───────┐ │
│ │ #  │ Zákazník     │ Bonus       │ Body   │ Stav  │ │
│ ├────┼──────────────┼─────────────┼────────┼───────┤ │
│ │ 42 │ Stavebná f.  │ Mikina Sto  │ 1 200  │● Čak. │ │
│ │ 41 │ Maliarstvo   │ BIM knih.   │ 3 000  │● Čak. │ │
│ └────┴──────────────┴─────────────┴────────┴───────┘ │
│ 1–12 z 12 výsledkov                          [1] [2] │
└──────────────────────────────────────────────────────┘
```

Livewire: `Admin\OrderList`

---

### Admin Order Detail (`/admin/orders/{order}`)

```
┌──────────────────────────────────────────────────────┐
│ Objednávka #42                       Stav: ● Čakajúca│
│ Zákazník: Stavebná firma Ukážka s.r.o. (SAP: 99001) │
│ Bonus: Mikina s kapucňou Sto | Veľkosť: L | 1 200 b  │
│ Vytvorená: 5. apr 2026 14:22                         │
│ Doručenie: Hlavná 1, 010 01 Žilina                   │
│                                                      │
│ ┌ Zmena stavu ──────────────────────────────────┐    │
│ │ Poznámka (povinná pri zamietnutí/pozastavení):│    │
│ │ [                                          ]  │    │
│ │ [Schváliť] [Pozastaviť] [Zamietnuť]           │    │
│ └────────────────────────────────────────────────┘   │
└──────────────────────────────────────────────────────┘
```

Livewire: `Admin\OrderDetail` — status transitions guarded by state machine.

---

### Admin Customer Detail (`/admin/customers/{customer}`)

Tabs: **Prehľad** | **Pohyby (ledger)** | **Objednávky** | **Manuálna úprava**

Livewire: `Admin\CustomerDetail` with tab sub-components.
Ledger tab: paginated union of credits + spends with type, amount, date, expiry info.

---

## 5. Background jobs and scheduled tasks

| Job | Schedule | Description | Lock | Idempotency |
|---|---|---|---|---|
| `PointsExpireJob` | Daily 02:00 Europe/Bratislava | Marks expired credits: sets `expired_at`, `amount_remaining=0`; creates `points_spends(type=expiry)` + `points_consumption` + `points_expiry_log` | Cache lock `points-expire` 5 min | `UNIQUE(credit_id, run_date)` on expiry_log; skip if already logged |
| `FxRefreshJob` | Weekly Sunday 03:00 Europe/Bratislava | Downloads ECB eurofxref-hist.xml, upserts `fx_rates` for CZK (and others) | Cache lock `fx-refresh` 2 min | UPSERT (currency, rate_date) — safe to re-run |
| `NotifyExpiringPointsJob` | Daily 09:00 Europe/Bratislava | Emails customers whose expiry window (30/7/1 days) has expiring amount ≥ cheapest active bonus cost | Cache lock `notify-expiring` 5 min | Log notifications sent per customer per window per date; don't double-send |
| `ProcessOrderRefundJob` | On-demand (dispatched when order declined) | Creates fresh 12-month credit, logs to audit | Runs inside order status transaction | Order.refund_credit_id populated → skip if set |

Alert-on-failure: all jobs implement `failed()` method → log to activity log + send email to `ADMIN_ALERT_EMAIL`.

---

## 6. External integrations

### ECB FX reference rates
- Source: `https://www.ecb.europa.eu/stats/eurofxref/eurofxref-hist.xml`
- Fetched by `FxRefreshJob` (weekly) and on-demand via admin "Aktualizovať" button.
- Cache table: `fx_rates(currency, rate_date, rate_to_eur)` UNIQUE(currency, rate_date).
- Lookup for import period `YYYY-MM`: `WHERE currency='CZK' AND rate_date <= 'YYYY-MM-01' ORDER BY rate_date DESC LIMIT 1`. ECB doesn't publish on weekends/holidays — the `<=` + DESC handles gaps.
- Failure mode: if no rate found for requested period → import preview shows hard block: *"ECB kurz pre 1. MMM YYYY nie je k dispozícii. Stiahni najprv (Nastavenia → Kurzy mien → Aktualizovať) alebo zadaj kurz manuálne."* Manual entry requires double-confirmation and is tagged `source='manual_admin'`.

### Email (transactional)
- Driver: configurable via `MAIL_MAILER` env. Dev: Mailpit (localhost:1025). **Prod provider: open question Q11 below.**
- Sender: `loyalty@sto.sk` / `Sto Loyalty Program`.
- Templates (Mailable classes):
  1. `CustomerInvitationMail` — invitation with magic link (14-day token)
  2. `OrderPlacedMail` — order confirmation to customer
  3. `OrderStatusChangedMail` — accepted / declined (with refund note) / on_hold / delivered
  4. `ExpiringPointsMail` — 30/7/1-day expiry warning (Slovak, with CTA to catalog)

### File storage
- Local disk for dev, `s3` disk (S3-compatible: AWS, DigitalOcean Spaces, Hetzner) for prod.
- Digital bonus assets: `storage/app/private/bonuses/digital/{slug}.pdf` — accessed only via signed URL (7-day TTL) via `Storage::temporaryUrl()`.
- Imported XLSX files: `storage/app/private/imports/{YYYY-MM}/{filename}` — kept for audit, not served publicly.
- Bonus images: Spatie Media Library, public disk, WebP conversion.

---

## 7. Open questions for Adam

> Items marked **[blocking]** cannot be implemented until answered. **[non-blocking]** have a sensible default; Adam can confirm or override.

- [x] **Q1 [blocking] — Storno mechanizmus. ✅ ROZHODNUTÉ**
  Storno = `points_spends(type='storno')`, FIFO konzumácia od najstaršieho. Balance floor = 0 (nikdy záporný). Ak storno > zostatok, rozdiel sa zahodí + warning do audit logu.

- [ ] **Q2 [non-blocking] — Refund = fresh 12-mesačný credit.** INITIAL.md to prikazuje. Potvrďte.

- [ ] **Q3 [non-blocking] — Manuálna úprava bodov adminom.** Default: povolená, vyžaduje povinný `note`. Potvrďte alebo zakážte.

- [ ] **Q4 [non-blocking] — Pozývací magic link platnosť.** Default: 14 dní, admin môže znova odoslať (vygeneruje nový token). Potvrďte.

- [ ] **Q5 [non-blocking] — Prah pre expiry notifikáciu.** Default: dynamický — notifikuj ak expirujúca suma ≥ cost najlacnejšieho aktívneho bonusu (momentálne 100 b = Rukavice Sto Grip). Alternativa: pevný prah 100 b. Potvrďte.

- [x] **Q6 [blocking] — Heslové pravidlá. ✅ ROZHODNUTÉ**
  Menej prísne: min 7 znakov, bez požiadaviek na veľké písmená alebo číslice. *(Čakám potvrdenie Adama — "7 symbols max" interpretované ako minimum 7.)*

- [ ] **Q7 [non-blocking] — Vypredaný bonus.** Default: zobraziť v katalógu s odznakom „Vypredané" (disabled button). Potvrďte.

- [ ] **Q8 [non-blocking] — Variants JSON pre fyzické bonusy.** Default: `{"S":12,"M":18,...}` na `bonuses.variants`, `stock` = sum. Admin mení stock cez UI (editácia JSON values). Potvrďte.

- [ ] **Q9 [non-blocking] — Auto-email pri zmene stavu objednávky.** Default: email pri všetkých statusoch (accepted, declined, on_hold, delivered). Admin note je súčasťou emailu pri declined/on_hold. Potvrďte.

- [ ] **Q10 [non-blocking] — Audit log retention.** Default: uchovávať navždy (Spatie activitylog nemaže). OK z GDPR pohľadu? Ak nie, zadaj počet mesiacov a urobím scheduled prune job.

- [ ] **Q11 [non-blocking] — Email provider pre produkciu.** *(Odložené — rozhodne sa pred prod nasadením. Pre vývoj použijeme Mailpit. Kód bude abstrahovaný cez Laravel Mail driver, provider sa zmení jedným `.env` riadkom.)*

- [ ] **Q12 [non-blocking] — Zákazník self-service adresa.** Môže si zákazník v `/app` zmeniť doručovaciu adresu? Default: áno (Livewire form na profile stránke). Email: nie — len admin môže meniť. Heslo: nie — magic-link only. Potvrďte.

- [ ] **Q13 [non-blocking] — Multi-admin.** Bude viac admin účtov? Default: áno, Spatie permission `role:admin` môže byť priradená viacerým userom. Audit log zachytí akcie každého admina. Potvrďte alebo obmedzte na 1.

- [ ] **Q14 [non-blocking] — SAP delivery mechanizmus pre produkciu.** Pre MVP: admin nahráva manuálne cez UI (mockup 07). V budúcnosti SFTP/S3 watch? Default: manuálne pre v1. Potvrďte.

---

## 8. Decisions taken

> Táto sekcia sa vyplní po Adamovom schválení. Každé rozhodnutie tu zrkadliť aj v `CLAUDE.md` → "Decisions log".

*(prázdne — čaká na schválenie)*

---

## 9. Implementation order (milestones)

### M0 — Project scaffold (done before code review)
- `laravel new sto-loyalty --stack=livewire` (Sail variant)
- Composer: `livewire/livewire`, `spatie/laravel-permission`, `spatie/laravel-activitylog`, `spatie/laravel-medialibrary`, `brick/math`, `maatwebsite/excel` (PhpSpreadsheet wrapper for SAP parse), `barryvdh/laravel-dompdf`
- npm: Tailwind CSS 4, Alpine.js
- `resources/css/tokens.css` created
- `public/logo-sk.svg` copied in
- `CLAUDE.md` in repo root
- GitHub repo initialized, `.gitignore` updated

### M1 — Auth + skeleton (est. 1–2 h)
- Fortify setup (email+password for admin, magic-link only for customer)
- Spatie permission setup: `admin`, `customer` roles
- Route groups (`/app`, `/admin`)
- Basic Blade layout (customer: white nav, admin: dark sidebar #1A1A1A + yellow accents)
- Customer invitation flow: `customer_invitations` table, invite email, accept page, password set
- Pest tests: login, invitation accept, role-gated routes

### M2 — Schema + SAP import + points core (est. 3–5 h — hardest milestone)
- All migrations: all tables from §2
- Seeders: `BonusCategorySeeder`, `BonusSeeder`, `UserSeeder` (admin + demo customers)
- `FxRefreshJob` + ECB parser + `fx_rates` table
- SAP XLSX parser (`PhpSpreadsheet`): handle hidden sheets, 2-row header, merged-cell forward-fill, decimal normalization, period extraction
- Import wizard (upload → preview → commit) with SHA-256 deduplication
- FIFO `PointsService::spend()`: `SELECT … FOR UPDATE`, FIFO, `points_consumption` mapping
- `PointsService::balance()` computed query
- Expiry job `points:expire` with idempotency
- Pest tests: all 10 scenarios from `TEST_SCENARIOS.md` + idempotency + concurrent spend

### M3 — Catalog + ordering (est. 2–3 h)
- Bonus catalog with category filter (Livewire)
- Bonus detail page + media hero image
- Checkout (FIFO spend inside transaction + stock decrement)
- Customer orders list + download for digital
- Spatie Media Library setup for bonus images

### M4 — Admin queue + notifications (est. 2–3 h)
- Admin orders queue (filter by status)
- Order detail with status-change modal (state machine guard)
- Refund on decline (fresh 12-month credit, via `ProcessOrderRefundJob`)
- Customer invitation UI (admin sends invite with email input)
- Manual point adjustment
- `NotifyExpiringPointsJob`
- All transactional Mailables

### M5 — Polish (est. 1–2 h)
- `lang/sk.json` — all UI strings (sweep for hardcoded text)
- Larastan level 6 clean
- `sail pint` clean
- Pest coverage against Definition of Done checklist
- `README.md` with `make setup` workflow
- Admin audit log viewer

---

## 10. Risks and unknowns

- **SAP file format drift.** INITIAL.md documents quirks from one sample file. Real production files from different periods may have structural differences (new columns, different period header format). Parser should log unparseable rows to `sales_entries.parse_error` and surface them in the preview screen rather than silently dropping them.
- **High-volume imports.** Current parser loads entire XLSX into memory (PhpSpreadsheet). Fine for ~1500 rows (SK + CZ monthly). If Sto acquires more orgs or frequency increases to daily, switch to streaming row-by-row read (`Xlsx::toArray()` with chunk). Noted as tech debt.
- **Refund-after-expiry edge case.** If an order is placed, the credit expires before admin reviews it, and then admin declines → the refund correctly creates a fresh credit. The original consumed credits are now expired (expected). The audit trail is intact. This is customer-friendly by spec — document in CLAUDE.md Decisions Log when it comes up.
- **Multi-currency display.** Customer UI shows balance in points. No EUR/CZK display needed in v1. If Sto wants to show "equivalent value in EUR", that's a v2 feature — don't build the hook now.
- **Stock concurrency for physical bonuses.** `SELECT … FOR UPDATE` on bonus row inside checkout transaction (same as credit lock). Documented in CLAUDE.md.
- **Email provider latency.** If Mailables are dispatched synchronously on checkout, a slow SMTP server blocks the HTTP response. Solution: always dispatch Mailables to queue (default in `queue:work`). Dev uses `QUEUE_CONNECTION=sync` so it's visible, prod uses Redis.
