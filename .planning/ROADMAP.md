# Roadmap: Kachei — Local Services Marketplace

## Overview

Build the trust loop in dependency order: a real app shell with unified marketplace identity and isolated staff authorization, then vendor identity and verification, then the catalog that makes vendors discoverable, then search, then the booking lifecycle, then payment, then the reviews and messaging that close the loop, then the admin and safety tooling that keeps it honest, then the evaluated AI ranking layer, and finally localization and vendor analytics. Each phase leaves the app runnable and testable.

## Phases

**Phase Numbering:**

- Integer phases (1, 2, 3): Planned milestone work
- Decimal phases (2.1, 2.2): Urgent insertions (marked with INSERTED)

- [x] **Phase 00.1: Landing Page Color Theme (INSERTED)** - Align the landing page canvas, header, slider, SVG accents, cards, payoff dot, and theme-color with the final palette (completed 2026-12-22)
- [ ] **Phase 1: Foundation, Auth & Roles** - Blade app shell, `account_type` identity, staff-only Spatie RBAC, forced staff 2FA, `CheckAccountStatus`, `DomainGuard`, OTP, addresses
- [ ] **Phase 2: Vendor Profiles & Verification** - Onboarding wizard, private documents with read-access audit trail, admin review, orthogonal vendor suspension, verified badge
- [ ] **Phase 3: Service Catalog** - Category tree, vendor services, pricing models, add-ons
- [ ] **Phase 4: Search & Discovery** - Keyword search, filters, sorting, map view, favorites
- [ ] **Phase 5: Booking System** - Availability, request/accept/reschedule, lifecycle, recurring, reminders, anti-self-dealing guard
- [ ] **Phase 6: Payments** - SSLCommerz collection, verification, change orders, invoices, refunds, payout ledger
- [ ] **Phase 7: Reviews, Messaging & Notifications** - Verified reviews, per-booking chat, email/SMS alerts
- [ ] **Phase 8: Admin, Disputes & Trust & Safety** - Verification queue, disputes, user management, audit log, staff self-dealing guard
- [ ] **Phase 9: AI Vendor Matching** - Learned relevance ranking with an NDCG evaluation and report
- [ ] **Phase 10: Localization & Vendor Analytics** - Bangla/English, vendor dashboards, CSV/PDF exports

## Phase Details

### Phase 00.1: Landing Page Color Theme (INSERTED)

**Goal**: Every surface on the public landing page matches the 60-30-10 palette in `docs/kachei_landing_page_final.md`.
**Depends on**: Nothing (inserted pre-foundation)
**Requirements**: None
**Success Criteria** (what must be TRUE):

  1. Canvas is `#F6EEE5` and the off-palette values `#FAF9F6`, `#5EEAD4`, `#2DD4BF`, and `#173a30` no longer appear on the landing page
  2. Header, How it works, Footer, cards, SVG accents, payoff dot, and budget slider use only the documented palette
  3. `npm run build` succeeds cleanly and `php artisan test --compact` passes

**Plans**: 1 plan (`00.1-01-PLAN.md`)

### Phase 1: Foundation, Auth & Roles

**Goal**: A working application shell with one `users` identity (`account_type`: `marketplace` | `staff`), staff-only Spatie roles (`admin`, `support`), enforced staff 2FA, account-level suspension/ban with session invalidation, and authorization that never relies on hiding UI or active dashboard mode.
**Depends on**: Nothing (first phase)
**Requirements**: PLAT-01, PLAT-02, PLAT-03, PLAT-04, PLAT-05, AUTH-01, AUTH-02, AUTH-03, AUTH-04, AUTH-05, AUTH-06, AUTH-07, AUTH-08, AUTH-09, AUTH-10, AUTH-11, AUTH-12
**Success Criteria** (what must be TRUE):

  1. A visitor can register as a `marketplace` user (default client capability), verify email, log out, and log back in; public registration can never assign `staff`
  2. A `marketplace` user choosing the vendor onboarding path lands in vendor onboarding with a `vendor_profiles` record, without needing a separate account
  3. A `marketplace` user hitting `/admin/...` or `/support/...` gets a 403; a `staff` user without `two_factor_confirmed_at` is redirected to forced 2FA setup (with setup endpoints and logout excluded to prevent redirect loops)
  4. `CheckAccountStatus` middleware blocks suspended/banned accounts on every authenticated request, and banning invalidates active DB sessions immediately
  5. Phone verification rejects expired, wrong, and reused OTPs
  6. `php artisan db:seed` provisions usable demo `marketplace` (client + vendor) and `staff` (`admin` + `support`) accounts with `php artisan permission:cache-reset` executed; marketplace demo data arrives as later phases add the required tables

**Plans**: 8 step-by-step plans (`01-01-PLAN.md` through `01-08-PLAN.md`)

### Phase 2: Vendor Profiles & Verification

**Goal**: A `marketplace` user can present a complete, document-verified `vendor_profiles` business identity on private storage that an admin can approve, with vendor suspension kept orthogonal to verification status.
**Depends on**: Phase 1
**Requirements**: VEND-01, VEND-02, VEND-03, VEND-04, VEND-05, VEND-06, VEND-07, VEND-08, VEND-09, VEND-10
**Success Criteria** (what must be TRUE):

  1. A `marketplace` user (new vendor-path signup or existing client clicking "Become a Vendor") completes the Phase 2 onboarding steps (business info, service area, documents, and submission — with verified phone required before submission) on a phone-sized screen and lands in `verification_status = pending`; non-onboarding `/vendor/*` routes redirect users without a `vendor_profiles` row to onboarding via `has_vendor_profile`; `staff` accounts are blocked from creating `vendor_profiles` via `DomainGuard`
  2. An admin can open submitted documents from private disk storage via an authorized controller route (streamed or short-lived signed URL) — never from `storage/app/public` — and approve or reject with a reason; both reads (`document.viewed`) and decisions are written to `audit_logs`
  3. Rejected vendors see the reason and can resubmit
  4. Approved vendors show a verified badge on their public profile
  5. Unverified or operationally suspended (`operational_status = suspended`) vendors cannot accept bookings; suspending a vendor does not overwrite `verification_status` or affect client capabilities

**Plans**: 5 step-by-step plans (`02-01-PLAN.md` through `02-05-PLAN.md`)

### Phase 3: Service Catalog

**Goal**: Admin-managed categories and vendor-priced services that the rest of the product can browse and book.
**Depends on**: Phase 2
**Requirements**: CATL-01, CATL-02, CATL-03, CATL-04, CATL-05, CATL-06, CATL-07, CATL-08
**Success Criteria** (what must be TRUE):

  1. An admin can build a two-level category tree and reorder it
  2. Deleting a category in use is refused with a count of blocking services
  3. A vendor can publish fixed, hourly, and quote-based services with add-ons
  4. Category pages list only approved vendors offering that category
  5. A vendor cannot attach a service to a category they are not verified for

**Plans**: 4 step-by-step plans (`03-01-PLAN.md` through `03-04-PLAN.md`)

### Phase 4: Search & Discovery

**Goal**: A visitor can find the right vendor by keyword, filter, and location, and a customer can save one.
**Depends on**: Phase 3
**Requirements**: SRCH-01, SRCH-02, SRCH-03, SRCH-04, SRCH-05, SRCH-06, SRCH-07, SRCH-08, SRCH-09
**Success Criteria** (what must be TRUE):

  1. A keyword search returns paginated matching services and vendors
  2. Filters and sorts can be combined and survive a page reload via the URL
  3. An empty result set renders a helpful empty state, not an error
  4. A customer (including a dual-role vendor booking another vendor) can save a vendor and find it again in favorites; self-favoriting own `vendor_profiles` row is rejected
  5. The public vendor profile shows services and portfolio; availability is added in Phase 5 and reviews/rating summary in Phase 7

**Plans**: 3 step-by-step plans (`04-01-PLAN.md` through `04-03-PLAN.md`)

### Phase 5: Booking System

**Goal**: A customer can request a real appointment against real availability, and both sides can drive it to completion.
**Depends on**: Phase 4
**Requirements**: BOOK-01, BOOK-02, BOOK-03, BOOK-04, BOOK-05, BOOK-06, BOOK-07, BOOK-08, BOOK-09, BOOK-10, BOOK-11, BOOK-12, BOOK-13, SRCH-10
**Success Criteria** (what must be TRUE):

  1. A customer is offered only genuinely free slots for the selected vendor
  2. Two concurrent requests for the same slot cannot both succeed
  3. A vendor can accept, decline with a reason, or propose another time
  4. Cancelling inside the policy window and outside it produce different outcomes
  5. Every status change is visible on the booking timeline
  6. Public profiles show the vendor's actual availability, and search filters by a date only when a genuinely free slot exists
  7. `DomainGuard` rejects self-booking (`client_id === vendor.user_id`) on creation

**Plans**: 5 step-by-step plans (`05-01-PLAN.md` through `05-05-PLAN.md`)

### Phase 6: Payments

**Goal**: Platform-managed merchant collection: vendor accepts first (`awaiting_payment`), customer pays via SSLCommerz sandbox with raw-POST `verify_sign`, Order Validation API (`amount` vs `store_amount`), and reconciliation; work is verified via 6-digit Arrival OTP (+ `photo_fallback`), proof, and 48h auto-verify; signed `vendor_ledger_entries` settle into weekly payout batches after risk-tiered holds (3/7/14d) with maker-checker controls. Full design: `.planning/PAYMENT-LIFECYCLE-DESIGN.md`.
**Depends on**: Phase 5
**Requirements**: PAY-01, PAY-02, PAY-03, PAY-04, PAY-05, PAY-06, PAY-07, PAY-08, PAY-09, PAY-10, PAY-11, PAY-12, PAY-13
**Success Criteria** (what must be TRUE):

  1. A verified sandbox payment moves `awaiting_payment → confirmed` and queues an immutable PDF invoice; confirmed refunds queue linked PDF `credit_notes`
  2. Forged, mismatched-amount, or replayed callbacks cannot mark a booking paid; `duplicate_captured` / `captured_after_expiry` auto-refund; missed webhooks recover via `sslcommerz:reconcile`
  3. Vendor accepts first (locking price), customer pays within `payment_window_hours`, and unpaid bookings expire with a 5m grace buffer
  4. Completion is verified via 6-digit Arrival OTP (+ `photo_fallback`), proof submission, and client confirm or 48h auto-verify; signed `vendor_ledger_entries` support negative carry-forward and enter weekly batches after 3/7/14d holds with maker-checker above threshold
  5. Async outbox refunds, supplemental change orders, and payout adjustments are traceable end to end in `payment_events` and `audit_logs`

**Plans**: 5 step-by-step plans (`06-01-PLAN.md` through `06-05-PLAN.md`)

### Phase 7: Reviews, Messaging & Notifications

**Goal**: The service loop closes with a verified review, a real conversation, and notifications that arrive.
**Depends on**: Phase 6
**Requirements**: REVW-01, REVW-02, REVW-03, REVW-04, REVW-05, REVW-06, REVW-07, REVW-08, MSG-01, MSG-02, MSG-03, MSG-04, MSG-05, MSG-06, MSG-07, MSG-08, MSG-09, SRCH-11
**Success Criteria** (what must be TRUE):

  1. The review form is unavailable before completion, unavailable after a second submission, and blocked when `client_id === vendor.user_id`
  2. A published review updates the vendor's aggregate rating
  3. A third party cannot read another booking's chat thread
  4. Booking confirmation sends an email and an SMS in the test environment
  5. A failed notification does not roll back the booking or payment
  6. Search rating filters/sorts, public profile summaries, and the home page's top-rated section use published reviews only

**Plans**: 4 step-by-step plans (`07-01-PLAN.md` through `07-04-PLAN.md`)

### Phase 8: Admin, Disputes & Trust & Safety

**Goal**: Operators can run the marketplace: verify, moderate, resolve disputes, and answer for every action.
**Depends on**: Phase 7
**Requirements**: ADMN-01, ADMN-02, ADMN-03, ADMN-04, ADMN-05, ADMN-06, ADMN-07, ADMN-08, ADMN-09, ADMN-10, ADMN-11, TRST-01, TRST-02, TRST-03, TRST-04, TRST-05, TRST-06
**Success Criteria** (what must be TRUE):

  1. The admin dashboard shows bookings, revenue, and top categories over a selectable range
  2. A dispute view shows the booking, chat log, and payment on one screen
  3. Resolving a dispute with a refund updates payment state and audit log together
  4. A support agent is refused verification and role-management actions via scoped Spatie permissions
  5. A staff member cannot be assigned to or act on a dispute or verification where they are a party (enforced at both assignment and action time)
  6. Every privileged action — including `document.viewed` reads — is attributable in the audit log

**Plans**: 4 step-by-step plans (`08-01-PLAN.md` through `08-04-PLAN.md`)

### Phase 9: AI Vendor Matching

**Goal**: Search ranks vendors by predicted fit, with a real evaluation that proves it beats a plain rating sort.
**Depends on**: Phase 8
**Requirements**: AI-01, AI-02, AI-03, AI-04, AI-05, AI-06, AI-07
**Success Criteria** (what must be TRUE):

  1. Search results carry a relevance score and default to best match
  2. The training pipeline produces a versioned model artifact from historical bookings
  3. The evaluation command prints NDCG@10 for the model and the baseline
  4. The model beats the baseline on the committed held-out set, or the command fails loudly
  5. A missing model file falls back to baseline ranking without an error page

**Plans**: 4 step-by-step plans (`09-01-PLAN.md` through `09-04-PLAN.md`)

### Phase 10: Localization & Vendor Analytics

**Goal**: The product reads naturally in Bangla and English, and vendors can see and export what they earned.
**Depends on**: Phase 9
**Requirements**: I18N-01, I18N-02, I18N-03, I18N-04, ANLY-01, ANLY-02, ANLY-03, ANLY-04, ANLY-05, ANLY-06
**Success Criteria** (what must be TRUE):

  1. Switching to Bangla changes the UI via `lang/bn.json` and persists across sessions (untranslated strings fall back to English)
  2. Amounts, dates, and numbers render correctly in both locales
  3. An invoice and an SMS render in the recipient's language
  4. A vendor dashboard shows earnings, volume, rating trend, and views for a date range
  5. CSV and PDF exports match the on-screen numbers for the same range

**Plans**: 4 step-by-step plans (`10-01-PLAN.md` through `10-04-PLAN.md`)

## Known v1 Limitations (explicitly accepted, not oversights)

- **No staff self-service account creation.** The only path to an `account_type = staff` row (`admin` or `support`) is `RoleUserSeeder`/`DemoSeeder` run at install time — there is no admin-invite screen or "create staff user" admin page anywhere in `PAGES.md`'s 102-page inventory. This is acceptable for a seeded portfolio/demo build. **Before this becomes a real business**, Phase 8 (or a new phase) needs an `Admin\StaffUserController` (create + assign Spatie role, gated on `manage-users`) so onboarding a second support hire doesn't require `php artisan tinker` over SSH.

## Progress

**Execution Order:**
Phases execute in numeric order: 00.1 → 1 → 2 → 3 → 4 → 5 → 6 → 7 → 8 → 9 → 10

| Phase | Plans Complete | Status | Completed |
|-------|----------------|--------|-----------|
| 00.1. Landing Page Color Theme | 1/1 | Complete | 2026-12-22 |
| 1. Foundation, Auth & Roles | 0/8 | Planned | - |
| 2. Vendor Profiles & Verification | 0/5 | Planned | - |
| 3. Service Catalog | 0/4 | Planned | - |
| 4. Search & Discovery | 0/3 | Planned | - |
| 5. Booking System | 0/5 | Planned | - |
| 6. Payments | 0/5 | Planned | - |
| 7. Reviews, Messaging & Notifications | 0/4 | Planned | - |
| 8. Admin, Disputes & Trust & Safety | 0/4 | Planned | - |
| 9. AI Vendor Matching | 0/4 | Planned | - |
| 10. Localization & Vendor Analytics | 0/4 | Planned | - |
