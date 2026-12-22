# Kachei — Local Services Marketplace

## What This Is

Kachei connects customers in a Bangladeshi city with verified local service professionals — electricians, tutors, mechanics, cleaners, plumbers — through real booking, upfront payment, and trust mechanics. Customers search, compare, book, pay, and review; vendors build a verified reputation and manage their own calendar; admins verify credentials and resolve disputes.

## Core Value

**A customer can book a verified professional, pay at booking, and know the vendor is only paid once the work is confirmed done.**
Every feature either feeds that loop (discovery → trust → booking → payment → review) or is cut from v1.

## Business Context

- **Customer**: Urban households and small businesses in a Bangladeshi city needing a one-off or recurring local service.
- **Revenue model**: Platform commission on each completed booking (deducted from vendor payout).
- **Success metric**: Completed bookings with a settled payment and a published review — i.e. the full loop closed.
- **Strategy notes**: `docs/Kachei-Full Project Spec.md` (overview only, not a complete spec).

## Requirements

### Validated

(None yet — ship to validate)

### Active

Full breakdown in `.planning/REQUIREMENTS.md`. High level:

- [ ] Unified marketplace identity (`users.account_type`: `marketplace` | `staff`) with default client capability, optional verified `vendor_profiles`, and restricted staff accounts (`admin`, `support`) with verified email and phone
- [ ] Enforced 2FA for all `staff` accounts and immediate session invalidation on account suspension/ban
- [ ] Vendor profiles with document-based admin verification, orthogonal vendor suspension, private document storage, and a verified badge
- [ ] Admin-managed category tree and vendor service catalog with fixed / hourly / quote pricing
- [ ] Search and discovery with filters, sorting, map view, and saved vendors
- [ ] Booking lifecycle with vendor accept/decline/reschedule, availability, recurring sessions, reminders, and anti-self-dealing guards (`client_id !== vendor.user_id`)
- [ ] Upfront booking payments with platform commission, invoices, refunds, and a payout ledger (payment flow provisional — see Phase 6)
- [ ] Verified-booking-only reviews with vendor responses and admin moderation
- [ ] Per-booking chat, in-app notifications, email and SMS for critical events
- [ ] Admin dashboard: verification queue, disputes, user management, audit log (including document read-access logs), platform analytics
- [ ] One evaluated AI feature (smart vendor matching) with a written evaluation report
- [ ] Bangla / English UI toggle
- [ ] Vendor-facing earnings analytics with CSV export

### Out of Scope

- Native mobile apps (React Native / Flutter) — web-first PWA is enough for v1; a mobile app needs a stable API contract first.
- Real vendor payouts (bank/mobile-wallet disbursement) — requires a licensed entity; v1 ships a simulated payout ledger.
- Vendor subscription plans and featured-placement billing — needs real money movement to be meaningful.
- Loyalty / rewards program — no repeat-volume data exists yet to tune it.
- Vendor team accounts (multiple staff per business) — multiplies every booking and permission rule; defer until single-vendor flow is proven.
- Real-time vendor location tracking — GPS streaming is a separate infrastructure concern.
- Push notifications — no PWA service worker in v1; in-app + email + SMS cover the critical events.
- Social login (Google/Facebook) — stretch goal, not on the critical path.
- Dynamic/no-code role or permission editor for staff — out of scope for v1; staff permissions are seeded and code-controlled.

## Context

- Greenfield application: the repo is a fresh Laravel 13 skeleton. Only the default `users`, `cache`, `jobs` tables exist — every domain table is new.
- The city model is Bangladeshi: divisions/districts/areas, BDT currency, bKash/Nagad/SSLCommerz as payment options.
- Most users will be on mid-range Android phones over mobile data — page weight and mobile layout are first-class concerns, not polish.
- Vendors are often low-tech: onboarding must be completable on a phone with photos taken in-app.
- Trust is the product. Verification, protected payments, private document handling, audit logging, and verified-booking-only reviews are load-bearing, not nice-to-haves.

## Constraints

- **Tech stack**: Laravel 13 (PHP 8.3+) + Blade templates + Tailwind 4 + minimal vanilla JavaScript — decided; server-rendered plain HTML/CSS, no Inertia, Vue, React, or Livewire.
- **Testing**: Pest 5 feature tests for auth, security boundaries, booking flow, payments, and policies — every phase ships with tests.
- **Payments**: sandbox gateway only (SSLCommerz sandbox primary, bKash/Nagad as alternates); no real money in v1.
- **SMS**: pluggable driver behind an interface; a log driver for local dev, a real Bangladeshi gateway or Twilio for production.
- **Storage**: local private disk in dev, S3-compatible private bucket in production; vendor documents must never be stored on a public disk or served directly.
- **Authorization**: enforced in policies, form requests, and shared domain guards (`DomainGuard`), never by hiding UI or trusting active dashboard mode.
- **Staff isolation**: staff accounts use separate corporate-style emails (e.g., `@kachei-internal`), are never self-registered, and cannot hold a `vendor_profiles` row or act on disputes/verifications where they are a party.
- **Documentation**: only `docs/` and `.planning/` artifacts; no ad-hoc README sprawl.
- **No dependency changes without approval** — new Composer/npm packages are proposed per phase, not installed silently.

## Key Decisions

| Decision | Rationale | Outcome |
|----------|-----------|---------|
| Laravel 13 + Blade templates + Tailwind 4 + minimal vanilla JS (no Inertia/Vue/React/Livewire) | Server-rendered plain HTML/CSS keeps pages fast and light on mid-range Android phones and mobile data; standard HTML forms and progressive enhancement cover availability slots, chat refresh, and maps without an SPA | Decided — approved for planning (not installed) |
| Auth engine = Laravel Fortify (headless), screens app-owned | Login, logout, password reset, email verification, and 2FA are the flows easiest to get subtly wrong; phone OTP, account types, and suspension are the project-specific half and stay ours | Approved (not installed) |
| Single `users` table + `account_type` (`marketplace` \| `staff`) + optional `vendor_profiles` | One identity, one `web` guard. Every `marketplace` user has client capability by default; vendor capability is a separate domain profile with verification. Eliminates duplicate accounts and gives an O(1) structural check separating consumers from staff | Approved — locked |
| Scoped Spatie Laravel Permission (staff-only) | Used strictly for `account_type = staff` (`admin`, `support`) with 8–12 coarse permissions max (`verify-vendors`, `resolve-disputes`, `moderate-reviews`, `view-audit-log`, `manage-users`, `view-financials`, etc.). Marketplace capabilities stay in plain Eloquent + Laravel Policies, never Spatie | Approved — locked |
| Enforced 2FA for staff via `EnsureStaffTwoFactorEnabled` | Fortify makes 2FA optional by default; middleware blocks `/admin/*` and `/support/*` until `two_factor_confirmed_at` is set (excluding setup endpoints and logout to prevent redirect loops). Optional for marketplace users | Approved — locked |
| Two-tier suspension (`users.status` vs. `vendor_profiles.operational_status`) | Vendor-level suspension (`active` \| `suspended`) pauses vendor operations without overwriting `verification_status` or locking out client capabilities. Account-level `status` (`active` \| `suspended` \| `banned`) is enforced by `CheckAccountStatus` middleware with active session invalidation on ban | Approved — locked |
| Shared `DomainGuard` for self-dealing prevention | Centralizes hard invariants: `staff` users cannot create `vendor_profiles`; `client_id !== vendor.user_id` for bookings, reviews, disputes, and chat; staff cannot assign or resolve disputes/verifications where they are a party | Approved — locked |
| Private document storage + read-access audit trail | NIDs and trade licences live on a private disk only and are served via authorized controller streaming or short-lived signed URLs. `audit_logs` records both state decisions and `document_viewed` read events | Approved — locked |
| Tailwind 4 via Vite; hand-rolled Blade components | Utility-first keeps the design system consistent; reusable Blade components with `@props` and attribute bags avoid licensing cost and fit the mobile-first plain HTML UI | Approved for planning (not installed) |
| SSLCommerz sandbox as the first gateway | Hosted checkout covers bKash/Nagad/cards in one integration, and it is the common Bangladeshi default | Approved for planning (not integrated) |
| AI flagship = Smart Vendor Matching (NDCG) | Self-contained ranking model with a real offline evaluation; no paid embedding API required to ship or measure | Approved for planning (not implemented) |
| Money in integer poisha (BDT minor unit) | Avoids float rounding in commission and payout math | Approved for planning |
| Simulated payout ledger, not real disbursement | Real payouts require a licensed entity; a ledger still exercises commission and reconciliation | Approved for planning |
| Payment flow (provisional) | Customer pays at booking, vendor is notified to start work, and after completion validation admin deducts commission and sends the vendor's share | Idea only — to be discussed during the build |
| Category tree via `parent_id` adjacency list | Depth is 2–3 levels; a closure table adds writes and complexity with no payoff | Approved for planning |
| Map provider = Leaflet + OpenStreetMap | Free map tiles without an API key or billing account | Approved for planning (not installed) |
| SMS uses `SmsDriver` with a log driver | Local development and tests work without a paid gateway; production adapter stays pluggable | Approved for planning (not implemented) |
| Vendor category approval is per-category | Admins approve the categories each vendor is verified to serve | Approved for planning |
| AI training data combines seeded history and live outcomes | Enables offline evaluation on fresh installs and can scale to real booking data | Approved for planning |
| Default locale is English with Bangla toggle | English default with Bangla support persisted per user and session | Approved for planning |
| Visual direction = "Sand & sage" (sand paper `#f4efe6`, deep olive `#4a5b43`, soft 20px cards, Nunito Sans) | Picked from three rendered pilots on the vendor profile plus a dense bookings table; the friendliest reading of "warm & human" that still holds up under table density | Approved — pilot lives in `resources/templates/sand-sage/` |
| PDF engine = `mccarlosen/laravel-mpdf` | Pure PHP with OpenType complex-script shaping (`useOTL => 0xFF`) so Bangla conjuncts (যুক্তাক্ষর) render properly; DomPDF breaks Bengali text | Approved for planning (not installed) |

---

*Last updated: 2026-12-21 — architecture locked: `account_type` discriminator, optional `vendor_profiles`, staff-only Spatie, enforced staff 2FA, two-tier suspension, `DomainGuard`, and private document read-access auditing.*
