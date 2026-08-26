# Laqta Drupal — Architecture & Product Blueprint

**Status:** Stage 1 foundation (Drupal 9 scaffold + discovery)  
**Reference product:** `C:\Laqta` (ASP.NET Core + React) — **read-only reference, not copied architecture**  
**Target stack:** Drupal 9.5, PHP 8.1, PostgreSQL 15, Composer, Docker Compose

---

## 1. Product overview

**Laqta (لقطة)** is a retail **price comparison and offers intelligence** platform. Consumers discover products, compare prices across retailers, follow stores, save favorites, build shopping lists, and (when enabled) use cart/checkout flows. Retailers operate a **business portal** to manage branches, offers, campaigns, and analytics. Staff administer the **master catalog**, CMS content, locations, feature flags, and approvals.

**Core value proposition:** One canonical product catalog; many retailer offers; trustworthy price data with provenance, quality signals, and bilingual (EN/AR) experience.

**Soft-launch posture (reference app):** Discovery-first — orders, delivery, payments, billing, external AI, and premium basket optimization are **intentionally deferred** behind feature flags.

---

## 2. Current Laqta functionality (reference inventory)

Derived from `docs/FINAL_APPLICATION_INVENTORY.md`, domain entities, and API surface in the reference project.

### 2.1 Customer / public storefront

| Area | Capability | Reference status |
|------|------------|------------------|
| Discovery | Home feed, search, categories, product detail, store profiles | Live |
| Content | About, Contact, FAQ, Privacy, Terms | Live (CMS) |
| Auth | Register, login, forgot/reset password, verify email | Live |
| Account | Profile, favorites, price alerts, shopping lists, cart | Live (orders deferred) |
| Social | Store follows, recommendations, offer feed | Live |

### 2.2 Retailer portal

| Area | Capability | Reference status |
|------|------------|------------------|
| Tenancy | Join/register org, member roles (Owner/Editor/Publisher) | Live |
| Operations | Branches, offers, campaigns, analytics | Live |
| Import | Catalog import (CSV/Excel/jobs) when `CATALOG_IMPORT` enabled | Live |

### 2.3 Admin panel

| Area | Capability | Reference status |
|------|------------|------------------|
| Catalog | Products, categories, brands, retailers, branches, offers | Live |
| Governance | Submissions, retailer approvals, translation status | Live |
| CMS | Site content (Type-1), app settings (Type-2), media, email templates | Live |
| Platform | Locations (countries/cities), feature flags, plans, website/theme settings | Live |
| Quality | Catalog quality queues, platform analytics | Live |

### 2.4 API groups (reference: `/api/v1`)

Public read for catalog; authenticated writes for account; staff for admin; business users for retailer portal. Feature flags gate cart, orders, delivery, AI, etc.

---

## 3. Features to rebuild (Drupal phases)

### Phase A — Core platform (next)

- User roles & permissions aligned with Laqta
- Master catalog entities (product, category, brand, offer)
- Retailer & branch entities with approval workflow
- Bilingual fields (EN/AR) on catalog entities
- Basic public product/offer discovery (Views + theme)
- CMS content & configurable settings (replacing SiteContent + AppSettings patterns)
- Feature flag configuration entities + access checks
- JSON:API for catalog read paths

### Phase B — Account & engagement

- Favorites, price alerts, shopping lists (with budget), store follows
- Cart (feature-gated)
- Submissions (user-contributed price evidence)
- Email flows (verify, reset password, alerts) via Drupal mail + CMS templates

### Phase C — Retailer portal

- Retailer membership & tenancy
- Portal UI for branches, offers, campaigns
- Catalog import jobs
- Retailer analytics events

### Phase D — Admin & reporting

- Admin dashboards, translation completeness, catalog quality
- Platform analytics
- Approval workflows (retailers, products)

### Phase E — APIs & integrations

- JSON:API exposure with field-level access
- Custom REST only where JSON:API is insufficient (e.g. basket optimize, feed aggregation)
- Device tokens / push notification hooks (if retained)

---

## 4. Features intentionally excluded (initial Drupal scope)

Match reference **deferred** decisions — do not implement until product reopens:

| ID / area | Feature | Reason |
|-----------|---------|--------|
| D-002 | Orders, delivery, payments | Disabled in reference; checkout hard-gated |
| D-019 | Billing / plan charging | Schema kept in reference; no charge UI |
| D-020 | External AI recommendations | Disabled; boundary decision |
| D-021 | Premium basket optimization | Disabled; free compare remains |
| — | Scrape acquisition UI | Removed from reference — do not reintroduce |
| — | Reviews, OCR, export, API access, multi-branch flags | Forced disabled in reference |

**Not in scope for Stage 1:** Data migration from reference PostgreSQL, Flutter/mobile client, Capacitor Android wrapper.

---

## 5. Domain model (business concepts)

### 5.1 Catalog

- **Product** — Canonical master catalog identity; belongs to a **Category**; optional **Brand**; barcode/SKU/size; dynamic **attributes** (category-specific specs); governance (ownership, approval, merge).
- **ProductAlias** — Alternate names for search/matching.
- **Category** — Hierarchical product classification; sort order.
- **Brand** — Manufacturer/brand identity.
- **Offer** — Price listing: product + retailer (+ optional branch); old/new price; validity window; source/provenance; confidence & data quality; publish status.
- **PriceHistory** — Historical price points for charts/alerts.

### 5.2 Retail

- **Retailer** — Seller (supermarket, electronics, etc.); approval status; suspension.
- **Branch** — Physical location; geo fields for maps.
- **RetailerMember** — User ↔ retailer tenancy with seat role.
- **RetailerCampaign** / **CampaignPlacement** — Promotional campaigns.
- **RetailerFollow** — User follows retailer.
- **RetailerAnalyticsEvent** — Portal analytics.

### 5.3 Customer account

- **Favorite**, **PriceAlert**, **ShoppingList** / **ShoppingListItem**, **Cart** / **CartItem**, **SavedAddress**, **DeviceToken**.

### 5.4 Content & configuration

- **SiteContent** — Keyed bilingual CMS strings (Type-1).
- **AppSetting** — Keyed configuration values (Type-2).
- **MediaFile** — Images/documents with purpose.
- **Country** / **City** — Location hierarchy.
- **PlatformLanguage** — Enabled languages.

### 5.5 Governance

- **FeatureDefinition** + **SubscriptionPlan** / **PlanFeature** / **UserSubscription**
- **Submission** + attachments — user evidence for prices
- **ProductProposal**, merge audit, catalog import jobs/drafts
- **AuditLog**, platform analytics events

### 5.6 Deferred domain (design placeholders only)

- Order, OrderItem, Payment, DeliveryProvider, DeliveryRequest, DeliveryQuote — **no entities in Phase A**

---

## 6. Drupal entity model (planned)

Prefer **content entities** + **config entities** + **taxonomy**; avoid custom tables unless justified.

| Business concept | Drupal representation | Notes |
|------------------|----------------------|-------|
| Product | Custom content entity `laqta_product` | Fields + JSON attribute field; entity references to category/brand |
| Category | Taxonomy vocabulary `product_categories` or custom entity if hierarchy needs revisioning | Taxonomy fits tree + terms |
| Brand | Custom content entity or taxonomy `brands` | Unique name constraints |
| Offer | Custom content entity `laqta_offer` | References product, retailer, optional branch |
| Price history | Custom content entity or sub-entity | Indexed by product + date |
| Product alias | Child entity or multi-value field on product | |
| Retailer | Custom content entity `laqta_retailer` | Approval workflow via moderation or custom state field |
| Branch | Custom content entity `laqta_branch` | Reference retailer; geo fields |
| Retailer member | Custom content entity | User ref + retailer ref + role enum |
| Favorite, alert, list items | Custom content entities owned by user | Access: owner |
| Cart | Custom content entity per user | Feature-gated |
| Site content key | Config entity `laqta_content_item` or nodes with fixed keys | Exportable; bilingual fields via field translation |
| App setting | Config entity `laqta_setting` | Key-value; environment overrides for secrets |
| Feature flag | Config entity `laqta_feature` | Status, audience, allowed roles |
| Subscription plan | Config entities | Plans + plan_features |
| Country/City | Taxonomy or custom entities | Match admin Locations UI |
| Media | Drupal `media` types | Reuse core media |
| Submission | Custom content entity | Moderation workflow |
| Import job | Custom content entity | Status, audit events |

**User** — Drupal `user` entity with custom fields (`full_name`, legacy role mapping) where needed; **roles** below.

---

## 7. User roles

Map reference `UserRole` + staff/portal semantics to Drupal roles:

| Drupal role | Reference equivalent | Primary surfaces |
|-------------|---------------------|------------------|
| `anonymous` | Guest | Public storefront |
| `customer` | Customer | Account, discovery |
| `business` | Business (retailer org member) | Retailer portal |
| `editor` | Editor | Admin catalog/CMS (no users/website/features) |
| `administrator` | Admin | Full admin |
| `delivery_provider` | DeliveryProvider | Deferred — role stub only |

**Retailer seat roles** (Owner/Editor/Publisher) — enforced on `RetailerMember` entity, not global Drupal roles.

---

## 8. Permissions (high level)

- **Entity access hooks** + `entity_access` for all custom entities
- **Custom permissions** per module (`laqta_catalog`, `laqta_retailer`, etc.)
- **Feature service** — central `FeatureGate` checks config flags before route/API access
- **JSON:API** — `jsonapi` resource permissions + custom normalizers/filters
- **Never** rely on frontend-only gates

Example permission buckets:

- `view laqta offers` (public published)
- `manage laqta catalog` (staff)
- `manage own retailer` (business + tenancy)
- `administer laqta features`
- `manage laqta cms content`

---

## 9. Business rules (must implement in services)

| Rule | Source / notes |
|------|----------------|
| Offer `new_price` > 0; if `old_price` set, `new_price` < `old_price` | Domain invariant |
| Low-confidence offers cannot auto-publish | `CanAutoPublish()` |
| Published offers respect `end_date` for checkout validity | Deferred checkout still validates |
| Product `normalized_name` recomputed on name change | Search dedup |
| Retailer must be approved before portal publish | Approval workflow |
| Feature flags gate cart, orders, alerts UI, import, etc. | No hardcoded client flags |
| Bilingual required for customer-visible CMS strings | QA bar |
| No hardcoded business data in PHP/Twig/JS | Config/entities only |

---

## 10. API architecture

### 10.1 JSON:API (primary)

- Enable core `jsonapi` for catalog entities once defined
- Field filtering, pagination, sparse fieldsets
- Authentication: session cookie (browser) + optional OAuth later
- **Do not** replicate every legacy REST route — expose business capability

### 10.2 Custom REST / controllers

Use when operations are **not** CRUD-shaped:

- Offer feed aggregation (`/feed/offers`)
- Shopping list optimize (deferred)
- Feature availability map (`/features/available`)
- Admin diagnostics / translation status reports
- Bulk import job triggers

### 10.3 Versioning

- Path prefix `/api/laqta/v1` for custom controllers
- JSON:API standard paths under `/jsonapi/...`

---

## 11. UI architecture

### 11.1 Themes

| Theme | Audience | Base |
|-------|----------|------|
| `laqta_theme` | Public storefront + account | `stable9` → custom design system |
| `laqta_admin` (later) | Staff admin UX | Claro sub-theme or custom |
| `laqta_retailer` (later) | Business portal | May share components with public theme |

### 11.2 Patterns

- **Twig** templates + component library (CSS; minimal JS)
- **Views** for listings (products, offers, search)
- **Search API** + PostgreSQL full-text for EN/AR (replacing trigram approach over time)
- **Layout Builder** or custom page templates for landing/home
- **Responsive**, accessible navigation; mobile-first
- **Locale** module + content translation for AR/EN

Reference React UI informs **workflows**, not visual copy-paste.

---

## 12. Module boundaries

```
web/modules/custom/
├── laqta_core           # DI, feature gate, shared validators, events
├── laqta_catalog        # Product, category, brand, offer, price history
├── laqta_retailer       # Retailer, branch, members, campaigns, follows
├── laqta_cms            # Content keys, settings, media integration, locations
├── laqta_features       # Feature definitions, plans, subscriptions
├── laqta_account        # Favorites, alerts, lists, cart, addresses
├── laqta_api            # JSON:API alters, custom REST, serializers
├── laqta_reporting      # Dashboards, analytics, exports
└── (future) laqta_submission, laqta_import
```

**Dependency direction:** `laqta_core` ← feature modules; no circular deps. Cross-module events via Symfony events or Drupal hooks sparingly.

---

## 13. Database strategy

- **PostgreSQL 15** (Docker port **5433** locally to avoid reference Laqta on 5432)
- All business data in Drupal entity tables (`*_field_*`, entity base tables)
- **Indexes** on: offer status + dates, product normalized name, foreign keys for retailer/product refs
- **Search API** indexes in separate tables
- **No** reproduction of 70+ reference SQL migration files — model emerges from entities + config export
- **Config sync** in `config/sync/`; secrets in environment/settings only

---

## 14. Testing strategy

| Layer | Tool | Targets |
|-------|------|---------|
| Unit | PHPUnit | Validators, FeatureGate, price invariant service |
| Kernel | PHPUnit + Drupal kernel | Entity creation, access, config import |
| Functional | BrowserTestBase | Login, permissions, critical routes |
| Functional JS | Nightwatch/core (sparse) | Search, cart add — only if needed |

CI (future): `docker compose exec php ./vendor/bin/phpunit` + `drush cr` smoke.

Minimum coverage before Phase A sign-off: auth, offer validation, entity access, one JSON:API read test.

---

## 15. Deployment strategy

1. **Build:** `composer install --no-dev --optimize-autoloader`
2. **Config:** `drush cim -y` from `config/sync`
3. **Updates:** `drush updatedb -y`
4. **Cache:** `drush cr`
5. **Cron:** system cron → `drush cron`
6. **Secrets:** env vars → `settings.php` / `services.yml` (DB, hash_salt, mail API keys)
7. **Files:** S3-compatible flysystem module (future) — reference uses S3
8. **Container:** PHP-FPM + Nginx + Postgres (same as local Compose pattern)

**Independent** deploy pipeline from reference Laqta — separate image, DB, domain.

---

## 16. Stage 1 completion checklist (this task)

- [x] Independent repo at `C:\laqta-drupal`
- [x] Drupal 9.5 Composer project
- [x] Docker Compose (Postgres + PHP-FPM + Nginx)
- [x] Module/theme stubs + `config/sync`
- [x] Architecture document (this file)
- [x] README with dev instructions
- [x] Verified Drupal boots via Docker (`drush status` / HTTP 200)
- [ ] Initial git commit in new repo only
- [x] Reference `C:\Laqta` unchanged

---

## 17. Reference documents (read-only)

| Path | Use |
|------|-----|
| `C:\Laqta\docs\FINAL_APPLICATION_INVENTORY.md` | Feature/route inventory |
| `C:\Laqta\Database\SCHEMA.md` | Legacy schema evolution |
| `C:\Laqta\src\Laqta.Domain\Entities\` | Domain fields & rules |
| `C:\Laqta\docs\STATUS.md` | Current product reality |

---

*This document evolves with each implementation stage. Update §16 checklist as work progresses.*
