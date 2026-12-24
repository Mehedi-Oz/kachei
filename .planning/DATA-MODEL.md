# Kachei — Data Model & Migration Plan

Schema for v1. One section per migration, in creation order. Phase column = the roadmap phase that introduces it.

## Conventions

- Primary keys: `id` → `bigIncrements`.
- Foreign keys: `foreignId('x')->constrained()->cascadeOnDelete()` unless noted (`restrictOnDelete` for money/history, `nullOnDelete` for optional actors).
- **Money is `unsignedBigInteger` in poisha** (1 BDT = 100 poisha). Never floats. Format at the edge only (`MoneyDisplay`).
- `enum` columns are declared with `$table->enum()`; keep values lowercase snake_case.
- Timestamps: `timestamps()` everywhere except append-only logs (`created_at` only).
- Dates stored in UTC; locale rendering happens in the UI layer.
- No soft deletes in domain tables — deletion is rare, and every privileged destructive action lands in `audit_logs` instead.
- JSON columns (`json`) for snapshots/payloads only, never for queried state.
- Every status column gets an index; every list query has a matching composite index.

## Migration order

| # | Migration | Phase | Purpose |
|---|-----------|-------|---------|
| 0 | `0001_01_01_000000_create_users_table` (modify) | 1 | Add `account_type`, `intended_type` (signup intent only), `status`, phone, locale, etc. (Fortify 2FA columns are ALREADY added by existing `2026_12_17_150806_add_two_factor_columns_to_users_table.php` — do not duplicate) |
| 0 | `*_create_cache_table`, `*_create_jobs_table` | — | Laravel defaults, keep |
| 0 | `*_create_permission_tables` (Spatie) | 1 | Staff-only RBAC (`admin`, `support`) — never used for marketplace roles |
| 1 | `create_user_addresses_table` | 1 | Saved service addresses |
| 2 | `create_otp_codes_table` | 1 | Phone OTP verification |
| 3 | `create_vendor_profiles_table` | 2 | Vendor identity, verification state, and orthogonal operational suspension |
| 4 | `create_vendor_documents_table` | 2 | NID / license / certificates (private disk only) |
| 5 | `create_audit_logs_table` | 2 | Privileged action + `document.viewed` read-access log (moved up from Phase 6) |
| 6 | `create_vendor_service_areas_table` | 2 | Coverage areas |
| 7 | `create_portfolio_items_table` | 2 | Past-work gallery |
| 8 | `create_categories_table` | 3 | Two-level category tree |
| 9 | `create_vendor_categories_table` | 3 | Which categories a vendor may serve |
| 10 | `create_services_table` | 3 | Vendor services + pricing model |
| 11 | `create_service_addons_table` | 3 | Optional extras |
| 12 | `create_favorites_table` | 4 | Saved vendors |
| 13 | `create_vendor_availability_table` | 5 | Weekly availability windows |
| 14 | `create_availability_blocks_table` | 5 | One-off blocked ranges |
| 15 | `create_booking_series_table` | 5 | Recurring booking definitions |
| 16 | `create_bookings_table` | 5 | The booking record |
| 17 | `create_booking_proposals_table` | 5 | Vendor-proposed alternative times |
| 18 | `create_booking_addons_table` | 5 | Add-on snapshot per booking |
| 19 | `create_booking_status_histories_table` | 5 | Status timeline |
| 20 | `create_platform_settings_table` | 6 | Commission, cancellation, completion, hold & maker-checker knobs |
| 21 | `create_payments_table` | 6 | Gateway payments, supplemental charges, refunds & chargebacks (`store_amount`, `gateway_fee`, `refund_status`) |
| 22 | `create_payment_events_table` | 6 | Immutable gateway/IPN/reconciliation event log (`UNIQUE event_key`) |
| 23 | `create_vendor_ledger_entries_table` | 6 | Immutable **signed** `bigInteger` poisha ledger (`UNIQUE idempotency_key`) |
| 24 | `create_booking_change_orders_table` | 6 | On-site scope changes & supplemental charge approvals (max 1 pending) |
| 25 | `create_invoices_table` | 6 | Immutable sequential PDF receipts (private disk) |
| 26 | `create_credit_notes_table` | 6 | Immutable sequential PDF credit notes for confirmed refunds |
| 27 | `create_vendor_payout_accounts_table` | 6 | Encrypted/masked vendor payout destinations (OTP + 48h cooling) |
| 28 | `create_vendor_payouts_table` | 6 | Scheduled payout batches (maker-checker + `held_compliance` + deficit carry-forward) |
| 29 | `create_payout_items_table` | 6 | Payment → payout allocation (`unique(payment_id)`) |
| 30 | `create_reviews_table` | 7 | Verified reviews |
| 31 | `create_messages_table` | 7 | Per-booking chat |
| 32 | `create_notifications_table` | 7 | In-app notification center |
| 33 | `create_notification_preferences_table` | 7 | Per-event channel toggles |
| 34 | `create_disputes_table` | 8 | Disputes + resolution |
| 35 | `create_dispute_events_table` | 8 | Dispute timeline / internal notes |
| 36 | `create_content_reports_table` | 8 | Reports on reviews/messages/profiles |
| 37 | `create_user_flags_table` | 8 | No-show / abuse flags |
| 38 | `create_vendor_stats_table` | 9 | Ranking features cache, including materialized review aggregates |
| 39 | `create_ai_model_runs_table` | 9 | Model versions + NDCG results |
| 40 | `create_search_queries_table` | 9 | Query log for evaluation + clicks |
| 41 | `create_vendor_views_table` | 10 | Profile view events |
| 42 | `create_vendor_daily_stats_table` | 10 | Pre-aggregated analytics |

---

## Phase 1

### `users` (modify existing)

| Column | Type | Notes |
|--------|------|-------|
| `name` | string(120) | |
| `email` | string(190) unique | Normalized lowercase/trimmed before validation & save. Staff use separate corporate-style emails (e.g. `@kachei-internal`) |
| `phone` | string(20) unique nullable | BD format, **normalized to E.164 (`+8801XXXXXXXXX`) before unique validation & save** |
| `account_type` | enum(`marketplace`,`staff`) | default `marketplace`, indexed. Permanent structural discriminator. **Every `marketplace` user has client capability by default; vendor capability is determined solely by owning a `vendor_profiles` row** |
| `intended_type` | enum(`client`,`vendor`) nullable | **Signup intent only** (used for initial post-registration landing when no `vendor_profiles` row exists yet). **Never used for authorization or capability checks** |
| `status` | enum(`active`,`suspended`,`banned`) | default `active`, indexed. Account-level state; banning deletes active DB `sessions` |
| `password` | string | hashed |
| `avatar_path` | string nullable | public disk |
| `locale` | string(5) | default `en`; `bn` supported |
| `email_verified_at` | timestamp nullable | |
| `phone_verified_at` | timestamp nullable | gates booking actions |
| `two_factor_secret` | text nullable | Fortify 2FA (mandatory for `staff`, optional for `marketplace`) |
| `two_factor_recovery_codes` | text nullable | Fortify 2FA recovery codes |
| `two_factor_confirmed_at` | timestamp nullable | enforced by `EnsureStaffTwoFactorEnabled` middleware |
| `suspended_at` | timestamp nullable | set when `status` is `suspended` or `banned` |
| `suspension_reason` | text nullable | required when suspended/banned |
| `last_login_at` | timestamp nullable | |
| `remember_token`, `timestamps` | | |

Indexes: `(account_type, status)`, `phone`.

> **Dual-role & Invariant (`DomainGuard`):**
> - One `marketplace` account supports **both** client and vendor capabilities simultaneously with a single email, phone, and password — never duplicate accounts or credentials.
> - Becoming a vendor from an existing client account creates a `vendor_profiles` row on the same `users.id` (unique FK). A vendor using client features simply uses `/customer/*` with the same `users.id`.
> - `account_type = staff` users can never create a `vendor_profiles` row and cannot appear as `customer_id` on bookings, reviews, or `booking_series` (or `sender_id` in booking chat threads — staff read chat during disputes and post to `dispute_events`). Personal marketplace use by staff requires a separate personal `marketplace` account.
> - Account deletion is blocked if the user has active bookings, unsettled payouts, or open disputes in **either** client or vendor role.

### `user_addresses`

| Column | Type | Notes |
|--------|------|-------|
| `user_id` | FK → users, cascade | indexed |
| `label` | string(40) | "Home", "Office" |
| `line1` | string(255) | |
| `area` | string(80) | |
| `district` | string(80) | indexed |
| `division` | string(80) | |
| `postcode` | string(10) nullable | |
| `lat`, `lng` | decimal(10,7) nullable | for distance + map |
| `is_default` | boolean default false | one per user, enforced in service layer |
| `timestamps` | | |

### `otp_codes`

| Column | Type | Notes |
|--------|------|-------|
| `user_id` | FK → users nullable, cascade | null for pre-signup |
| `phone` | string(20) | indexed |
| `code_hash` | string(255) | never store plaintext |
| `purpose` | enum(`phone_verification`,`login`,`password_reset`) | |
| `attempts` | tinyint unsigned default 0 | max 5 |
| `expires_at` | timestamp | +10 minutes |
| `consumed_at` | timestamp nullable | |
| `ip` | string(45) nullable | abuse tracking |
| `timestamps` | | |

Index: `(phone, purpose, consumed_at)`.

---

## Phase 2

### `vendor_profiles`

| Column | Type | Notes |
|--------|------|-------|
| `user_id` | FK → users unique, cascade | one profile per `marketplace` account (staff blocked by `DomainGuard`) |
| `business_name` | string(150) | |
| `slug` | string(160) unique | public URL |
| `bio` | text nullable | max 2,000 chars enforced |
| `photo_path` | string nullable | |
| `years_experience` | tinyint unsigned default 0 | |
| `city` | string(80) | |
| `district` | string(80) | indexed |
| `base_lat`, `base_lng` | decimal(10,7) nullable | |
| `coverage_radius_km` | smallint unsigned nullable | |
| `verification_status` | enum(`pending`,`approved`,`rejected`) | default `pending`, indexed. **Never overwritten by suspension** |
| `verification_reason` | text nullable | required on reject |
| `verified_at` | timestamp nullable | |
| `verified_by` | FK → users nullable, nullOnDelete | |
| `operational_status` | enum(`active`,`suspended`) | default `active`, indexed. Vendor-only suspension; client capabilities unaffected |
| `suspended_at` | timestamp nullable | |
| `suspension_reason` | text nullable | required when `operational_status = suspended` |
| `is_featured` | boolean default false | |
| `response_time_minutes` | smallint unsigned nullable | maintained on message send |
| `views_count` | unsignedInteger default 0 | denormalized from `vendor_daily_stats` |
| `timestamps` | | |

Indexes: `(verification_status, operational_status, is_featured)`, `(city, district)`.

### `vendor_documents`

| Column | Type | Notes |
|--------|------|-------|
| `vendor_profile_id` | FK, cascade | |
| `document_type` | enum(`nid`,`trade_license`,`certification`,`other`) | |
| `file_path` | string | private disk only — never `storage/app/public`, served via authorized streamed controller or short-lived signed URL |
| `original_name` | string(190) | |
| `mime_type` | string(100) | validate `image/*`, `application/pdf` |
| `size_bytes` | unsignedInteger | max 10 MB |
| `status` | enum(`pending`,`approved`,`rejected`) | default `pending` |
| `reviewed_by` | FK → users nullable | |
| `reviewed_at` | timestamp nullable | |
| `rejection_reason` | text nullable | |
| `timestamps` | | |

Index: `(vendor_profile_id, status)`.

### `audit_logs`

*(Moved up from Phase 6 so NID document reads and verification decisions are logged from day one.)*

| Column | Type | Notes |
|--------|------|-------|
| `actor_id` | FK → users nullable, nullOnDelete | |
| `actor_role` | string(20) | snapshot at action time |
| `action` | string(80) | e.g. `document.viewed`, `vendor.approved`, `vendor.rejected`, `vendor.suspended`, `payment.refunded`, `user.banned` |
| `subject_type` | string(120) nullable | morph alias |
| `subject_id` | unsignedBigInteger nullable | |
| `before`, `after` | json nullable | diff only (null for read events like `document.viewed`) |
| `ip` | string(45) nullable | |
| `user_agent` | string(255) nullable | |
| `created_at` | timestamp | append-only, no `updated_at` |

Indexes: `(actor_id)`, `(subject_type, subject_id)`, `(action, created_at)`.

### `vendor_categories`

| Column | Type | Notes |
|--------|------|-------|
| `vendor_profile_id` | FK, cascade | |
| `category_id` | FK → categories, cascade | created after categories (reorder migration) |
| `status` | enum(`pending`,`approved`,`rejected`) | default `pending` |
| `approved_by` | FK → users nullable | |
| `approved_at` | timestamp nullable | |
| `timestamps` | | unique(`vendor_profile_id`,`category_id`) |

> Implementation note: this migration ships in Phase 3 after `categories`. Phase 2 does not collect category intent; vendors select categories during Phase 3 service setup, and approval happens once the category relationship exists.

### `vendor_service_areas`

| Column | Type | Notes |
|--------|------|-------|
| `vendor_profile_id` | FK, cascade | |
| `division` | string(80) | |
| `district` | string(80) | indexed |
| `area` | string(80) default `''` | empty string instead of `NULL` so MySQL unique index prevents duplicate area-less rows |
| `is_primary` | boolean default false | |
| `timestamps` | | unique(`vendor_profile_id`,`district`,`area`) |

### `portfolio_items`

| Column | Type | Notes |
|--------|------|-------|
| `vendor_profile_id` | FK, cascade | |
| `title` | string(120) | |
| `description` | string(400) nullable | |
| `image_path` | string | |
| `sort_order` | unsignedSmallInteger default 0 | |
| `timestamps` | | index(`vendor_profile_id`,`sort_order`) |

---

## Phase 3

### `categories`

| Column | Type | Notes |
|--------|------|-------|
| `parent_id` | FK → categories nullable, nullOnDelete | depth 2 enforced in validation |
| `name` | string(100) | |
| `slug` | string(120) unique | |
| `description` | text nullable | |
| `icon` | string(60) nullable | icon key, not a path |
| `sort_order` | unsignedSmallInteger default 0 | |
| `is_active` | boolean default true | |
| `timestamps` | | index(`parent_id`,`is_active`,`sort_order`) |

### `services`

| Column | Type | Notes |
|--------|------|-------|
| `vendor_profile_id` | FK, cascade | |
| `category_id` | FK → categories, restrictOnDelete | prevents orphaning |
| `title` | string(140) | |
| `description` | text | |
| `price_type` | enum(`fixed`,`hourly`,`quote`) | |
| `price_min` | unsignedBigInteger nullable | null only for `quote` |
| `price_max` | unsignedBigInteger nullable | null when exact |
| `duration_minutes` | unsignedSmallInteger | 30–480 |
| `is_active` | boolean default true | |
| `bookings_count` | unsignedInteger default 0 | for "most booked" sort |
| `timestamps` | | |

Indexes: `(category_id, is_active)`, `(vendor_profile_id, is_active)`, fulltext `(title, description)` on MySQL.

### `service_addons`

| Column | Type | Notes |
|--------|------|-------|
| `service_id` | FK, cascade | |
| `name` | string(100) | |
| `price` | unsignedBigInteger | poisha |
| `duration_minutes` | unsignedSmallInteger default 0 | |
| `is_active` | boolean default true | |
| `timestamps` | | index(`service_id`,`is_active`) |

---

## Phase 4

### `favorites`

| Column | Type | Notes |
|--------|------|-------|
| `user_id` | FK, cascade | `DomainGuard`: must not equal `vendor_profile.user_id` (no self-favoriting) |
| `vendor_profile_id` | FK, cascade | |
| `timestamps` | | unique(`user_id`,`vendor_profile_id`) |

Index: `(vendor_profile_id)` for save counts.

---

## Phase 5

### `vendor_availability`

| Column | Type | Notes |
|--------|------|-------|
| `vendor_profile_id` | FK, cascade | |
| `day_of_week` | tinyint unsigned | 0 = Sunday … 6 = Saturday |
| `start_time` | time | |
| `end_time` | time | must be after start |
| `is_enabled` | boolean default true | |
| `timestamps` | | index(`vendor_profile_id`,`day_of_week`) |

### `availability_blocks`

| Column | Type | Notes |
|--------|------|-------|
| `vendor_profile_id` | FK, cascade | |
| `starts_at`, `ends_at` | datetime | `ends_at > starts_at` |
| `reason` | string(160) nullable | |
| `created_by` | FK → users nullable | |
| `timestamps` | | index(`vendor_profile_id`,`starts_at`,`ends_at`) |

### `booking_series`

| Column | Type | Notes |
|--------|------|-------|
| `customer_id` | FK → users, cascade | `DomainGuard`: must not equal `vendor_profile.user_id` |
| `vendor_profile_id` | FK, cascade | |
| `service_id` | FK, restrict | |
| `frequency` | enum(`weekly`,`biweekly`,`monthly`) | |
| `starts_on` | date | |
| `ends_on` | date nullable | |
| `occurrences` | unsignedSmallInteger nullable | max 12 |
| `status` | enum(`active`,`paused`,`ended`) | |
| `timestamps` | | |

### `bookings`

| Column | Type | Notes |
|--------|------|-------|
| `reference` | string(24) unique | `KC-YYYY-000123` |
| `series_id` | FK → booking_series nullable, nullOnDelete | |
| `customer_id` | FK → users, cascade | `DomainGuard`: must not equal `vendor_profile.user_id` |
| `vendor_profile_id` | FK, cascade | |
| `service_id` | FK, restrict | |
| `status` | enum(`requested`,`awaiting_payment`,`confirmed`,`in_progress`,`completion_pending`,`completed`,`disputed`,`cancelled`,`cancelled_after_arrival`,`declined`) | default `requested`, indexed |
| `scheduled_at`, `ends_at` | datetime | indexed with vendor |
| `duration_minutes` | unsignedSmallInteger | snapshot |
| `price_model` | enum(`fixed`,`hourly`,`quote`) | snapshot |
| `quoted_price` | unsignedBigInteger nullable | vendor-set for `quote` |
| `addons_total` | unsignedBigInteger default 0 | |
| `total_amount` | unsignedBigInteger nullable | final agreed amount |
| `customer_notes` | text nullable | |
| `vendor_notes` | text nullable | |
| `address_line`, `area`, `district` | string | **snapshot** — address edits must not rewrite history |
| `lat`, `lng` | decimal(10,7) nullable | |
| `confirmed_at`, `started_at`, `completed_at` | timestamp nullable | |
| `payment_expires_at` | timestamp nullable | set on `awaiting_payment`; `bookings:expire-unpaid` adds 5m grace buffer |
| `arrival_otp_hash` | string nullable | 6-digit CSPRNG arrival OTP hash (max 5 attempts, `[slot-2h, slot+4h]`). **Implementation note:** because `PAGES.md` #27 re-displays the OTP on customer Booking Detail, pair with `arrival_otp_encrypted` (`encrypted` cast) **or** use encrypted storage verified with `hash_equals()` — a one-way hash alone cannot be re-displayed after page reload |
| `arrival_attempts` | tinyint unsigned default 0 | lockout at 5 |
| `arrival_locked_at` | timestamp nullable | |
| `arrival_method` | enum(`otp`,`photo_fallback`) nullable | proves physical arrival only (never completion) |
| `arrival_verified_at` | timestamp nullable | |
| `completion_submitted_at` | timestamp nullable | starts 48h confirm/dispute window |
| `completion_verified_at` | timestamp nullable | |
| `completion_verification_method` | enum(`client_confirmed`,`auto_timeout`,`admin_resolved`) nullable | |
| `completion_notes` | text nullable | vendor completion summary |
| `cancelled_at` | timestamp nullable | |
| `cancelled_by` | FK → users nullable | |
| `cancellation_reason` | text nullable | |
| `declined_at` | timestamp nullable | |
| `declined_reason` | text nullable | |
| `rescheduled_count` | tinyint unsigned default 0 | |
| `timestamps` | | |

Indexes: `(vendor_profile_id, scheduled_at)`, `(customer_id, status, scheduled_at)`, `(status, scheduled_at)`.

**Overlap invariant:** MySQL cannot express range exclusion. Enforce inside a transaction: `SELECT ... FOR UPDATE` the vendor profile row, re-check overlapping active bookings (`requested|awaiting_payment|confirmed|in_progress|completion_pending|disputed`), then insert; on SQLite tests use `DB::transaction` (note: SQLite `:memory:` ignores `FOR UPDATE`, so validate real concurrency against MySQL/MariaDB in CI/staging). Do **not** put an unconditional `unique(vendor_profile_id, scheduled_at)` index on `bookings`, because it would block re-booking a slot after cancellation or decline.

### `booking_proposals`

| Column | Type | Notes |
|--------|------|-------|
| `booking_id` | FK, cascade | |
| `proposed_by` | FK → users | vendor or customer on reschedule |
| `scheduled_at`, `ends_at` | datetime | |
| `status` | enum(`pending`,`accepted`,`rejected`,`expired`) | |
| `responded_at` | timestamp nullable | |
| `created_at`, `updated_at` | | index(`booking_id`,`status`) |

### `booking_addons`

| Column | Type | Notes |
|--------|------|-------|
| `booking_id` | FK, cascade | |
| `service_addon_id` | FK → service_addons nullable, nullOnDelete | |
| `name` | string(100) | snapshot |
| `price` | unsignedBigInteger | snapshot |
| `duration_minutes` | unsignedSmallInteger | snapshot |
| `timestamps` | | |

### `booking_status_histories`

| Column | Type | Notes |
|--------|------|-------|
| `booking_id` | FK, cascade | |
| `from_status` | string(32) nullable | wide enough for `cancelled_after_arrival` (23 chars) |
| `to_status` | string(32) | wide enough for `cancelled_after_arrival` (23 chars) |
| `changed_by` | FK → users nullable | system = null |
| `note` | string(255) nullable | |
| `created_at` | timestamp | append-only |

---

## Phase 6

### `platform_settings`

| Column | Type | Notes |
|--------|------|-------|
| `key` | string(80) unique | e.g. `commission_rate` |
| `value` | json | typed read in a `Setting` service |
| `group` | string(40) | `payments`, `booking`, `notifications` |
| `updated_by` | FK → users nullable | |
| `timestamps` | | |

Seeded keys: `commission_rate` (0.10), `platform_vat_rate` (0.00), `cancellation_window_hours` (24), `reminder_lead_hours` (24), `payout_hold_days` (3), `new_vendor_payout_hold_days` (7), `high_value_hold_threshold` (1500000), `high_value_hold_days` (14), `payout_approval_threshold` (2500000), `payment_window_hours` (2), `completion_window_hours` (48), `late_cancel_fee_pct` (20), `visit_fee_amount` (30000), `no_show_grace_minutes` (30).

### `payments`

| Column | Type | Notes |
|--------|------|-------|
| `booking_id` | FK, restrictOnDelete | indexed; never hard-delete financial history |
| `reference` | string(32) unique | internal `tran_id` |
| `idempotency_key` | string(64) unique nullable | prevents duplicate initiations |
| `type` | enum(`full`,`supplemental`,`refund`,`chargeback_debit`) | |
| `gateway` | enum(`sslcommerz`,`bkash`,`nagad`,`manual`) | |
| `gateway_reference` | string(120) nullable unique | unique when present (`->nullable()->unique()`) |
| `bank_tran_id` | string(120) nullable | required by SSLCommerz Refund API |
| `val_id` | string(120) nullable | SSLCommerz validation ID |
| `amount` | unsignedBigInteger | poisha, customer-paid amount (never compare `store_amount` to booking total) |
| `store_amount` | unsignedBigInteger nullable | net amount settled by SSLCommerz after MDR |
| `gateway_fee` | unsignedBigInteger default 0 | `amount - store_amount` |
| `commission_rate_snapshot` | decimal(5,4) nullable | immutable snapshot for proportional refund reversals |
| `refunded_amount_total` | unsignedBigInteger default 0 | cumulative confirmed refunds on parent row |
| `currency` | char(3) default `BDT` | |
| `status` | enum(`pending`,`paid`,`duplicate_captured`,`captured_after_expiry`,`held`,`settled`,`partially_refunded`,`refunded`,`failed`,`cancelled`,`chargeback_pending`,`charged_back`) | indexed |
| `refund_status` | enum(`refund_pending`,`refund_processing`,`refund_succeeded`,`refund_failed`) nullable | populated on `type = refund` rows (outbox async lifecycle) |
| `refund_ref_id` | string(120) nullable | SSLCommerz `refund_ref_id` |
| `platform_fee` | unsignedBigInteger default 0 | commission snapshotted at capture |
| `vendor_amount` | unsignedBigInteger nullable | remaining net vendor entitlement |
| `parent_payment_id` | FK → payments nullable, restrictOnDelete | refunds/chargebacks point at original |
| `paid_at`, `settled_at`, `payout_eligible_at` | timestamp nullable | |
| `failed_reason` | string(255) nullable | |
| `gateway_payload` | json nullable | raw callback snapshot, for audit only |
| `timestamps` | | index(`(booking_id, status)`) |

**State machine (hardened — see `.planning/PAYMENT-LIFECYCLE-DESIGN.md`):** `pending → paid` (only via verified IPN or `sslcommerz:reconcile` while `booking.status = awaiting_payment`); `pending → duplicate_captured` (auto-refund if another `full` payment already `paid`); `pending → captured_after_expiry` (auto-refund if booking cancelled/expired); `pending → failed|cancelled` (retryable with new `tran_id`); `paid → held|settled|partially_refunded|refunded`; `held → settled|partially_refunded|refunded`; `settled → partially_refunded|refunded|chargeback_pending`; `chargeback_pending → settled|charged_back`. Enforce `SUM(active refunds) <= original.amount` inside `lockForUpdate()`. `partially_refunded` rows remain eligible for payout on their **remaining undisputed vendor share** only.

### `payment_events`

| Column | Type | Notes |
|--------|------|-------|
| `payment_id` | FK → payments nullable, restrictOnDelete | indexed |
| `gateway` | string(30) | `sslcommerz`, etc. |
| `event_type` | string(60) | `session_created`, `ipn_received`, `validation_ok`, `reconcile_check`, `refund_api`, `duplicate_alert` |
| `event_key` | string(120) unique | idempotency key |
| `signature_valid` | boolean nullable | raw-POST `verify_sign` result |
| `payload` | json | immutable raw payload |
| `processed_at` | timestamp nullable | |
| `created_at` | timestamp | append-only |

### `vendor_ledger_entries`

| Column | Type | Notes |
|--------|------|-------|
| `vendor_profile_id` | FK, restrictOnDelete | indexed |
| `booking_id` | FK nullable, restrictOnDelete | |
| `payment_id` | FK nullable, restrictOnDelete | |
| `vendor_payout_id` | FK nullable, restrictOnDelete | |
| `entry_type` | enum(`payment_earned`,`commission_fee`,`refund_reversal`,`commission_reversal`,`chargeback_debit`,`payout_disbursed`,`payout_reversal`,`manual_adjustment`) | |
| `amount_signed` | **bigInteger** | **signed** poisha (`+` credit, `-` debit); supports negative carry-forward deficits |
| `idempotency_key` | string(120) unique | prevents duplicate ledger postings |
| `available_at` | timestamp nullable | enforces risk-tiered hold windows (3/7/14d) |
| `note` | string(255) nullable | |
| `created_at` | timestamp | append-only |

Index: `(vendor_profile_id, available_at, entry_type)`.

### `booking_change_orders`

| Column | Type | Notes |
|--------|------|-------|
| `booking_id` | FK → bookings, cascade | indexed; enforce max 1 `pending` per booking |
| `proposed_by` | FK → users | vendor |
| `description` | text | scope-change justification |
| `amount` | unsignedBigInteger | supplemental charge in poisha |
| `photo_path` | string nullable | private disk |
| `status` | enum(`pending`,`approved`,`paid`,`rejected`,`expired`,`cancelled`) | default `pending`, indexed |
| `payment_id` | FK → payments nullable, restrictOnDelete | linked `supplemental` payment |
| `expires_at` | timestamp | auto-expired by `change-orders:expire` |
| `responded_at` | timestamp nullable | |
| `timestamps` | | |

### `credit_notes`

| Column | Type | Notes |
|--------|------|-------|
| `booking_id` | FK, restrictOnDelete | |
| `invoice_id` | FK → invoices, restrictOnDelete | original immutable invoice |
| `payment_id` | FK → payments, restrictOnDelete | linked `refund_succeeded` row |
| `number` | string(24) unique | `KC-CN-2026-000123` |
| `path` | string | private disk PDF (mPDF `useOTL => 0xFF`) |
| `amount`, `commission_reversal` | unsignedBigInteger | snapshot |
| `issued_at` | timestamp | |
| `timestamps` | | |

### `vendor_payout_accounts`

| Column | Type | Notes |
|--------|------|-------|
| `vendor_profile_id` | FK, cascade | indexed |
| `method` | enum(`bkash`,`nagad`,`bank`) | |
| `account_name` | string(150) | |
| `account_number_encrypted` | text | encrypted cast; masked in UI |
| `bank_name`, `branch_name` | string(120) nullable | required for `bank` |
| `is_default` | boolean default false | |
| `verified_at` | timestamp nullable | Phone OTP + password verified |
| `cooling_until` | timestamp nullable | **48h** payout cooling hold after edits |
| `timestamps` | | |

### `invoices`

| Column | Type | Notes |
|--------|------|-------|
| `booking_id` | FK, restrictOnDelete | never hard-delete issued financial documents |
| `payment_id` | FK → payments nullable, restrictOnDelete | |
| `number` | string(24) unique | `KC-INV-2026-000123` |
| `path` | string | private disk; served authorized |
| `subtotal`, `platform_fee`, `total` | unsignedBigInteger | snapshot |
| `issued_at` | timestamp | |
| `timestamps` | | index(`booking_id`) |

### `vendor_payouts`

| Column | Type | Notes |
|--------|------|-------|
| `vendor_profile_id` | FK, restrictOnDelete | never hard-delete payout history |
| `period_start`, `period_end` | date | |
| `gross_amount`, `commission_amount` | unsignedBigInteger | |
| `adjustments_amount` | bigInteger default 0 | refunds can be negative |
| `net_amount` | unsignedBigInteger | disbursed amount (`0` when deficit carried forward) |
| `carry_forward_deficit` | bigInteger default 0 | negative ledger balance carried to next batch |
| `status` | enum(`pending`,`awaiting_approval`,`processing`,`paid`,`failed`,`held_compliance`,`cancelled`) | |
| `payout_rail` | enum(`simulated_ledger`,`bkash_b2c`,`nagad_b2c`,`beftn`,`npsb`) | default `simulated_ledger` |
| `requested_by` | FK → users nullable, nullOnDelete | maker |
| `approved_by` | FK → users nullable, nullOnDelete | checker (must differ from `requested_by` above threshold) |
| `paid_at` | timestamp nullable | |
| `reference` | string(40) nullable | simulated or real bank/MFS ref |
| `timestamps` | | unique(`vendor_profile_id`,`period_start`,`period_end`) |

### `payout_items`

| Column | Type | Notes |
|--------|------|-------|
| `vendor_payout_id` | FK, cascade | |
| `payment_id` | FK → payments, restrict | |
| `amount` | unsignedBigInteger | |
| `timestamps` | | unique(`payment_id`) — one settlement payout allocation per `full`/`supplemental` payment |

---

## Phase 7

### `reviews`

| Column | Type | Notes |
|--------|------|-------|
| `booking_id` | FK, cascade, **unique** | one review per booking |
| `customer_id` | FK → users, cascade | `DomainGuard`: must not equal `vendor_profile.user_id` |
| `vendor_profile_id` | FK, cascade | indexed with status |
| `rating` | tinyint unsigned | 1–5, enforced |
| `comment` | text nullable | max 1,500 |
| `photos` | json nullable | max 5 paths |
| `status` | enum(`pending`,`published`,`hidden`) | default `pending` |
| `vendor_response` | text nullable | one response |
| `vendor_responded_at` | timestamp nullable | |
| `moderation_reason` | text nullable | required when hidden |
| `moderated_by` | FK → users nullable | |
| `flag_score` | decimal(4,3) nullable | reserved for the AI stretch goal |
| `timestamps` | | index(`vendor_profile_id`,`status`) |

### `messages`

| Column | Type | Notes |
|--------|------|-------|
| `booking_id` | FK, cascade | |
| `sender_id` | FK → users, cascade | |
| `body` | text nullable | either body or attachment |
| `attachment_path` | string nullable | private disk |
| `attachment_name` | string(190) nullable | |
| `read_at` | timestamp nullable | per-recipient read tracking |
| `timestamps` | | index(`(booking_id, created_at)`) |

### `notifications`

| Column | Type | Notes |
|--------|------|-------|
| `user_id` | FK, cascade | |
| `type` | string(80) | `booking.confirmed`, `payment.received` |
| `title` | string(140) | |
| `body` | string(400) | |
| `data` | json nullable | deep-link payload |
| `channel` | enum(`in_app`,`email`,`sms`) | delivery record |
| `read_at` | timestamp nullable | |
| `created_at` | timestamp | |

Index: `(user_id, read_at, created_at)`.

### `notification_preferences`

| Column | Type | Notes |
|--------|------|-------|
| `user_id` | FK, cascade | |
| `event` | string(60) | matches notification type |
| `email` | boolean default true | |
| `sms` | boolean default false | |
| `in_app` | boolean default true | |
| `timestamps` | | unique(`user_id`,`event`) |

---

## Phase 8

### `disputes`

| Column | Type | Notes |
|--------|------|-------|
| `reference` | string(24) unique | `KC-DSP-000123` |
| `booking_id` | FK, cascade | |
| `raised_by` | FK → users | |
| `against_id` | FK → users nullable | counterparty |
| `type` | enum(`service_quality`,`no_show`,`refund_request`,`payment_issue`,`other`) | |
| `reason` | string(120) | |
| `description` | text | |
| `status` | enum(`open`,`under_review`,`resolved`,`rejected`) | indexed |
| `assigned_to` | FK → users nullable | support/admin (`DomainGuard`: cannot be a party) |
| `resolution` | text nullable | required to resolve |
| `refund_amount` | unsignedBigInteger nullable | |
| `resolved_by` | FK → users nullable | |
| `resolved_at` | timestamp nullable | |
| `timestamps` | | index(`status`,`created_at`) |

### `dispute_events`

| Column | Type | Notes |
|--------|------|-------|
| `dispute_id` | FK, cascade | |
| `actor_id` | FK → users nullable | |
| `type` | enum(`comment`,`status_change`,`refund`,`internal_note`) | |
| `body` | text | |
| `is_internal` | boolean default false | hidden from the parties |
| `created_at` | timestamp | |

### `content_reports`

| Column | Type | Notes |
|--------|------|-------|
| `reporter_id` | FK → users, cascade | |
| `reportable_type` | string(120) | morph alias |
| `reportable_id` | unsignedBigInteger | |
| `reason` | string(60) | |
| `description` | text nullable | |
| `status` | enum(`open`,`dismissed`,`actioned`) | |
| `handled_by` | FK → users nullable | |
| `handled_at` | timestamp nullable | |
| `timestamps` | | index(`(status, created_at)`) |

### `user_flags`

| Column | Type | Notes |
|--------|------|-------|
| `user_id` | FK → users, cascade | |
| `type` | enum(`no_show`,`late_cancel`,`abuse`,`payment_failure`) | |
| `severity` | tinyint unsigned default 1 | |
| `booking_id` | FK → bookings nullable, nullOnDelete | |
| `note` | string(255) nullable | |
| `resolved_at` | timestamp nullable | |
| `created_at` | timestamp | index(`user_id`,`type`) |

---

## Phase 9

### `vendor_stats`

| Column | Type | Notes |
|--------|------|-------|
| `vendor_profile_id` | FK, unique, cascade | |
| `completed_bookings` | unsignedInteger default 0 | |
| `cancelled_bookings` | unsignedInteger default 0 | |
| `acceptance_rate` | decimal(5,4) default 0 | accepted ÷ requested |
| `completion_rate` | decimal(5,4) default 0 | completed ÷ confirmed |
| `avg_response_minutes` | unsignedInteger nullable | first reply to booking request |
| `rating_avg` | decimal(3,2) default 0 | published verified reviews |
| `rating_count` | unsignedInteger default 0 | |
| `last_computed_at` | timestamp | nightly job |
| `timestamps` | | |

### `ai_model_runs`

| Column | Type | Notes |
|--------|------|-------|
| `version` | string(40) unique | `v1-2026-12-01` |
| `trained_at` | timestamp | |
| `training_rows` | unsignedInteger | |
| `ndcg_at_10` | decimal(6,4) | model score |
| `baseline_ndcg_at_10` | decimal(6,4) | rating-only baseline |
| `features` | json | feature names + learned weights |
| `artifact_path` | string | `storage/app/ai/model-v1.json` |
| `created_at` | timestamp | |

### `search_queries`

| Column | Type | Notes |
|--------|------|-------|
| `user_id` | FK → users nullable, nullOnDelete | |
| `query` | string(255) | |
| `filters` | json nullable | |
| `result_count` | unsignedInteger | |
| `clicked_vendor_profile_id` | FK → vendor_profiles nullable | first click only |
| `created_at` | timestamp | index(`created_at`), index(`query`) |

---

## Phase 10

### `vendor_views`

| Column | Type | Notes |
|--------|------|-------|
| `vendor_profile_id` | FK, cascade | |
| `viewer_id` | FK → users nullable, nullOnDelete | null for guests; skip insert when `viewer_id === vendor_profile.user_id` |
| `ip_hash` | string(64) | dedupes guests without storing IP |
| `viewed_at` | date | |
| `created_at` | timestamp | index(`vendor_profile_id`,`viewed_at`) |

### `vendor_daily_stats`

| Column | Type | Notes |
|--------|------|-------|
| `vendor_profile_id` | FK, cascade | |
| `date` | date | |
| `views` | unsignedInteger default 0 | |
| `bookings_requested` | unsignedInteger default 0 | |
| `bookings_completed` | unsignedInteger default 0 | |
| `gross_earnings` | unsignedBigInteger default 0 | settled payments only |
| `timestamps` | | unique(`vendor_profile_id`,`date`) |

---

## Relationship summary

```
users 1─1 vendor_profiles 1─* vendor_documents
                         1─* vendor_categories *─1 categories
                         1─* vendor_service_areas
                         1─* portfolio_items
                         1─* services 1─* service_addons
                         1─* vendor_availability
                         1─* availability_blocks
                         1─* bookings
                         1─1 vendor_stats
                         1─* vendor_payouts 1─* payout_items

users 1─* user_addresses
users 1─* otp_codes
users 1─* favorites *─1 vendor_profiles
users 1─* notifications
users 1─* notification_preferences

categories 1─* categories (parent_id)
categories 1─* services

bookings *─1 booking_series
bookings 1─* booking_proposals
bookings 1─* booking_addons
bookings 1─* booking_status_histories
bookings 1─* booking_change_orders
bookings 1─* payments 1─* payment_events
bookings 1─* payments 1─1 invoices 1─* credit_notes
bookings 1─1 reviews
bookings 1─* messages
bookings 1─* disputes 1─* dispute_events

vendor_profiles 1─* vendor_ledger_entries
vendor_profiles 1─* vendor_payout_accounts
payments *─1 payments (parent_payment_id, refunds)
users 1─* audit_logs (actor)
```

## Factory & seeder plan

Seeders run incrementally in phase order via `DatabaseSeeder`:

- **Phase 1 — `RoleUserSeeder`**: Spatie staff roles/permissions (`admin`, `support`; `permission:cache-reset`) + 4 demo accounts (`admin@kachei-internal.test`, `support@kachei-internal.test`, `client@kachei.test`, `vendor@kachei.test`).
- **Phase 2 — `VendorSeeder`**: sample approved & pending `vendor_profiles` with service areas and portfolio items.
- **Phase 3 — `CategorySeeder`**: 2-level category tree (at least 3 parent/leaf categories; expands toward 18 categories for demo density) + vendor category approvals and sample services.
- **Phase 5 — `BookingSeeder`**: sample bookings across lifecycle statuses (`requested`, `awaiting_payment`, `confirmed`, `in_progress`, `completion_pending`, `completed`, `cancelled`, `declined`).
- **Phase 6 — `PlatformSettingSeeder` + `PaymentSeeder`**: seeded `platform_settings` keys plus sample payments, `payment_events`, `vendor_ledger_entries`, and payouts.
- **Phase 7 — `ReviewSeeder`**: sample published/pending/hidden verified-booking reviews.
- **Phase 8 — `DisputeSeeder`**: sample open/under-review/resolved disputes with `dispute_events`.
- **Phase 10 — `AnalyticsSeeder`**: sample `vendor_views` and 120 days of `vendor_daily_stats` for dashboard/export verification.

Each model introduced in Phases 1–10 ships with a matching Eloquent factory for Pest feature/unit tests.

| Seeder | Produces |
|--------|----------|
| `RoleUserSeeder` | 1 `admin`, 1 `support` (both `account_type = staff`, Spatie roles assigned, `php artisan permission:cache-reset` run), 5 marketplace clients, 8 marketplace users with `vendor_profiles` (mixed `verification_status` and `operational_status`) |
| `CategorySeeder` | 6 top-level categories, 3 subcategories each (18 total) |
| `VendorSeeder` | Approved profiles with docs, areas, portfolio, 2–4 services + add-ons, weekly availability |
| `BookingSeeder` | ~60 bookings across every status, spread over 90 days, with histories and proposals |
| `PaymentSeeder` | Upfront payments, settled payouts, 2 refunds, 2 failed attempts |
| `ReviewSeeder` | Published/pending/hidden reviews across vendors |
| `DisputeSeeder` | 3 open, 2 resolved disputes with events |
| `AnalyticsSeeder` | 120 days of `vendor_views` + `vendor_daily_stats` |
| `DemoSeeder` | Orchestrates all of the above; `php artisan db:seed --class=DemoSeeder` |

Factories: `UserFactory` (states: `staff`, `suspended`, `banned`), `UserAddressFactory`, `VendorProfileFactory` (states: `pending`, `approved`, `rejected`, `suspended`), `VendorDocumentFactory`, `CategoryFactory`, `ServiceFactory` (states: `fixed`, `hourly`, `quote`), `BookingFactory` (states per status), `PaymentFactory`, `ReviewFactory`, `MessageFactory`, `DisputeFactory`.

## Package impact

The server-rendered Blade/HTML/CSS frontend adds **no frontend framework package**: it reuses the existing `tailwindcss ^4`, `@tailwindcss/vite ^4`, `vite ^8`, and `laravel-vite-plugin ^3.2`, with minimal vanilla JS in `resources/js/app.js` and inline SVG icons. Approved additions:

| Package | Purpose | Phase |
|---------|---------|-------|
| `laravel/fortify ^1.45` | Headless auth engine (login/logout, password reset, email verification, and **2FA**). Uses the existing `users`, `sessions`, `password_reset_tokens` tables plus the 2FA columns (`two_factor_secret`, `two_factor_recovery_codes`, `two_factor_confirmed_at`). Enforced for `staff` via middleware. | 1 |
| `spatie/laravel-permission` | Staff-only RBAC (`admin`, `support`) with 8–12 coarse permissions max. Never used for marketplace client/vendor capabilities. | 1 |
| `leaflet` (npm) | Map view with OpenStreetMap tiles (D3) | 4 |
| `mccarlosen/laravel-mpdf` | PDF invoices/reports with `useOTL => 0xFF` for Bangla conjunct shaping (D8) | 6 |
| `league/csv` | CSV export | 10 |
| `intervention/image` | Vendor photo/document thumbnails | 2 |

Everything else uses Laravel core (`Http`, `Queue`, `Cache`, `Artisan`, `Storage`).
