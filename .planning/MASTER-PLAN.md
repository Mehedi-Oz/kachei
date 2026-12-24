# Kachei — Master Build Plan

**Status:** Planning + Phase 00.1 complete; early Phase 1 packages and base migrations are installed (`laravel/fortify:^1.45`, `spatie/laravel-permission:^8.6`, `pestphp/pest:^5.4`, `users`, Fortify 2FA columns, unused `passkeys`, Spatie `permission_tables`). No domain code or Phase 1–10 migrations exist yet.
**Companion documents:** `.planning/REQUIREMENTS.md` (123 features), `.planning/ROADMAP.md` (10 phases + Phase 00.1), `.planning/PAGES.md` (102 screens), `.planning/DATA-MODEL.md` (42 domain tables + `users`), `.planning/PAYMENT-LIFECYCLE-DESIGN.md` (hardened payment architecture).

This document is the reviewable summary. All 10 phases now have executable `PLAN.md` files in `.planning/phases/01-*` through `.planning/phases/10-*`.

---

## 1. How to read this

- **Phase** = a shippable slice. Each ends with a runnable app and passing tests.
- **Done when** = observable behaviour, not "code written".
- **Migrations** = tables introduced; full columns live in `.planning/DATA-MODEL.md`.
- **Pages** = screen numbers from `.planning/PAGES.md`.
- **Decisions needed** = things I should not choose for you.

## 2. Locked decisions

| Area | Decision |
|------|----------|
| Backend | Laravel 13, PHP 8.3+, Pest 5 |
| Frontend | Server-rendered Blade templates + plain HTML/CSS + Tailwind 4 + minimal vanilla JS (no Inertia, Vue, React, Livewire, or SPA) |
| Identity & Accounts | Single `users` table + `account_type` (`marketplace` \| `staff`) + `status` (`active` \| `suspended` \| `banned`). Every `marketplace` user has client capability by default; vendor capability is a verified `vendor_profiles` record. `intended_type` tracks initial signup intent only (never used for authorization). Normalized lowercase email & E.164 phone enforced before uniqueness checks |
| Staff Authorization | Scoped `spatie/laravel-permission` strictly for `account_type = staff` (`admin`, `support`) with 8–12 coarse permissions max — never used for marketplace client/vendor checks |
| Staff Security | Dedicated corporate-style emails (e.g. `@kachei-internal`), never self-registered, and mandatory 2FA enforced via `EnsureStaffTwoFactorEnabled` |
| Money | Integer poisha, BDT only |
| Payments | SSLCommerz sandbox first; bKash/Nagad behind the same interface |
| Payouts | Simulated ledger, no real disbursement |
| AI flagship | Smart vendor matching, evaluated with NDCG@10 vs a rating baseline |
| Authorization | `CheckAccountStatus` + `EnsureAccountType` + `EnsureHasVendorProfile` (for non-onboarding vendor workspace routes) + `DomainGuard` + Policies + Form Requests + staff-only Spatie permissions — never UI hiding or active dashboard mode |
| Tests | Pest feature tests per phase; no phase ships without them |

## 3. Resolved decisions (locked for planning)

| # | Decision | Choice | Notes |
|---|----------|--------|-------|
| D1 | Auth backend | Laravel Fortify (headless) + app-owned Blade views | Fortify owns login/logout, password reset, email verification, and **2FA** (`confirm => true`, `confirmPassword => true`). Registration, phone OTP, `account_type`, account status, and settings stay app-owned. Route ownership and collision rules: `phases/01-foundation-auth-roles/01-01-PLAN.md` §1.2–1.3 |
| D2 | UI component approach | Hand-rolled Tailwind 4 Blade components + plain HTML/CSS | Zero licensing cost, reusable Blade components with `@props`/attribute bags, standard HTML forms, and minimal vanilla JS progressive enhancement |
| D3 | Map provider | Leaflet + OpenStreetMap | Free, no API key or billing required |
| D4 | SMS provider | `SmsDriver` interface + `LogSmsDriver` | Log driver in dev/test; pluggable BD gateway or Twilio adapter for production |
| D5 | Category approval | Per-category vendor approval (`vendor_categories`) | Admins approve which categories each vendor is verified to serve |
| D6 | AI training data | Synthetic seeded history + live booking outcomes | Offline NDCG@10 evaluation works immediately on seeded data and scales to real bookings |
| D7 | Default locale | English (`en`) default with Bangla (`bn`) toggle | Use `{{ __('English text') }}` / `__('English text', [...])` everywhere from Phase 1; add Bangla translations in a single `lang/bn.json` (no `lang/en/*.php` key files) |
| D8 | Invoice/report PDF engine | `mccarlosen/laravel-mpdf` | Pure PHP with `useOTL => 0xFF` for Bangla conjunct shaping (DomPDF breaks Bengali text) |
| D9 | Staff RBAC | `spatie/laravel-permission` (staff-only) | Strictly for `account_type = staff` (`admin`, `support`), 8–12 coarse permissions max; always run `php artisan permission:cache-reset` after seeding/mutating roles |
| D10 | Self-dealing & Staff Isolation | Shared `App\Support\DomainGuard` | Blocks `staff` from creating `vendor_profiles`; enforces `client_id !== vendor.user_id` on bookings, reviews, chats, and disputes; blocks staff from being assigned to or acting on disputes/verifications where they are a party |

---

## 4. Phase 0 — Project setup (before Phase 1)

- [x] Approve D1–D10 for planning
- [x] Install approved Composer packages for Phase 1: `laravel/fortify:^1.45` and `spatie/laravel-permission:^8.6` (already in `composer.json`); reuse existing Tailwind 4/Vite tooling — no frontend framework packages
- [ ] Configure `.env`: database, queue driver, mail driver, SMS log driver, filesystem disks (`public`, `private`)
- [ ] Create storage disks: `private` (NID/trade licence documents, invoices, review photos) and `public` (avatars, portfolio images)
- [ ] Set app timezone to UTC, display timezone Asia/Dhaka at the edge
- [ ] Set up Pest config, a test database, and a base `TestCase` helper for acting as `marketplace` (client/vendor) and `staff` (`admin`/`support`, with 2FA confirmed)
- [ ] Set up CI: `pint --test`, `pest`, `npm run build`
- [ ] Keep `resources/js/app.js` as a small vanilla progressive-enhancement entry

---

## 5. Phase 1 — Foundation, Auth & Roles

**Goal:** a working shell with one `users` identity (`account_type`: `marketplace` | `staff`), staff-only Spatie roles (`admin`, `support`), enforced staff 2FA, account-level suspension/ban with session invalidation, and `DomainGuard`.

**Deliverables**
- Server-rendered Blade app shell, five layouts, shared Blade component set
- Marketplace registration (default client capability + vendor onboarding path — public registration can never assign `staff`), login, logout, password reset, email verification
- Mandatory 2FA setup page and enforcement middleware for `staff` (optional for `marketplace`)
- Phone OTP verification with expiry, attempt limits, and resend cooldown
- `CheckAccountStatus`, `EnsureAccountType`, `EnsureStaffTwoFactorEnabled`, and `DomainGuard`
- Address book, profile settings, active session invalidation on ban
- Branded 403/404/419/500/503 pages
- Demo seeder for `marketplace` and `staff` accounts (with `php artisan permission:cache-reset`)

**Migrations:** `users` (alter: `account_type`, `status`, Fortify 2FA columns), `user_addresses`, `otp_codes`, Spatie `permission_tables`

**Backend work**
1. `AccountType`, `AccountStatus`, and `OtpPurpose` enums + `User` casts, relationships, `invalidateSessions()`, and `redirectHomeRoute()`
2. `EnsureAccountType`, `CheckAccountStatus`, and `EnsureStaffTwoFactorEnabled` (excluding `auth.two-factor.setup`, `/user/two-factor-*`, `/user/confirm-password`, and `logout`)
3. `App\Support\DomainGuard` enforcing staff isolation and `client_id !== vendor.user_id`
4. Fortify auth engine (with 2FA enabled) wired to app-owned Blade views; `EnsureAccountIsActive` login pipeline action
5. `OtpService`: generate, hash, verify, consume; `SmsDriver` interface + `LogSmsDriver`
6. Rate limiters: `register`, `login`, `otp-send`, `otp-verify`
7. `AddressService` enforcing one default per user (transactional swap)
8. Policies: `UserPolicy` (self-update), `UserAddressPolicy` (own address rows only)
9. `RoleUserSeeder` + `DemoSeeder` (resets Spatie permission cache)
10. Error page handlers

**Tests (feature)**
- Public registration creates `marketplace` only; `account_type=staff` or `role=admin` in payload is ignored/rejected
- Unverified email cannot reach authenticated pages
- OTP: valid, expired, wrong code, sixth attempt, resent code invalidates old one
- `marketplace` hitting `/admin/*` or `/support/*` gets 403
- `staff` without `two_factor_confirmed_at` is redirected to `/two-factor/setup` without infinite loops
- Suspended/banned user is blocked at login with reason; banning an active user deletes their `sessions` rows and blocks the next request via `CheckAccountStatus`
- `DomainGuard` blocks `staff` from creating a `vendor_profiles` record
- Address default swap keeps exactly one default
- Password reset token is single-use and expires

---

## 6. Phase 2 — Vendor Profiles & Verification

**Goal:** a `marketplace` user can present a complete, document-verified `vendor_profiles` business identity on private storage that an admin can approve, with vendor suspension kept orthogonal to verification status.

**Deliverables**
- 4-step Phase 2 onboarding wizard (business info → service area → documents → review/submit; phone verification required before submit)
- `EnsureHasVendorProfile` (`has_vendor_profile`) gating non-onboarding `/vendor/*` workspace routes
- Private document storage (`serve => false`) with authorized streaming and `document.viewed` audit logging
- Admin verification queue (`approve` / `reject` with reason / resubmit) and verified badge
- Orthogonal vendor suspension (`vendor_profiles.operational_status`: `active` | `suspended`), never overwriting `verification_status` or affecting client capabilities
- Portfolio gallery, vendor profile settings, public preview, and slug-bound public profile

**Migrations:** `vendor_profiles`, `vendor_documents`, `audit_logs` (moved up from Phase 6 so NID reads and verification decisions are logged from day one), `vendor_service_areas`, `portfolio_items`

**Backend work**
1. `VerificationStatus`, `OperationalStatus`, and `DocumentType` enums + `VendorProfile` (`canAcceptBookings()`, `approved()`, `operational()` scopes)
2. `EnsureHasVendorProfile` middleware + `routes/vendor.php` onboarding vs workspace split
3. `VendorOnboardingService`, `VendorVerificationService`, and `VendorSuspensionService`
4. `AuditLogService::record()` + `VendorDocumentPolicy` (owner or `verify-vendors` permission; every download logs `document.viewed`)
5. `PortfolioItemPolicy` + `Public\VendorProfileController` (`{vendor:slug}`) + `VendorSeeder`

**Frontend work:** pages 6, 46–48, 51, 52, 60, 66, 67, 69, 73, 74

**Tests**
- `staff` blocked from creating `vendor_profiles` via `DomainGuard`
- Unverified/suspended vendor cannot accept bookings; vendor suspension leaves client capabilities and `verification_status` intact
- Other customers/vendors get 403 downloading private vendor documents; owner and admin succeed and write `document.viewed`
- Rejected vendor sees reason and can resubmit; support agent gets 403 on verification approve/reject

**Done when**
1. Marketplace user completes Phase 2 onboarding on mobile and reaches `pending` review
2. Admin views documents from private disk and approves/rejects with audit trail
3. Rejected vendor can resubmit; approved vendor shows verified badge
4. Suspending a vendor pauses vendor operations without affecting client capabilities

## 7. Phase 3 — Service Catalog

**Goal:** admin-managed categories and vendor-priced services that everything downstream browses and books.

**Deliverables**
- Two-level category tree with ordering and active state
- Vendor service CRUD with fixed / hourly / quote pricing
- Add-ons, duration, activation
- Category pages and service moderation list
- Category-level vendor approval (per D5)

**Migrations:** `categories`, `services`, `service_addons`, `vendor_categories`

**Backend work**
1. `CategoryTree` service (nested read, depth guard, reorder)
2. `CategoryPolicy` (admin only), `ServicePolicy` (owning vendor)
3. Validation rules per price type (`fixed` needs a price, `hourly` needs a rate, `quote` forbids prices)
4. Delete guard: refuse category deletion while services reference it, return the count
5. `ServiceQuery` builder for category listings (approved vendors only)
6. `vendor_categories` approval flow (if D5 = per-category)
7. Reordering endpoint with transactional sort indexes

**Frontend work:** pages 3, 4, 57–59, 79, 80; category tree editor; price-model form that changes fields by type

**Tests**
- Depth-3 category creation is rejected
- Deleting a used category returns 409 with a blocking count
- Quote service with a price fails validation
- Vendor cannot publish under an unapproved category
- Category page lists only approved vendors

**Done when**
1. Admin builds and reorders a two-level tree
2. Used category deletion is refused with a count
3. Vendor publishes all three price models with add-ons
4. Category pages show only approved vendors
5. Category guard blocks unapproved vendors

**Risks:** category tree performance (keep it ≤ 2 levels, eager-load counts); price validation drift between form and request class (one source of truth).

---

## 8. Phase 4 — Search & Discovery

**Goal:** visitors find the right vendor; customers save one.

**Deliverables**
- Keyword search over services and vendors
- Phase 4 filters: category, area, and price; availability filtering is added in Phase 5 and rating filtering/sorting in Phase 7
- Phase 4 sorts: relevance, price, distance, and most booked
- Map view, featured vendor section, favorites; top-rated vendors are added in Phase 7

**Migrations:** `favorites` (MySQL FULLTEXT index on `services(title, description)` ships with `services` in Phase 3)

**Backend work**
1. `SearchService`: query builder with composable filters, all state from the URL
2. Sort strategies behind one interface (relevance, price, distance, bookings); rating sort is added in Phase 7 after published reviews exist
3. `GeoDistance` helper (Haversine in SQL; radius filter)
4. Fulltext search on MySQL, `LIKE` fallback for SQLite tests
5. `FavoriteController` + policy
6. Search rate limiter and input sanitisation
7. Empty/zero-result handling that never throws

**Frontend work:** pages 1, 5, 6, 37; filter sidebar, list/map toggle, vendor card; published-review rating summaries arrive in Phase 7

**Tests**
- Filters combine and round-trip through the URL
- Unknown sort key falls back safely
- Empty result renders the empty state
- Distance filter excludes vendors outside the radius
- Favorite is idempotent and scoped to the user
- Search endpoint returns 429 past the limit

**Done when**
1. Keyword search returns paginated matches
2. Filters and sorts survive a reload
3. Empty results show a helpful state
4. Favorites persist and list correctly
5. Public profile shows services and portfolio; availability is added in Phase 5 and reviews/rating summary in Phase 7

**Risks:** search performance without indexes (add composite indexes up front); map payload size (cluster or paginate markers); filter complexity creeping into controllers.

---

## 9. Phase 5 — Booking System

**Goal:** real appointments against real availability, drivable to completion by both sides.

**Deliverables**
- Vendor weekly availability + blocked ranges
- Slot picker, booking creation, add-on snapshot
- Accept / decline / propose-time loop
- Reschedule, cancel with policy, start, complete
- Recurring series, reminders, timeline
- Public profile availability and search filtering by a date with a genuinely free slot

**Migrations:** `vendor_availability`, `availability_blocks`, `booking_series`, `bookings`, `booking_proposals`, `booking_addons`, `booking_status_histories`

**Backend work**
1. `AvailabilityService`: generate slots from weekly windows, subtract blocks, subtract existing bookings, honour duration
2. `BookingService::request()` inside a transaction: lock the vendor row, re-validate the slot, insert
3. `BookingStateMachine` with allowed transitions and `BookingPolicy` per transition
4. `CancellationPolicy`: refund/no-refund decision from platform settings at request time
5. `RecurringBookingService`: generate child bookings for a series (max 12), skip conflicts
6. `BookingStatusObserver` writing history rows
7. `SendBookingReminder` job + scheduler entry; skips cancelled/completed
8. Reference generator (`KC-YYYY-000123`) via a locked sequence
9. Extend search and public vendor profiles to use the real weekly windows, blocks, and active bookings for availability display/filtering

**Frontend work:** pages 5–6, 22–30, 50, 54–56; availability filter/profile display, slot picker, timeline component, status action bar

**Tests**
- Slot generation respects duration, blocks, and existing bookings
- Concurrent booking of the same slot: exactly one succeeds
- Accept/decline/propose transitions are the only legal ones
- Cancellation inside vs outside the window yields different refund flags
- Recurring series skips conflicting dates and stops at the occurrence cap
- Reminder job skips cancelled bookings
- Availability search returns only vendors with a genuinely free slot on the selected date
- Every transition writes a history row

**Done when**
1. Only genuinely free slots are offered
2. Concurrent same-slot requests cannot both succeed
3. Vendor can accept/decline/propose
4. Cancellation policy produces different outcomes
5. Timeline shows every change

**Risks:** race conditions (transaction + row lock, not a read-then-write check); timezone bugs (store UTC, render Asia/Dhaka); recurring generation explosion (cap occurrences).

---

## 10. Phase 6 — Payments

**Goal:** Platform-managed merchant collection: SSLCommerz collects centrally into the platform account; vendor accepts first (locking final price), customer pays upfront, arrival OTP + proof + 48h auto-verify confirm completion, and vendors receive scheduled payouts net of commission after `payout_hold_days`. Full architecture: `.planning/PAYMENT-LIFECYCLE-DESIGN.md`.

**Deliverables**
- SSLCommerz hosted checkout, IPN `verify_sign` + Order Validation API + `sslcommerz:reconcile`
- Payment collected after vendor acceptance (`awaiting_payment` → `confirmed`), before vendor is notified to start (uniform across fixed/hourly/quote); unpaid `awaiting_payment` bookings auto-expire with a 5-min grace buffer; `duplicate_captured` / `captured_after_expiry` auto-refund
- On-site scope changes via `booking_change_orders` (max 1 pending, auto-expired) + supplemental gateway payment
- Completion verification (6-digit Arrival OTP + `photo_fallback`, proof photos, 48h confirm/auto-verify), commission snapshot (`amount` vs `store_amount` + `gateway_fee`), immutable sequential invoice PDF + linked `credit_notes`
- Async outbox refunds (`refund_pending → refund_processing → refund_succeeded|refund_failed`), proportional commission reversals, chargeback clawbacks, signed `vendor_ledger_entries` (negative carry-forward), `vendor_payout_accounts` (OTP + 48h cooling), risk-tiered holds (3/7/14d), maker-checker batches, immutable `payment_events` + `audit_logs`
- Platform settings for fees, risk-tier holds, maker-checker thresholds, and policy windows

**Migrations:** `platform_settings`, `payments`, `payment_events`, `vendor_ledger_entries`, `booking_change_orders`, `invoices`, `credit_notes`, `vendor_payout_accounts`, `vendor_payouts`, `payout_items` (`audit_logs` already exists — created in Phase 2)

**Backend work**
1. `PaymentGatewayDriver` interface + `SslCommerzSandboxDriver` (initiate, raw-POST `verify_sign`, Order Validation API with `store_amount`/`gateway_fee`, Transaction Query API, async Refund API)
2. `PaymentService`: idempotent initiate (`lockForUpdate`, server-derived amount), verified IPN handling, `payment_events` logging, `duplicate_captured` / `captured_after_expiry` auto-refunds, supplemental change-order charges
3. `sslcommerz:reconcile`, `bookings:expire-unpaid` (+5m grace), `bookings:auto-verify-completion`, `change-orders:expire`, and `refunds:poll-processing` scheduled commands (all `withoutOverlapping()`)
4. `SettlementService` + `PayoutRailDriver` (`SimulatedLedgerPayoutDriver` in v1): signed `vendor_ledger_entries` (negative carry-forward), risk-tiered holds (3/7/14d), weekly batch aggregation, `held_compliance` freeze, maker-checker approval
5. `CommissionCalculator` reading `commission_rate` and snapshotting `commission_rate_snapshot` / `platform_fee` on capture; proportional commission reversal on partial refunds
6. `InvoiceService` (`invoices` + `credit_notes`) with unique sequential number series via `mccarlosen/laravel-mpdf` (per D8, `useOTL => 0xFF` for Bangla), queued `afterCommit()`
7. `PaymentService` / `RefundService`: async outbox full/partial refunds (`refund_pending → refund_processing → refund_succeeded|refund_failed`) linked via `parent_payment_id` and `bank_tran_id`, booking-aggregate across `full` + `supplemental`, maker-checker approval above `payout_approval_threshold`
8. `AuditLogService` recording every payment, refund, change-order, ledger adjustment, and payout transition
9. Settings service with typed reads and caching (`commission_rate`, `platform_vat_rate`, `cancellation_window_hours`, `payment_window_hours`, `completion_window_hours`, `late_cancel_fee_pct`, `visit_fee_amount`, `no_show_grace_minutes`, `payout_hold_days`, `new_vendor_payout_hold_days`, `high_value_hold_threshold`, `high_value_hold_days`, `payout_approval_threshold`)

**Frontend work:** pages 31, 32, 65, 83–85; price breakdown, refund dialog

**Tests**
- Forged callback cannot mark a booking paid
- Replayed callback is idempotent
- Payment at booking notifies the vendor to begin work
- Validated completion settles the vendor's share minus commission
- Refund records against the original and appears in the audit log
- Gateway timeout leaves the booking unpaid with a retry path
- Payout totals equal settled payments minus commission minus refunds

**Done when**
1. Sandbox payment marks paid and produces an invoice
2. Forged/replayed callbacks fail safely
3. Payment at booking notifies the vendor to begin work
4. Validated completion settles the vendor's share net of commission
5. Refunds are traceable end to end

**Risks:** gateway sandbox unreliability (queue retries + manual reconciliation command); money rounding (integer math only); callback trust (never trust the return URL alone).

---

## 11. Phase 7 — Reviews, Messaging & Notifications

**Goal:** the loop closes — a verified review, a real conversation, notifications that arrive.

**Deliverables**
- Review only after completion, once per booking, with photos
- Vendor response, moderation queue, aggregate rating job
- Per-booking chat with attachments and unread counts
- In-app notification center, email and SMS for critical events
- Per-event notification preferences
- Search filtering/sorting and public vendor profiles use published verified-booking ratings and reviews

**Migrations:** `reviews`, `messages`, `notifications`, `notification_preferences`

**Backend work**
1. `ReviewService`: eligibility check (completed, not reviewed), photo storage on private disk
2. Derive public rating summaries from published verified-booking reviews; Phase 9 adds materialized `vendor_stats` rating fields and refreshes them on moderation changes
3. Moderation actions with mandatory reason and audit entry
4. `MessageService` + `MessagePolicy`: only booking parties, admins only during a dispute
5. `NotificationService` dispatching in-app, mail, and SMS per preference
6. Event/listener wiring for booking and payment events
7. Queued jobs for email/SMS; failures logged, never fatal
8. Mark-read, mark-all-read, unread counters
9. Extend search and public vendor profiles with published review lists, rating summaries, minimum-rating filters, and rating sort

**Frontend work:** pages 5–6, 33–36, 61–63, 86; rating filter/sort, review summary, chat component, notification bell, moderation table

**Tests**
- Review form 404s before completion and after prior submission
- Hidden review does not affect the rating; published does
- Third-party chat access is 403
- Booking confirmation produces email + SMS records in the test transport
- A failing notification job does not roll back the booking
- Preferences suppress a channel
- Search rating filters/sorts and public profile summaries use published reviews only

**Done when**
1. Review unavailable before completion and after one submission
2. Published review updates the aggregate
3. Third parties cannot read a thread
4. Confirmation sends email and SMS in test
5. Notification failure does not break the action

**Risks:** chat polling load (short-poll every 10s, index the thread query); review bombing (rate limit + moderation queue); mail deliverability (SPF/DKIM noted for deployment).

---

## 12. Phase 8 — Admin, Disputes & Trust & Safety

**Goal:** operators can run the marketplace and answer for every action.

**Deliverables**
- Admin dashboard with KPIs and charts
- Verification queue, user/vendor management, suspension
- Bookings, payments, payouts, review moderation
- Disputes with booking + chat + payment in one view
- Content reports, user flags, audit log, platform settings
- Support role with a narrower surface

**Migrations:** `disputes`, `dispute_events`, `content_reports`, `user_flags`

**Backend work**
1. `AdminMetrics` service (bookings over time, gross revenue, top categories, active vendors)
2. `DisputeService`: raise, assign, comment, internal notes, resolve with optional refund (transactional with payment)
3. `SuspensionService` + immediate session invalidation
4. `AuditLogQuery` with filters and before/after diff rendering
5. `SupportPolicy`: disputes yes, verification/roles/settings no
6. `FlaggingJob` for repeated no-shows and late cancellations
7. `ContentReport` handling and moderation actions
8. Settings CRUD with validation and cache invalidation

**Frontend work:** pages 71–97; charts, queue tables, dispute split view, audit diff viewer

**Tests**
- Support agent is refused verification approve and role change
- Resolving a dispute with refund updates payment + dispute + audit atomically
- Suspension blocks the next request immediately
- Every privileged action writes an audit row with actor and diff
- Dashboard numbers match the underlying rows for a seeded range

**Done when**
1. Dashboard shows bookings, revenue, top categories
2. Dispute view shows booking, chat, payment together
3. Refund + resolution commit together
4. Support is refused privileged actions
5. Every privileged action is attributable

**Risks:** analytics query cost (aggregate in SQL, index date columns); audit log growth (append-only, paginate, retention note); permission drift (one policy per resource, tested).

---

## 13. Phase 9 — AI Vendor Matching

**Goal:** ranking by predicted fit, proven better than a plain rating sort.

**Deliverables**
- Relevance scoring from six signals
- "Best match" default sort with fallback to plain sorts
- Offline training pipeline producing a versioned artifact
- Held-out evaluation set, NDCG@10 command, written report
- Admin view of model version and scores

**Migrations:** `vendor_stats`, `ai_model_runs`, `search_queries`

**Backend work**
1. `FeatureExtractor`: service match, distance, rating, completion rate, acceptance rate, response time
2. `vendor_stats` recompute job (nightly + after booking completion and review publication/hide/delete)
3. `RankingModel`: logistic regression trained by a standalone script, artifact as JSON (weights + version)
4. `RankingService`: score, sort, fall back to baseline when no artifact exists
5. `ai:train` command: read historical bookings, build training pairs, write artifact + run row
6. `ai:evaluate` command: NDCG@10 on the committed held-out set vs rating baseline; non-zero exit if it loses
7. Search query + click logging for future data
8. Report document with test set, metric, results, and failure cases

**Frontend work:** page 92; relevance badge on result cards; sort selector entry

**Tests**
- Ranking is deterministic for a fixed artifact
- Missing artifact falls back to baseline without error
- Evaluation command fails when the model is worse than baseline
- Feature extraction handles vendors with zero bookings (no division by zero)

**Done when**
1. Results carry a score and default to best match
2. Training writes a versioned artifact
3. Evaluation prints both NDCG numbers
4. Model beats baseline on the held-out set or fails loudly
5. Missing model degrades gracefully

**Risks:** no real history at launch (seed synthetic outcomes and label the report honestly); overfitting a tiny set (report confidence and failure cases); treating the score as objective truth (show the signals in the report).

---

## 14. Phase 10 — Localization & Vendor Analytics

**Goal:** the product reads naturally in Bangla and English, and vendors can see and export earnings.

**Deliverables**
- Single `lang/bn.json` translation file (English strings already wrapped in `__('English text')` from Phases 1–9), persisted locale, locale-aware formatting
- Localized SMS and invoice PDFs using `__('English text', [...])`
- Vendor analytics dashboard with date range
- CSV and PDF exports
- View tracking and daily aggregates

**Migrations:** `vendor_views`, `vendor_daily_stats`

**Backend work**
1. Locale middleware + `SetLocale` from user preference, fallback to app default (per D7)
2. Add Bangla translations in a single `lang/bn.json` file (no `lang/en/*.php` files; English strings fall back automatically when missing)
3. Formatting helpers (`LocaleService`): poisha → locale currency, dates, numbers
4. Ensure mail/SMS templates and invoice rendering pass the recipient's locale to `__('...', [...])`
5. `VendorAnalyticsService`: earnings, volume, rating trend, views by range
6. `AggregateVendorStats` job filling `vendor_daily_stats`
7. View recorder with self-view exclusion and guest IP hashing
8. CSV export (`league/csv`, streamed) and PDF export (`mccarlosen/laravel-mpdf`, per D8, `useOTL => 0xFF` for Bangla)

**Frontend work:** pages 45, 64; language switcher, date-range picker, charts, export buttons

**Tests**
- Locale persists across sessions and applies to validation messages
- Bangla and English render the same values with different formatting
- Invoice and SMS use the recipient locale
- CSV totals equal the on-screen totals
- Vendor's own visits do not increment view counts

**Done when**
1. Bangla switch persists and changes the UI
2. Amounts/dates/numbers format correctly
3. Invoice and SMS follow recipient language
4. Dashboard shows all four metrics for a range
5. Exports match on-screen numbers

**Risks:** incomplete `lang/bn.json` entries (safe — untranslated strings fall back to English automatically); Bangla font rendering in PDFs (embed a font with conjunct support); analytics performance (pre-aggregate, never scan bookings live).

---

## 15. Cross-cutting plan

### Localization convention (from Phase 1 onward)
- **Inline English keys:** Write every user-facing English string with Laravel's JSON translation helper from day one: `{{ __('English text') }}` in Blade views, and `__('English text', ['name' => $name])` in controllers, SMS templates, mail, and invoices.
- **Single translation file:** Do not create `lang/en/*.php` or nested key files like `lang/{en,bn}/{app,sms,invoice}.php`. English is the source string and automatic fallback; Bangla translations live in a single `lang/bn.json` file added in Phase 10 (and expanded incrementally whenever needed).
- **No extraction sprint or key linting:** Avoid late string extraction and key-sync scripts; missing keys in `lang/bn.json` degrade cleanly to English.

### Dual-role marketplace lifecycle (no duplicate accounts)
- **Single identity:** Every `marketplace` account can both **book services (client)** and **offer services (vendor)** using the same `email`, `phone`, and `password`. Unique constraints on normalized lowercase `email` and E.164 `phone` (`+8801XXXXXXXXX`) prevent duplicates cleanly.
- **Client → Vendor transition:** An authenticated client clicks **"Become a Vendor"** (or visits `/register/vendor`) → routed to `GET /vendor/onboarding/business` → creates their single `vendor_profiles` row (no second signup, no new credentials). Phone verification (`phone_verified_at`) is required before submitting verification for admin review.
- **Vendor → Client usage:** A vendor simply uses `/customer/*`, search, booking, favorites, and reviews via the navigation switcher in `RoleNav`/`AppHeader`. No session "active role" flag is stored.
- **Vendor suspension isolation:** `vendor_profiles.operational_status = suspended` pauses vendor operations and search visibility only; client capabilities remain unaffected. Account-level `users.status = suspended|banned` blocks both immediately and invalidates active sessions on ban.
- **Staff isolation:** `account_type = staff` accounts cannot create `vendor_profiles` or access `/customer/*` or `/vendor/*`. Staff who want to use the marketplace personally must register a separate personal `marketplace` account.
- **Anti-self-dealing:** `DomainGuard::assertNotSelfDealing()` blocks self-booking and self-reviewing; `FavoriteController` blocks self-favoriting; public vendor profile replaces Book/Favorite CTAs with a "Manage your profile" banner for the owning user; `vendor_views` ignores self-views.

### Authorization matrix

| Resource | Customer | Vendor | Admin | Support |
|----------|----------|--------|-------|---------|
| Own profile/addresses | CRUD | CRUD | CRUD | CRUD |
| Vendor documents | — | own (read/upload) | all | — |
| Verification decision | — | — | ✓ | — |
| Services | read | own CRUD | read/deactivate | read |
| Bookings | own | own | all | read |
| Payments | own read | own read | all + refund | read |
| Reviews | own create | respond | moderate | — |
| Messages | own booking | own booking | dispute only | dispute only |
| Disputes | raise/own | raise/own | resolve | respond, no refund |
| Settings/roles | — | — | ✓ | — |

### Money rules
- All amounts integer poisha; no floats anywhere in the domain.
- Commission read from settings at payment time and stored on the payment, never recomputed later.
- Vendor settlement only after a validated completion, inside a transaction.
- Every amount-changing action writes an audit row.

### Storage rules
- `public` disk: avatars, vendor photos, portfolio images.
- `private` disk: vendor documents, review photos, invoices, credit notes, change-order evidence photos, chat attachments.
- Private files served only through authorized controller routes or short-lived signed URLs.

### Queue rules
- Emails, SMS, invoice/credit-note PDF generation, aggregate recomputation, reminders, and AI training run on the queue.
- A failed job never rolls back the user action; it retries and logs.
- Scheduler entries (all `withoutOverlapping()`): `sslcommerz:reconcile` (every 15m), `bookings:expire-unpaid` (every 15m, +5m grace), `refunds:poll-processing` (every 30m), `bookings:auto-verify-completion` (hourly), `change-orders:expire` (hourly), booking reminders (hourly, idempotent), `ai:compute-stats` & `analytics:aggregate-daily` (nightly), `payouts:aggregate-weekly` (weekly).

### Rate limits
`login` 5/min/IP · `register` 3/min/IP · `two-factor` (Fortify default) · `otp-send` 3/10min/phone · `otp-verify` 5/10min/phone · `search` 60/min · `review-create` 3/day/user · `message-send` 30/min/user.

### Testing strategy
- Feature tests are the default; unit tests only for pure services (policy math, slot generation, NDCG).
- Every policy gets an allow and a deny test.
- Every state machine gets a legal-transition and an illegal-transition test.
- Every phase ends with `pest`, `pint --test`, and `npm run build` green.

### Seed data
One `DemoSeeder` producing: 4 role accounts, 18 categories, 8 vendors in mixed verification states, ~30 services, ~60 bookings across statuses, payments in every state, reviews, 5 disputes, 120 days of analytics.

---

## 16. Sequence and dependency logic

```
Phase 0 ──> 1 ──> 2 ──> 3 ──> 4 ──> 5 ──> 6 ──> 7 ──> 8 ──> 9 ──> 10
```

- 2 needs 1 (vendor accounts exist, roles enforced)
- 3 needs 2 (a vendor must exist to own a service)
- 4 needs 3 (nothing to search without services)
- 5 needs 4 (a customer finds a vendor before booking)
- 6 needs 5 (nothing to pay for without a booking)
- 7 needs 6 (reviews gate on completed bookings)
- 8 needs 7 (disputes reference chat + payments)
- 9 needs 8 (ranking needs real completed outcomes and admin visibility)
- 10 needs 9 (analytics reads settled payments and view data)

The execution order is strictly 1 → 10, matching the roadmap; Phase 10 depends on Phase 9 in the current plan.

---

## 17. What is intentionally not planned yet

- File-level task lists and exact diffs — that is `gsd-plan-phase` output, generated per phase when you start it.
- Time estimates — not useful at this granularity and usually wrong.
- Component design details — that is `ui-ux-pro-max` output once the design baseline is chosen.
- Native app, real payouts, subscriptions, push notifications — out of scope, recorded in `PROJECT.md`.

---

*Plan authored 2026-12-14. Last updated 2026-12-23 — synced counts (123 requirements, 42 domain tables + `users`), hardened Phase 6 payment lifecycle, and aligned with `DATA-MODEL.md` / `PAYMENT-LIFECYCLE-DESIGN.md`. No code written.*
