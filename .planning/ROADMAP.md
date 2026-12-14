# Roadmap: Kachei — Local Services Marketplace

## Overview

Build the trust loop in dependency order: a real app shell and role-aware auth, then vendor identity and verification, then the catalog that makes vendors discoverable, then search, then the booking lifecycle, then escrow payment, then the reviews and messaging that close the loop, then the admin and safety tooling that keeps it honest, then the evaluated AI ranking layer, and finally localization and vendor analytics. Each phase leaves the app runnable and testable.

## Phases

**Phase Numbering:**

- Integer phases (1, 2, 3): Planned milestone work
- Decimal phases (2.1, 2.2): Urgent insertions (marked with INSERTED)

- [ ] **Phase 1: Foundation, Auth & Roles** - Inertia/Vue shell, accounts, roles, policies, OTP, addresses
- [ ] **Phase 2: Vendor Profiles & Verification** - Onboarding wizard, documents, admin review, verified badge
- [ ] **Phase 3: Service Catalog** - Category tree, vendor services, pricing models, add-ons
- [ ] **Phase 4: Search & Discovery** - Keyword search, filters, sorting, map view, favorites
- [ ] **Phase 5: Booking System** - Availability, request/accept/reschedule, lifecycle, recurring, reminders
- [ ] **Phase 6: Payments & Escrow** - Gateway, deposits, commission, invoices, refunds, payout ledger
- [ ] **Phase 7: Reviews, Messaging & Notifications** - Verified reviews, per-booking chat, email/SMS alerts
- [ ] **Phase 8: Admin, Disputes & Trust & Safety** - Verification queue, disputes, user management, audit log
- [ ] **Phase 9: AI Vendor Matching** - Learned relevance ranking with an NDCG evaluation and report
- [ ] **Phase 10: Localization & Vendor Analytics** - Bangla/English, vendor dashboards, CSV/PDF exports

## Phase Details

### Phase 1: Foundation, Auth & Roles

**Goal**: A working application shell with four roles, real authentication, and enforcement that does not rely on hiding UI.
**Depends on**: Nothing (first phase)
**Requirements**: PLAT-01, PLAT-02, PLAT-03, PLAT-04, PLAT-05, AUTH-01, AUTH-02, AUTH-03, AUTH-04, AUTH-05, AUTH-06, AUTH-07, AUTH-08, AUTH-09, AUTH-10
**Success Criteria** (what must be TRUE):

  1. A visitor can register as a customer, verify email, log out, and log back in
  2. A vendor registration lands in vendor onboarding, not the customer dashboard
  3. A customer typing a `/vendor/...` or `/admin/...` URL gets a 403, not a page
  4. Phone verification rejects expired, wrong, and reused OTPs
  5. `php artisan db:seed` provisions usable demo accounts for all four roles; marketplace demo data arrives as later phases add the required tables

**Plans**: 1 plan (`01-01-PLAN.md`)

### Phase 2: Vendor Profiles & Verification

**Goal**: A vendor can present a complete, document-verified business identity that an admin can approve.
**Depends on**: Phase 1
**Requirements**: VEND-01, VEND-02, VEND-03, VEND-04, VEND-05, VEND-06, VEND-07, VEND-08, VEND-09, VEND-10
**Success Criteria** (what must be TRUE):

  1. A vendor completes the Phase 2 onboarding steps (business information, service area, documents, and submission) on a phone-sized screen and lands in a pending state; service and availability steps are added in Phases 3 and 5
  2. An admin can open submitted documents and approve or reject with a reason
  3. Rejected vendors see the reason and can resubmit
  4. Approved vendors show a verified badge on their public profile
  5. A vendor cannot accept bookings while unverified

**Plans**: 1 plan (`02-01-PLAN.md`)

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

**Plans**: 1 plan (`03-01-PLAN.md`)

### Phase 4: Search & Discovery

**Goal**: A visitor can find the right vendor by keyword, filter, and location, and a customer can save one.
**Depends on**: Phase 3
**Requirements**: SRCH-01, SRCH-02, SRCH-03, SRCH-04, SRCH-05, SRCH-06, SRCH-07, SRCH-08, SRCH-09
**Success Criteria** (what must be TRUE):

  1. A keyword search returns paginated matching services and vendors
  2. Filters and sorts can be combined and survive a page reload via the URL
  3. An empty result set renders a helpful empty state, not an error
  4. A customer can save a vendor and find it again in favorites
  5. The public vendor profile shows services and portfolio; availability is added in Phase 5 and reviews/rating summary in Phase 7

**Plans**: 1 plan (`04-01-PLAN.md`)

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

**Plans**: 1 plan (`05-01-PLAN.md`)

### Phase 6: Payments & Escrow

**Goal**: Money can move through a sandbox gateway and is only released to the vendor when the job is done.
**Depends on**: Phase 5
**Requirements**: PAY-01, PAY-02, PAY-03, PAY-04, PAY-05, PAY-06, PAY-07, PAY-08, PAY-09, PAY-10, PAY-11, PAY-12
**Success Criteria** (what must be TRUE):

  1. A sandbox payment marks the booking paid and produces an invoice
  2. A forged or replayed callback cannot mark a booking paid
  3. A deposit payment leaves a computed balance due on completion
  4. Completing a booking releases escrow net of commission into the payout ledger
  5. A refund appears against the original payment and in the audit log

**Plans**: 1 plan (`06-01-PLAN.md`)

### Phase 7: Reviews, Messaging & Notifications

**Goal**: The service loop closes with a verified review, a real conversation, and notifications that arrive.
**Depends on**: Phase 6
**Requirements**: REVW-01, REVW-02, REVW-03, REVW-04, REVW-05, REVW-06, REVW-07, REVW-08, MSG-01, MSG-02, MSG-03, MSG-04, MSG-05, MSG-06, MSG-07, MSG-08, MSG-09, SRCH-11
**Success Criteria** (what must be TRUE):

  1. The review form is unavailable before completion and unavailable after a second submission
  2. A published review updates the vendor's aggregate rating
  3. A third party cannot read another booking's chat thread
  4. Booking confirmation sends an email and an SMS in the test environment
  5. A failed notification does not roll back the booking or payment
  6. Search rating filters/sorts, public profile summaries, and the home page's top-rated section use published reviews only

**Plans**: 1 plan (`07-01-PLAN.md`)

### Phase 8: Admin, Disputes & Trust & Safety

**Goal**: Operators can run the marketplace: verify, moderate, resolve disputes, and answer for every action.
**Depends on**: Phase 7
**Requirements**: ADMN-01, ADMN-02, ADMN-03, ADMN-04, ADMN-05, ADMN-06, ADMN-07, ADMN-08, ADMN-09, ADMN-10, ADMN-11, TRST-01, TRST-02, TRST-03, TRST-04, TRST-05, TRST-06
**Success Criteria** (what must be TRUE):

  1. The admin dashboard shows bookings, revenue, and top categories over a selectable range
  2. A dispute view shows the booking, chat log, and payment on one screen
  3. Resolving a dispute with a refund updates payment state and audit log together
  4. A support agent is refused verification and role-management actions
  5. Every privileged action is attributable in the audit log

**Plans**: 1 plan (`08-01-PLAN.md`)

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

**Plans**: 1 plan (`09-01-PLAN.md`)

### Phase 10: Localization & Vendor Analytics

**Goal**: The product reads naturally in Bangla and English, and vendors can see and export what they earned.
**Depends on**: Phase 9
**Requirements**: I18N-01, I18N-02, I18N-03, I18N-04, ANLY-01, ANLY-02, ANLY-03, ANLY-04, ANLY-05, ANLY-06
**Success Criteria** (what must be TRUE):

  1. Switching to Bangla changes the UI and persists across sessions
  2. Amounts, dates, and numbers render correctly in both locales
  3. An invoice and an SMS render in the recipient's language
  4. A vendor dashboard shows earnings, volume, rating trend, and views for a date range
  5. CSV and PDF exports match the on-screen numbers for the same range

**Plans**: 1 plan (`10-01-PLAN.md`)

## Progress

**Execution Order:**
Phases execute in numeric order: 1 → 2 → 3 → 4 → 5 → 6 → 7 → 8 → 9 → 10

| Phase | Plans Complete | Status | Completed |
|-------|----------------|--------|-----------|
| 1. Foundation, Auth & Roles | 0/1 | Planned | - |
| 2. Vendor Profiles & Verification | 0/1 | Planned | - |
| 3. Service Catalog | 0/1 | Planned | - |
| 4. Search & Discovery | 0/1 | Planned | - |
| 5. Booking System | 0/1 | Planned | - |
| 6. Payments & Escrow | 0/1 | Planned | - |
| 7. Reviews, Messaging & Notifications | 0/1 | Planned | - |
| 8. Admin, Disputes & Trust & Safety | 0/1 | Planned | - |
| 9. AI Vendor Matching | 0/1 | Planned | - |
| 10. Localization & Vendor Analytics | 0/1 | Planned | - |
