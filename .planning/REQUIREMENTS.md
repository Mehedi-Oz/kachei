# Requirements: Kachei

**Defined:** 2026-12-14
**Core Value:** A customer can book a verified professional, pay upfront once accepted, and know the vendor is only paid once the work is confirmed done.

## v1 Requirements

Requirements for the first release. Each maps to exactly one roadmap phase.

### Platform Foundation (Phase 1)

- [ ] **PLAT-01**: Blade templates + Tailwind 4 are wired into the Laravel app; a server-rendered page loads its compiled CSS without a Vite manifest error
- [ ] **PLAT-02**: A single Blade app shell exists (layout, header, role-aware navigation, flash messages, validation error display) reused by every page
- [ ] **PLAT-03**: A reusable Blade UI component set exists (button, input, select, modal, table, badge, empty state, pagination) used consistently across screens
- [ ] **PLAT-04**: Route groups are separated by surface: `customer` and `vendor` require `account_type:marketplace` (with `vendor` workspace routes additionally requiring a `vendor_profiles` row via `has_vendor_profile`, leaving `/vendor/onboarding/*` open to clients becoming vendors); `support` and `admin` require `account_type:staff`, `staff_2fa`, and Spatie role (`support|admin` / `admin`)
- [ ] **PLAT-05**: `php artisan db:seed` provisions the 4 demo accounts in Phase 1 (2 `staff`: `admin`/`support`; 2 `marketplace`: client-only + vendor-path) and gains representative domain data as its tables ship: 3 categories in Phase 3 and at least 2 approved vendors with services after Phase 3

### Authentication & Accounts (Phase 1)

- [ ] **AUTH-01**: User can register as a `marketplace` account (client path) with name, normalized lowercase email, E.164 phone, and password
- [ ] **AUTH-02**: User can register via the vendor path (`/register/vendor`) as a `marketplace` account and is routed to the vendor onboarding area after email verification, never the customer dashboard (the onboarding wizard itself is VEND-01, Phase 2)
- [ ] **AUTH-03**: User can log in with email and password and log out
- [ ] **AUTH-04**: User can reset a forgotten password via an emailed time-limited link
- [ ] **AUTH-05**: New accounts must verify their email before reaching authenticated app pages
- [ ] **AUTH-06**: User can verify a phone number with a 6-digit OTP that expires after 10 minutes and is rate-limited to 5 attempts; changing the phone number clears `phone_verified_at`
- [ ] **AUTH-07**: Every authenticated route is authorized by middleware, policy, or gate; `marketplace` users cannot open `admin` or `support` routes (403); `marketplace` users without a `vendor_profiles` row are redirected to vendor onboarding instead of accessing vendor workspace routes; `staff` users cannot access `customer` or `vendor` routes (403); `staff` users must have confirmed 2FA (`EnsureStaffTwoFactorEnabled`) before reaching `/admin/*` or `/support/*`
- [ ] **AUTH-08**: User can update name, email, phone, and password from a settings page (uniqueness enforced on normalized email and E.164 phone; email change clears `email_verified_at` and phone change clears `phone_verified_at`)
- [ ] **AUTH-09**: User can manage saved service addresses (label, address line, area, district, default flag)
- [ ] **AUTH-10**: Suspended or banned accounts are blocked at login with a clear reason, and `CheckAccountStatus` immediately invalidates active sessions (`remember_token` + `sessions` rows) on suspend/ban (verified in Phase 1 and wired to admin actions in Phase 8 `TRST-05`)
- [ ] **AUTH-11**: An existing authenticated client (`marketplace` user without a `vendor_profiles` row) can become a vendor using the same account, email, and phone via a "Become a Vendor" entry point leading directly to vendor onboarding (no second registration)
- [ ] **AUTH-12**: A vendor (`marketplace` user with a `vendor_profiles` row) can seamlessly use all client features (`/customer/*`, search, booking, favorites, reviews) on the same account with workspace navigation links; self-dealing (booking, reviewing, or favoriting their own `vendor_profiles` row) is blocked server-side

### Vendor Profiles & Verification (Phase 2)

- [ ] **VEND-01**: Any verified `marketplace` user (new vendor-path signup or existing client clicking "Become a Vendor") can complete Phase 2 onboarding (business info → service area → verification documents → submit), save progress, and reach pending review; **phone verification (`phone_verified_at`) is required before final submission**; service and availability steps are added in Phases 3 and 5
- [ ] **VEND-02**: Vendor profile stores business name, unique slug, bio, photo, years of experience, and city/district
- [ ] **VEND-03**: Vendor can upload verification documents (NID, trade license, certification) as images or PDFs
- [ ] **VEND-04**: Uploaded documents are stored on a private disk and are downloadable only by the owning vendor and admins (with `verify-vendors` permission); every read writes a `document.viewed` row to `audit_logs`
- [ ] **VEND-05**: Vendor profile has a verification lifecycle: `pending` → `approved` or `rejected` with a required rejection reason
- [ ] **VEND-06**: Vendor sees a persistent "verification pending" state and cannot accept bookings until approved
- [ ] **VEND-07**: Approved vendors display a verified badge on their public profile and in search results
- [ ] **VEND-08**: Vendor can define a service area by city/district/area and an optional coverage radius
- [ ] **VEND-09**: Vendor can publish a portfolio gallery of past work with image, title, and caption
- [ ] **VEND-10**: Vendor can preview their public profile exactly as a customer sees it

### Service Catalog (Phase 3)

- [ ] **CATL-01**: Admin can create, rename, reorder, deactivate, and delete a two-level category tree
- [ ] **CATL-02**: A category cannot be deleted while services reference it; the admin is told how many block it
- [ ] **CATL-03**: Vendor can create a service under a leaf category with title, description, and duration
- [ ] **CATL-04**: A service declares its pricing model: fixed price, hourly rate, or request-a-quote
- [ ] **CATL-05**: A service can carry optional add-ons with their own price and duration
- [ ] **CATL-06**: Vendor can activate, deactivate, edit, and delete their own services
- [ ] **CATL-07**: A vendor cannot publish a service under a category they are not verified for
- [ ] **CATL-08**: Public category pages list the approved vendors offering services in that category

### Search & Discovery (Phase 4)

- [ ] **SRCH-01**: Visitor can search services and vendor names by keyword and see paginated results
- [ ] **SRCH-02**: Visitor can filter results by category, city/area, and price range
- [ ] **SRCH-03**: Visitor can sort results by relevance, price, distance, or most booked
- [ ] **SRCH-04**: Search results expose a map view showing vendor locations for the current result set
- [ ] **SRCH-05**: Vendor public profile shows services and portfolio
- [ ] **SRCH-06**: Home page features featured vendors and the category grid
- [ ] **SRCH-07**: Customer (including a dual-role vendor booking others) can save and unsave another vendor as a favorite; self-favoriting own `vendor_profiles` row is rejected
- [ ] **SRCH-08**: Customer can view a list of saved vendors
- [ ] **SRCH-09**: Search endpoints are rate-limited and handle empty or invalid filters without erroring
- [ ] **SRCH-10** (Phase 5): Public vendor profiles show current availability, and visitors can filter search results to vendors with a genuinely free slot on a selected date
- [ ] **SRCH-11** (Phase 7): Public vendor profiles show published reviews and rating summaries, visitors can filter and sort search results by published-review ratings, and the home page can rank top-rated vendors

### Booking System (Phase 5)

- [ ] **BOOK-01**: Vendor can define weekly availability windows (day, start, end) and toggle them off
- [ ] **BOOK-02**: Vendor can block specific date ranges as unavailable with a reason
- [ ] **BOOK-03**: Customer can request a booking by choosing a service, add-ons, a slot from the vendor's real availability, and an address
- [ ] **BOOK-04**: A booking moves through `requested` → `confirmed` → `in_progress` → `completed`, or to `cancelled` / `declined`
- [ ] **BOOK-05**: Vendor can accept, decline (with reason), or propose an alternative time for a requested booking
- [ ] **BOOK-06**: Customer can accept or reject a proposed alternative time
- [ ] **BOOK-07**: Double-booking the same vendor for overlapping slots is impossible, enforced at the database or transaction level
- [ ] **BOOK-08**: Customer can reschedule a confirmed booking under the cancellation policy
- [ ] **BOOK-09**: Customer and vendor can cancel with a reason, and the policy decides whether a refund is due
- [ ] **BOOK-10**: Vendor can mark a confirmed booking as in progress and then complete it
- [ ] **BOOK-11**: Customer can request a recurring booking (e.g. weekly) that generates a series of child bookings
- [ ] **BOOK-12**: Booking reminders are queued and sent before the appointment, and skip cancelled bookings
- [ ] **BOOK-13**: Both parties see a booking timeline of status changes with who changed it and when

### Payments (Phase 6) — Platform-Managed Merchant Collection

Full architecture, SSLCommerz research, edge cases, and payout strategy live in `.planning/PAYMENT-LIFECYCLE-DESIGN.md`.

- [ ] **PAY-01**: Customer can pay for a booking through the SSLCommerz sandbox and returns to a verified success or failure page
- [ ] **PAY-02**: Gateway callbacks are validated server-side (raw-POST `verify_sign` + Order Validation API + exact integer poisha `amount` vs `store_amount` separation + `payment_events` UNIQUE `event_key`); excess captures (`duplicate_captured`, `captured_after_expiry`) auto-refund
- [ ] **PAY-03**: Vendor accepts first (`awaiting_payment`), locking final price for fixed/hourly/quote; customer pays within `payment_window_hours` to transition to `confirmed` and notify vendor; unpaid bookings expire with a 5-minute grace buffer
- [ ] **PAY-04**: Completion is verified via 6-digit Arrival OTP (+ `photo_fallback`), vendor proof, and client confirm or 48h auto-verify; earnings post to signed `vendor_ledger_entries` and enter weekly payout batches after risk-tiered holds (3/7/14 days)
- [ ] **PAY-05**: Platform commission is snapshotted at capture (`commission_rate_snapshot`, `platform_fee`); partial refunds compute proportional commission reversals and allocate MDR per fault policy
- [ ] **PAY-06**: A payment failure or gateway timeout leaves the booking unpaid with a retry path (new `tran_id`); `sslcommerz:reconcile` recovers missed webhooks via Transaction Query API with backoff
- [ ] **PAY-07**: Each successful payment emits an immutable sequential PDF invoice, and each confirmed refund emits a linked sequential PDF credit note (`credit_notes`) — never overwrite issued invoices
- [ ] **PAY-08**: Refunds run via async outbox (`refund_pending → refund_processing → refund_succeeded|refund_failed`) with `SUM(active refunds) <= original.amount` locked; maker-checker approval required above `payout_approval_threshold`
- [ ] **PAY-09**: A cancelled booking that qualifies under policy triggers an automated refund (operating across both `full` and `supplemental` payments for the booking)
- [ ] **PAY-10**: Vendor sees signed `vendor_ledger_entries` (credits, fees, holds, negative carry-forward deficits) and manages encrypted/masked `vendor_payout_accounts` (password + Phone OTP + 48h cooling + old-contact alert)
- [ ] **PAY-11**: Admin aggregates eligible ledger credits into weekly `vendor_payouts` batches with maker-checker approval and `held_compliance` fraud freeze (simulated ledger in v1; bKash/Nagad/BEFTN/NPSB in v2)
- [ ] **PAY-12**: All payment state changes, gateway events, and payout transitions are written to immutable logs (`payment_events` and `audit_logs`)
- [ ] **PAY-13**: On-site scope changes are handled via in-platform `booking_change_orders` requiring client approval and supplemental gateway payment (`payments.type = supplemental`)

### Reviews & Ratings (Phase 7)

- [ ] **REVW-01**: Customer can review a booking only after it is completed, and only once per booking
- [ ] **REVW-02**: A review carries a 1–5 star rating, written comment, and optional photos
- [ ] **REVW-03**: Vendor can post one public response to each review
- [ ] **REVW-04**: New reviews enter a moderation state and are visible on the vendor profile only when published
- [ ] **REVW-05**: Admin can publish, hide, or delete a review with a recorded reason
- [ ] **REVW-06**: Vendor aggregate rating is recalculated from published, verified-booking reviews only
- [ ] **REVW-07**: Reviews are rate-limited per customer to prevent review bombing
- [ ] **REVW-08**: Review photos are stored privately and served through an authorized route

### Messaging & Notifications (Phase 7)

- [ ] **MSG-01**: Customer and vendor can exchange messages inside a booking thread
- [ ] **MSG-02**: Unread counts appear per thread and in the navigation
- [ ] **MSG-03**: Messages are authorized: only the two parties on that booking (and admins for disputes) can read them
- [ ] **MSG-04**: A message can carry an attachment
- [ ] **MSG-05**: Critical events (booking created, confirmed, cancelled, completed, payment received) create an in-app notification
- [ ] **MSG-06**: The notification center lists notifications with read/unread state and mark-all-read
- [ ] **MSG-07**: Booking confirmation, reminders, receipts, and review requests are sent by email
- [ ] **MSG-08**: Booking confirmed and vendor-on-the-way events are sent by SMS through a pluggable driver
- [ ] **MSG-09**: Notification delivery is queued and a failed send never blocks the user action that triggered it

### Admin, Trust & Safety (Phase 8)

- [ ] **ADMN-01**: Admin dashboard shows KPI cards and charts: bookings over time, gross revenue, top categories, active vendors
- [ ] **ADMN-02**: Admin can review the vendor verification queue and approve or reject with a reason
- [ ] **ADMN-03**: Admin can open a vendor's submitted documents in a secure viewer/download
- [ ] **ADMN-04**: Admin can list, search, and view users; the detail page shows bookings, payments, and reviews
- [ ] **ADMN-05**: Admin can suspend or ban a user with a required reason, and can reverse it
- [ ] **ADMN-06**: Admin can list all bookings with filters and open a full booking record
- [ ] **ADMN-07**: Admin can open a dispute and see booking, chat log, and payment together
- [ ] **ADMN-08**: Admin can resolve a dispute with a resolution note and an optional refund
- [ ] **ADMN-09**: Support agents can handle disputes and read bookings but cannot change verification, roles, or settings
- [ ] **ADMN-10**: Every privileged admin action is written to an append-only audit log visible to admins
- [ ] **ADMN-11**: Admin can view and edit platform settings (commission rate, cancellation window, reminder lead time)
- [ ] **TRST-01**: Customer or vendor can raise a dispute or report another user from a booking
- [ ] **TRST-02**: A customer who repeatedly no-shows or cancels late is flagged for admin review
- [ ] **TRST-03**: Public reviews and messages are rate-limited per user and per IP
- [ ] **TRST-04**: Vendor documents and personal data are inaccessible without an authorized role
- [ ] **TRST-05**: Suspended accounts lose access immediately on their next request
- [ ] **TRST-06**: Public search and registration endpoints are rate-limited

### AI Vendor Matching (Phase 9)

- [ ] **AI-01**: Each search result carries a relevance score built from service match, distance, rating, completion rate, acceptance rate, and response time
- [ ] **AI-02**: "Best match" is the default sort, and users can switch to plain rating or distance
- [ ] **AI-03**: Weights are learned from historical booking outcomes rather than hard-coded, and the learned model is versioned on disk
- [ ] **AI-04**: A held-out evaluation set of customer requests with known good vendors is committed to the repo
- [ ] **AI-05**: An evaluation command reports NDCG@10 against a rating-only baseline and fails if the model does not beat it
- [ ] **AI-06**: A written evaluation report documents the test set, metric, results, and honest failure cases
- [ ] **AI-07**: Falling back to the baseline is automatic when no trained model is present (fresh install, failed load)

### Localization & Vendor Analytics (Phase 10)

- [ ] **I18N-01**: Every user-facing English string uses `{{ __('English text') }}` / `__('English text', [...])` from Phase 1 onward, with Bangla translations served from a single `lang/bn.json` file (untranslated strings fall back to English)
- [ ] **I18N-02**: User can switch language and the choice persists on their account
- [ ] **I18N-03**: Dates, times, currency amounts, and numbers render correctly per locale
- [ ] **I18N-04**: SMS templates and PDF invoices render in the recipient's locale
- [ ] **ANLY-01**: Vendor dashboard shows earnings over time, booking volume, rating trend, and profile views
- [ ] **ANLY-02**: Vendor can filter analytics by date range
- [ ] **ANLY-03**: Vendor can export an earnings report as CSV for a date range
- [ ] **ANLY-04**: Vendor can export an earnings report as PDF for a date range
- [ ] **ANLY-05**: Profile views are recorded without inflating counts from the vendor's own visits
- [ ] **ANLY-06**: Analytics queries stay under a defined response budget with seeded volume (p95 < 400 ms)

## v2 Requirements

Deferred, tracked, not in the current roadmap.

### Growth

- **GROW-01**: Vendor subscription plans with featured placement
- **GROW-02**: Loyalty/rewards program for repeat customers
- **GROW-03**: Vendor team accounts (multiple staff per business)
- **GROW-04**: Real-time "on the way" vendor tracking
- **GROW-05**: Push notifications via PWA service worker

### Platform

- **PLAT-06**: Social login (Google/Facebook)
- **PLAT-07**: Two-factor authentication for `marketplace` users and vendors (optional or enforced; `staff` 2FA is already mandatory in v1 Phase 1)
- **PLAT-08**: Public API versioning for a future native app

### AI

- **AI-08**: Review fraud/spam detection (spec option B)
- **AI-09**: Semantic problem-to-category search (spec option C)
- **AI-10**: Demand forecasting and booking-time suggestions (spec option D)

## Out of Scope

| Feature | Reason |
|---------|--------|
| Real payouts / disbursement | Requires a licensed entity; v1 keeps a simulated ledger |
| Native mobile app | Web-first; a stable API contract must come first |
| Multi-city expansion | One city keeps distance, area, and seed data honest |
| Multi-currency | BDT only; currency abstraction would be untested code |
| Vendor bidding on jobs | Different product model (reverse auction); out of this brief |
| Live video consultations | Bandwidth + storage cost; not core to local services |

## Traceability

| Requirement | Phase | Status |
|-------------|-------|--------|
| PLAT-01 … PLAT-05 | Phase 1 | Pending |
| AUTH-01 … AUTH-12 | Phase 1 | Pending |
| VEND-01 … VEND-10 | Phase 2 | Pending |
| CATL-01 … CATL-08 | Phase 3 | Pending |
| SRCH-01 … SRCH-09 | Phase 4 | Pending |
| SRCH-10 | Phase 5 | Pending |
| BOOK-01 … BOOK-13 | Phase 5 | Pending |
| PAY-01 … PAY-13 | Phase 6 | Pending |
| REVW-01 … REVW-08 | Phase 7 | Pending |
| SRCH-11 | Phase 7 | Pending |
| MSG-01 … MSG-09 | Phase 7 | Pending |
| ADMN-01 … ADMN-11 | Phase 8 | Pending |
| TRST-01 … TRST-06 | Phase 8 | Pending |
| AI-01 … AI-07 | Phase 9 | Pending |
| I18N-01 … I18N-04 | Phase 10 | Pending |
| ANLY-01 … ANLY-06 | Phase 10 | Pending |

**Coverage:**
- v1 requirements: 123 total
- Mapped to phases: 123
- Unmapped: 0

---

*Requirements defined: 2026-12-14*
*Last updated: 2026-12-23 — aligned AUTH-11/AUTH-12 traceability, hardened Phase 6 payments (PAY-01..PAY-13), and verified 123 total v1 requirements.*
