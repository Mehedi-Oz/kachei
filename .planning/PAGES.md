# Kachei — Page Inventory

Every screen in v1, grouped by audience. Phase column = the roadmap phase that builds it.

**Conventions**
- **5-file route split** (wired via `withRouting(then: ...)` in `bootstrap/app.php`):
  - `routes/web.php` — Public pages, app-owned auth (`/register`, `/register/vendor`, `/verify-phone`, `/two-factor/setup`), `/home` dispatcher, and shared cross-role routes (`POST /search/click`, `POST /reports`, `POST /locale`, `GET /media/*`, and CSRF-exempt `POST /webhooks/sslcommerz/*`).
  - `routes/customer.php` — `prefix('customer')->name('customer.')`, middleware `['web', 'auth', 'verified', 'account_active', 'account_type:marketplace']`.
  - `routes/vendor.php` — `prefix('vendor')->name('vendor.')`, middleware `['web', 'auth', 'verified', 'account_active', 'account_type:marketplace']`. Split internally into two sub-groups:
    - **Onboarding group** (`/onboarding/business`, `/onboarding/area`, `/onboarding/documents`, `/onboarding/review`) — accessible to *any* active verified `marketplace` user (supports both new vendor-path signups and existing clients clicking "Become a Vendor").
    - **Workspace group** (`/`, `/bookings/*`, `/services/*`, `/availability`, `/portfolio`, `/reviews`, `/messages/*`, `/earnings`, `/payouts`, `/verification`, `/preview`, `/disputes/*`, `/settings/*`) — guarded by `has_vendor_profile` (`EnsureHasVendorProfile`), which redirects users without a `vendor_profiles` row to `vendor.onboarding.business`.
- **Dual-role UX navigation (no session "active mode" state):** Authorization never depends on a session mode flag. `RoleNav` / `AppHeader` simply show:
  - For a `marketplace` user **with** a `vendor_profiles` row: links to switch between **Customer view** (`/customer`) and **Vendor studio** (`/vendor`).
  - For a `marketplace` user **without** a `vendor_profiles` row: a **"Become a Vendor"** CTA linking to `/vendor/onboarding/business`.
  - If an already-authenticated `marketplace` user visits `GET /register/vendor`, redirect them straight to `/vendor/onboarding/business` (or `/vendor` if they already have a `vendor_profiles` row) rather than `/home`.
  - `routes/support.php` — `prefix('support')->name('support.')`, middleware `['web', 'auth', 'verified', 'account_active', 'account_type:staff', 'staff_2fa', 'role:support|admin']` (pipe is OR in Spatie; comma is guard separator).
  - `routes/admin.php` — `prefix('admin')->name('admin.')`, middleware `['web', 'auth', 'verified', 'account_active', 'account_type:staff', 'staff_2fa', 'role:admin']`.
- Inside prefixed route files (`customer.php`, `vendor.php`, `support.php`, `admin.php`), **never repeat the prefix or name prefix** (e.g. write `Route::get('/', ...)->name('dashboard')`, not `Route::get('/customer', ...)->name('customer.dashboard')`). Always declare static paths (`/services/create`, `/verifications/documents/{document}`) before parameterized paths (`/services/{service}`, `/verifications/{vendor}`).
- `account_type` is never `vendor`/`customer` — marketplace users are distinguished by owning a `vendor_profiles` row, not by a Spatie role.
- **View folders mirror the 5-file route split** under `resources/views/{public,auth,customer,vendor,support,admin,errors,layouts,components,mail,pdf}/` (lowercase `kebab-case.blade.php`, CRUD names `index`/`create`/`edit`/`show`). **No top-level `dashboard/` folder** — each area owns its own `dashboard.blade.php`.
- **6 layouts mapped to 3 CSS bundles** (`vite.config.js`): `layouts/{public,auth,customer,vendor}.blade.php` load `resources/css/client-vendor/app.css`; `layouts/support.blade.php` loads `resources/css/support/app.css`; `layouts/admin.blade.php` loads `resources/css/admin/app.css`. All share `resources/js/app.js`.
- **View security & data rules:** `@can(...)` / `@role(...)` in Blade are UX-only (middleware + Policies enforce access). Zero DB queries in Blade views/components; pass data from controllers (or scoped `View::composer` for global chrome like `notification-bell`). Use `__()` for all user-facing strings.
- Reusable UI components live in `resources/views/components/*.blade.php`; pages use standard HTML `<form>` posts with `@csrf`/`@method`, server validation errors from `$errors`, and session flash messages. Minimal vanilla JavaScript is used only for progressive enhancement (dialogs, OTP countdown, slot picker, Leaflet map, optional chat refresh) — no Inertia/Vue/React/Livewire.
- Every table has: empty state, 403 state, pending-submit indicator, and mobile card fallback.
- **Auth route ownership:** `GET/POST /login`, `POST /logout`, `GET/POST /forgot-password`, `GET /reset-password/{token}`, `POST /reset-password`, `GET /verify-email`, `GET /verify-email/{id}/{hash}` and `POST /verification-notification` are registered by **Fortify** — never declare them in any route file (`web.php`, `customer.php`, `vendor.php`, `support.php`, `admin.php`). `GET/POST /register`, `GET/POST /register/vendor`, `/verify-phone`, and `/two-factor/setup` are app-owned in `routes/web.php`.

---

## 1. Public

| # | Page | Route | Phase | Contents |
|---|------|-------|-------|----------|
| 1 | Home | `GET /` | 1/4/7 | Phase 1 moves the existing static landing page to `resources/views/public/home.blade.php`; Phase 4 adds the search box, category grid and featured vendors; Phase 7 adds the published-review top-rated section |
| 2 | How It Works | `GET /how-it-works` | 1 | Three-step explainer for customers and vendors |
| 3 | All Categories | `GET /categories` | 3 | Full category tree with vendor counts |
| 4 | Category Detail | `GET /categories/{category:slug}` | 3 | Subcategories, filtered vendor/service list, sort control |
| 5 | Search Results | `GET /search` | 4/5/7 | Phase 4: keyword, category/area/price filters, relevance/price/distance/most-booked sort, map toggle, pagination. Phase 5 adds real availability filtering; Phase 7 adds published-rating filter/sort |
| 6 | Vendor Public Profile | `GET /vendors/{vendor:slug}` | 2/4/5/7 | Phase 2 profile and verification; Phase 4 services/portfolio; Phase 5 actual availability; Phase 7 published reviews and rating summary; sticky book button (replaced by "Manage your profile" banner when viewer owns the profile) |
| 7 | About | `GET /about` | 1 | Company story, service area |
| 8 | Contact | `GET /contact` | 1 | Contact form (rate-limited), support email/phone |
| 9 | FAQ | `GET /faq` | 1 | Accordion, customer + vendor sections |
| 10 | Terms of Service | `GET /terms` | 1 | Static legal copy |
| 11 | Privacy Policy | `GET /privacy` | 1 | Static legal copy |
| 12 | Cancellation Policy | `GET /cancellation-policy` | 5 | Policy windows and refund rules. Phase 5 ships this with a hardcoded 24h default (`CancellationPolicyService`); it only becomes driven by `platform_settings` once Phase 6 adds that table |
| 13 | Login | `GET/POST /login` | 1 | Email/password, remember me, forgot link |
| 14 | Register (Customer) | `GET/POST /register` | 1 | Name, email, phone, password, terms checkbox |
| 15 | Register (Vendor) | `GET/POST /register/vendor` | 1 | Same account fields as customer; after email verification lands in the vendor area, where business details are collected during Phase 2 onboarding. Authenticated `marketplace` users hitting `GET /register/vendor` redirect directly to `/vendor/onboarding/business` (or `/vendor` if already a vendor) |
| 16 | Forgot Password | `GET/POST /forgot-password` | 1 | Email form + sent confirmation |
| 17 | Reset Password | `GET/POST /reset-password/{token}` | 1 | New password + confirmation |
| 18 | Verify Email Notice | `GET /verify-email` | 1 | Resend link, change email |
| 19 | Verify Email Result | `GET /verify-email/{id}/{hash}` | 1 | No screen — Fortify verifies server-side from the signed link and redirects into the app |
| 20 | Verify Phone | `GET/POST /verify-phone` | 1 | 6-digit OTP input, resend timer, attempt counter |
| 21 | Language Toggle | `POST /locale` | 10 | Switches locale, returns to previous page |

## 2. Customer

| # | Page | Route | Phase | Contents |
|---|------|-------|-------|----------|
| 22 | Customer Dashboard | `GET /customer` | 5 | Next appointment card, active bookings, quick rebook, unread messages |
| 23 | Booking Wizard — Service & Add-ons | `GET /customer/services/{service}/book` | 5 | Service summary, add-on checkboxes, address picker |
| 24 | Booking Wizard — Slot Picker | `GET /customer/bookings/create/{service}` | 5 | Calendar of real availability, duration-aware slots, notes |
| 25 | Booking Created | `GET /customer/bookings/{booking}` | 5 | Request summary, awaiting vendor state, timeline |
| 26 | My Bookings | `GET /customer/bookings` | 5 | Tabs: upcoming / completed / cancelled, filters, search |
| 27 | Booking Detail | `GET /customer/bookings/{booking}` | 5/6 | Timeline, vendor card, address, price breakdown, `awaiting_payment` pay CTA, 6-digit Arrival OTP display, pending Change Order approve/reject, completion confirm/dispute (48h window), chat entry, invoice/credit notes, review CTA, cancel/reschedule |
| 28 | Reschedule Booking | `GET/POST /customer/bookings/{booking}/reschedule` | 5 | Alternative slots, policy warning, confirmation |
| 29 | Cancel Booking | `POST /customer/bookings/{booking}/cancel` | 5 | Reason select, refund preview from policy |
| 30 | Accept/Reject Proposed Time | `POST /customer/bookings/{booking}/proposal/{proposal}` | 5 | Inline confirm dialog on booking detail |
| 31 | Checkout | `GET /customer/bookings/{booking}/pay` | 6 | Fee breakdown, gateway submit |
| 32 | Payment Return | `GET /customer/payments/{payment}/return` | 6 | Verified result, receipt link, retry on failure |
| 33 | Review Form | `GET/POST /customer/bookings/{booking}/review` | 7 | Stars, comment, photo upload, vendor name context |
| 34 | Messages | `GET /customer/messages` | 7 | Thread list with unread counts |
| 35 | Message Thread | `GET /customer/messages/{booking}` | 7 | Chat bubbles, attachments, lightweight polling/refresh via vanilla JS fetch (or manual refresh fallback) |
| 36 | Notifications | `GET /customer/notifications` | 7 | List, filters, mark read / all read |
| 37 | Favorites | `GET /customer/favorites` | 4 | Saved vendors with quick book |
| 38 | Raise Dispute | `GET/POST /customer/bookings/{booking}/dispute` | 8 | Reason, description, evidence upload |
| 39 | Disputes | `GET /customer/disputes` | 8 | Open/resolved list |
| 40 | Dispute Detail | `GET /customer/disputes/{dispute}` | 8 | Messages, status, resolution |
| 41 | Profile Settings | `GET/PUT /customer/settings/profile` | 1 | Name, email, phone, avatar |
| 42 | Addresses | `GET/POST/PUT/DELETE /customer/settings/addresses` | 1 | CRUD address cards, default toggle |
| 43 | Security | `GET/PUT /customer/settings/security` | 1 | Change password, sessions, delete account request |
| 44 | Notification Preferences | `GET/PUT /customer/settings/notifications` | 7 | Email/SMS toggles per event type |
| 45 | Preferences | `GET/PUT /customer/settings/preferences` | 10 | Language, currency display |

## 3. Vendor

| # | Page | Route | Phase | Contents |
|---|------|-------|-------|----------|
| 46 | Onboarding — Business Info | `GET/POST /vendor/onboarding/business` | 2 | Business name, bio, photo, years of experience |
| 47 | Onboarding — Service Area | `GET/POST /vendor/onboarding/area` | 2 | City/district/area multi-select, optional radius with map preview |
| 48 | Onboarding — Documents | `GET/POST /vendor/onboarding/documents` | 2 | NID / trade license / certification uploads, per-file status |
| 49 | Onboarding — Services | `GET/POST /vendor/onboarding/services` | 3 | Category picker, price model, duration, add-ons |
| 50 | Onboarding — Availability | `GET/POST /vendor/onboarding/availability` | 5 | Weekly hours grid |
| 51 | Onboarding — Review & Submit | `GET/POST /vendor/onboarding/review` | 2 | Summary, completeness checks, submit for verification |
| 52 | Verification Status | `GET /vendor/verification` | 2 | Pending / approved / rejected + reasons + resubmit |
| 53 | Vendor Dashboard | `GET /vendor` | 5 | Today's appointments, pending requests, earnings snapshot, rating trend, profile views |
| 54 | Booking Inbox | `GET /vendor/bookings` | 5 | Tabs: requested / awaiting payment / confirmed / in progress / completion pending / completed / disputed / cancelled |
| 55 | Booking Detail | `GET /vendor/bookings/{booking}` | 5/6 | Customer info, address, timeline, accept (locks price) / decline / propose, Arrival OTP verify (or photo fallback), Change Order submit, submit completion + proof photos, chat |
| 56 | Availability | `GET/POST /vendor/availability` | 5 | Weekly windows, blocked ranges, override single date |
| 57 | Services | `GET /vendor/services` | 3 | List with price, status, bookings count |
| 58 | Create Service | `GET/POST /vendor/services/create` | 3 | Category, pricing model, duration, add-ons |
| 59 | Edit Service | `GET/PUT /vendor/services/{service}` | 3 | Same + deactivate/delete |
| 60 | Portfolio | `GET/POST/DELETE /vendor/portfolio` | 2 | Gallery grid, upload, reorder, captions |
| 61 | Reviews | `GET /vendor/reviews` | 7 | Rating summary, review list, respond form, flagged notices |
| 62 | Messages | `GET /vendor/messages` | 7 | Same as customer, vendor side |
| 63 | Message Thread | `GET /vendor/messages/{booking}` | 7 | Chat |
| 64 | Earnings | `GET /vendor/earnings` | 10 | Date range, earnings chart, booking volume, rating trend, CSV/PDF export |
| 65 | Payouts | `GET /vendor/payouts` | 6 | Signed `vendor_ledger_entries` (credits, fees, holds, negative carry-forward), payout batch history, and `vendor_payout_accounts` management (password + Phone OTP + 48h cooling) |
| 66 | Profile Settings | `GET/PUT /vendor/settings/profile` | 2 | Public profile fields, service area |
| 67 | Documents | `GET/POST /vendor/settings/documents` | 2 | Verification docs + re-upload after rejection |
| 68 | Notification Preferences | `GET/PUT /vendor/settings/notifications` | 7 | Email/SMS toggles |
| 69 | Public Preview | `GET /vendor/preview` | 2 | Renders own public profile with a preview banner |
| 70 | Disputes | `GET /vendor/disputes` | 8 | Same as customer, vendor side |

## 4. Admin

| # | Page | Route | Phase | Contents |
|---|------|-------|-------|----------|
| 71 | Admin Dashboard | `GET /admin` | 8 | KPI cards (bookings, gross revenue, commission, active vendors), charts, queues summary |
| 72 | Analytics | `GET /admin/analytics` | 8 | Bookings over time, revenue, top categories, vendor performance, date range |
| 73 | Verification Queue | `GET /admin/verifications` | 2 | Pending vendors, age, document count, bulk claim |
| 74 | Verification Detail | `GET /admin/verifications/{vendor}` | 2 | Profile, documents viewer, approve/reject with reason |
| 75 | Vendors | `GET /admin/vendors` | 8 | Filters: status, city, category, rating |
| 76 | Vendor Detail | `GET /admin/vendors/{vendor}` | 8 | Profile, services, bookings, payments, reviews, suspend actions |
| 77 | Users | `GET /admin/users` | 8 | Search, role filter, status filter |
| 78 | User Detail | `GET /admin/users/{user}` | 8 | Profile, bookings, payments, reviews, suspend/ban, audit trail |
| 79 | Categories | `GET /admin/categories` | 3 | Tree, drag reorder, create/edit/delete with usage guard |
| 80 | Services | `GET /admin/services` | 3 | Browse all vendor services, deactivate policy violations |
| 81 | Bookings | `GET /admin/bookings` | 8 | Filters: status, date, vendor, customer, payment state |
| 82 | Booking Detail | `GET /admin/bookings/{booking}` | 8 | Full record: timeline, payments, chat (supervised), dispute link |
| 83 | Payments | `GET /admin/payments` | 6 | Ledger with gateway refs, `amount` vs `store_amount`/`gateway_fee`, `refund_status`, change orders, and maker-checker queue |
| 84 | Payment Detail | `GET /admin/payments/{payment}` | 6 | `payment_events` timeline, invoice/credit-note links, re-verify button, async refund form, maker-checker approval above threshold |
| 85 | Payouts | `GET /admin/payouts` | 6 | Weekly batches, `awaiting_approval` (maker-checker), `held_compliance` freeze, per-vendor net & carry-forward deficit, mark paid |
| 86 | Review Moderation | `GET /admin/reviews` | 7 | Queue, flagged/pending/published tabs, publish/hide/delete with reason |
| 87 | Disputes | `GET /admin/disputes` | 8 | Open/resolved, age, amount at stake |
| 88 | Dispute Detail | `GET /admin/disputes/{dispute}` | 8 | Booking + Arrival OTP log + change orders + completion proof + chat log + payment/ledger side by side, resolution form + refund |
| 89 | Content Reports | `GET /admin/reports` | 8 | Reports on reviews/messages/profiles, dismiss or act |
| 90 | Audit Log | `GET /admin/audit-log` | 8 | Filterable append-only log: actor, action, subject, before/after |
| 91 | Platform Settings | `GET/PUT /admin/settings` | 8 | Commission %, cancellation window, reminder lead time, SMS/email toggles |
| 92 | AI Matching | `GET /admin/ai-matching` | 9 | Model version, trained at, NDCG@10 vs baseline, feature weights, last eval report |

## 5. Support

| # | Page | Route | Phase | Contents |
|---|------|-------|-------|----------|
| 93 | Support Dashboard | `GET /support` | 8 | Assigned + unassigned disputes, SLA age |
| 94 | Disputes | `GET /support/disputes` | 8 | Read + respond; refund actions require admin |
| 95 | Dispute Detail | `GET /support/disputes/{dispute}` | 8 | Booking, chat log, payment (read-only), internal notes |
| 96 | Bookings (read-only) | `GET /support/bookings` | 8 | Lookup by reference |
| 97 | Users (read-only) | `GET /support/users` | 8 | Lookup, no editing |

## 6. System Pages

| # | Page | Route | Phase | Contents |
|---|------|-------|-------|----------|
| 98 | 403 | — | 1 | Branded, role-aware "go back" |
| 99 | 404 | — | 1 | Branded, search box |
| 100 | 419 | — | 1 | Session expired, refresh prompt |
| 101 | 500 | — | 1 | Generic failure, support link |
| 102 | Maintenance (503) | — | 1 | Static, served from `resources/views/errors/503.blade.php` |

---

## Shared / Cross-Role, Media & Webhook Endpoints (non-screen routes in `routes/web.php`)

| Endpoint | Phase | Middleware / Auth | Purpose |
|----------|-------|-------------------|---------|
| `POST /webhooks/sslcommerz/*` | 6 | CSRF-exempt + `verify_sign` + Order Validation API | Gateway IPN, success/fail/cancel callbacks |
| `GET /media/invoices/{invoice}/download` | 6 | `auth`, `account_active`, `InvoicePolicy` | Authorized private PDF invoice download |
| `GET /media/credit-notes/{creditNote}/download` | 6 | `auth`, `account_active`, `InvoicePolicy` | Authorized private PDF credit note download |
| `GET /media/reviews/{review}/{index}` | 7 | `auth`, `account_active`, `ReviewPolicy` | Authorized private review photo stream |
| `GET /media/messages/{message}/attachment` | 7 | `auth`, `account_active`, `MessagePolicy` | Authorized private chat attachment download |
| `POST /reports` | 8 | `auth`, `account_active`, throttled | Content report submission (`review`, `message`, `vendor_profile`) |
| `POST /search/click` | 9 | `throttle:search` | Search click attribution for AI evaluation |

## Route totals

| Area | Screens |
|------|---------|
| Public + auth | 21 |
| Customer | 24 |
| Vendor | 25 |
| Admin | 22 |
| Support | 5 |
| System | 5 |
| **Total** | **102** |

## Shared UI components (Blade components, built in Phase 1, extended later)

`AppHeader` · `AppFooter` · `RoleNav` · `FlashMessages` · `FormField` · `TextInput` · `SelectInput` · `Textarea` · `Checkbox` · `FileUpload` · `Button` · `Modal` · `ConfirmDialog` · `Table` · `Pagination` · `EmptyState` · `Badge` (role/status/verified) · `StatCard` · `StarRating` · `RatingBreakdown` · `BookingStatusTimeline` · `MoneyDisplay` (poisha → BDT) · `DateRangePicker` · `ChartCard` · `MapPanel` · `ChatBubble` · `Avatar` · `VerifiedBadge` · `NotificationBell` · `LanguageSwitcher`

These live as kebab-case Blade templates in `resources/views/components/` (`<x-app-header />`, `<x-form-field>`, `<x-money-display>`, etc.) using `@props` and attribute bags. Plain HTML/SVG/CSS is preferred; small vanilla JS enhances `<dialog>` elements, slot selection, Leaflet maps, and optional chat polling.

## View directory tree (`resources/views/`)

```text
resources/views/
├── layouts/                          # Page shells (@extends / @section)
│   ├── public.blade.php              # client-vendor/app.css — public header + footer
│   ├── auth.blade.php                # client-vendor/app.css — minimal centered card
│   ├── customer.blade.php            # client-vendor/app.css — mobile bottom nav + topbar
│   ├── vendor.blade.php              # client-vendor/app.css — persistent sidebar (lg+)
│   ├── support.blade.php             # support/app.css — support-scoped sidebar
│   └── admin.blade.php               # admin/app.css — admin sidebar
│
├── components/                       # Reusable anonymous Blade components
│   ├── app-header.blade.php
│   ├── app-footer.blade.php
│   ├── role-nav.blade.php
│   ├── flash-messages.blade.php
│   ├── form-field.blade.php
│   ├── text-input.blade.php
│   ├── select-input.blade.php
│   ├── textarea.blade.php
│   ├── checkbox.blade.php
│   ├── file-upload.blade.php
│   ├── button.blade.php
│   ├── modal.blade.php
│   ├── confirm-dialog.blade.php
│   ├── table.blade.php
│   ├── pagination.blade.php
│   ├── empty-state.blade.php
│   ├── badge.blade.php
│   ├── verified-badge.blade.php
│   ├── avatar.blade.php
│   ├── stat-card.blade.php
│   ├── coming-soon-panel.blade.php
│   ├── money-display.blade.php
│   ├── date-range-picker.blade.php
│   ├── chart-card.blade.php
│   ├── map-panel.blade.php
│   ├── vendor-card.blade.php
│   ├── service-card.blade.php
│   ├── filter-sidebar.blade.php
│   ├── favorite-button.blade.php
│   ├── category-tree-item.blade.php
│   ├── addon-builder.blade.php
│   ├── onboarding-stepper.blade.php
│   ├── booking-status-timeline.blade.php
│   ├── slot-picker.blade.php
│   ├── weekly-availability-grid.blade.php
│   ├── star-rating.blade.php
│   ├── rating-breakdown.blade.php
│   ├── chat-bubble.blade.php
│   ├── notification-bell.blade.php
│   └── language-switcher.blade.php
│
├── public/                           # Public marketing, discovery & legal
│   ├── home.blade.php
│   ├── how-it-works.blade.php
│   ├── about.blade.php
│   ├── contact.blade.php
│   ├── faq.blade.php
│   ├── terms.blade.php
│   ├── privacy.blade.php
│   ├── cancellation-policy.blade.php
│   ├── search.blade.php
│   ├── vendor-profile.blade.php
│   └── categories/
│       ├── index.blade.php
│       └── show.blade.php
│
├── auth/                             # Fortify + app-owned auth screens
│   ├── login.blade.php
│   ├── register-customer.blade.php
│   ├── register-vendor.blade.php
│   ├── forgot-password.blade.php
│   ├── reset-password.blade.php
│   ├── verify-email.blade.php
│   ├── verify-phone.blade.php
│   ├── two-factor-setup.blade.php
│   ├── two-factor-challenge.blade.php
│   └── confirm-password.blade.php
│
├── customer/                         # Customer area (no top-level dashboard/)
│   ├── dashboard.blade.php
│   ├── favorites.blade.php
│   ├── notifications.blade.php
│   ├── bookings/
│   │   ├── index.blade.php
│   │   ├── show.blade.php
│   │   ├── wizard-step-1.blade.php
│   │   ├── wizard-step-2.blade.php
│   │   └── reschedule.blade.php
│   ├── payments/
│   │   ├── checkout.blade.php
│   │   └── return.blade.php
│   ├── reviews/
│   │   └── create.blade.php
│   ├── messages/
│   │   ├── index.blade.php
│   │   └── show.blade.php
│   ├── disputes/
│   │   ├── index.blade.php
│   │   ├── create.blade.php
│   │   └── show.blade.php
│   └── settings/
│       ├── profile.blade.php
│       ├── addresses.blade.php
│       ├── security.blade.php
│       ├── notifications.blade.php
│       └── preferences.blade.php
│
├── vendor/                           # Vendor area
│   ├── dashboard.blade.php
│   ├── verification.blade.php
│   ├── availability.blade.php
│   ├── portfolio.blade.php
│   ├── payouts.blade.php
│   ├── earnings.blade.php
│   ├── preview.blade.php
│   ├── onboarding/
│   │   ├── business.blade.php
│   │   ├── area.blade.php
│   │   ├── documents.blade.php
│   │   ├── services.blade.php
│   │   ├── availability.blade.php
│   │   └── review.blade.php
│   ├── bookings/
│   │   ├── index.blade.php
│   │   └── show.blade.php
│   ├── services/
│   │   ├── index.blade.php
│   │   ├── create.blade.php
│   │   └── edit.blade.php
│   ├── reviews/
│   │   └── index.blade.php
│   ├── messages/
│   │   ├── index.blade.php
│   │   └── show.blade.php
│   ├── disputes/
│   │   ├── index.blade.php
│   │   └── show.blade.php
│   └── settings/
│       ├── profile.blade.php
│       ├── documents.blade.php
│       └── notifications.blade.php
│
├── support/                          # Support area
│   ├── dashboard.blade.php
│   ├── disputes/
│   │   ├── index.blade.php
│   │   └── show.blade.php
│   ├── bookings/
│   │   └── index.blade.php
│   └── users/
│       └── index.blade.php
│
├── admin/                            # Admin area
│   ├── dashboard.blade.php
│   ├── analytics.blade.php
│   ├── payouts.blade.php
│   ├── ai-matching.blade.php
│   ├── verifications/
│   │   ├── index.blade.php
│   │   └── show.blade.php
│   ├── vendors/
│   │   ├── index.blade.php
│   │   └── show.blade.php
│   ├── users/
│   │   ├── index.blade.php
│   │   └── show.blade.php
│   ├── categories/
│   │   └── index.blade.php
│   ├── services/
│   │   └── index.blade.php
│   ├── bookings/
│   │   ├── index.blade.php
│   │   └── show.blade.php
│   ├── payments/
│   │   ├── index.blade.php
│   │   └── show.blade.php
│   ├── reviews/
│   │   └── index.blade.php
│   ├── disputes/
│   │   ├── index.blade.php
│   │   └── show.blade.php
│   ├── reports/
│   │   └── index.blade.php
│   ├── audit-log/
│   │   └── index.blade.php
│   └── settings/
│       └── index.blade.php
│
├── errors/                           # System error pages
│   ├── 403.blade.php
│   ├── 404.blade.php
│   ├── 419.blade.php
│   ├── 500.blade.php
│   └── 503.blade.php
│
├── mail/                             # Email templates (Phase 7)
│   ├── booking-confirmed.blade.php
│   ├── booking-reminder.blade.php
│   ├── payment-receipt.blade.php
│   └── review-request.blade.php
│
└── pdf/                              # mPDF templates w/ Bangla OTL (Phases 6 & 10)
    ├── invoice.blade.php
    └── vendor-earnings.blade.php
```

## Layout rules

- Mobile-first: single column below `md`, sidebar layouts from `lg`.
- The `vendor` and `admin` layouts use a persistent sidebar; `customer` uses bottom navigation on mobile.
- Public pages never render authenticated chrome.
- No page ships without: empty state, error state, and a keyboard-reachable primary action.
