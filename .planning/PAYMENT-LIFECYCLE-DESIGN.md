# Kachei — Payment, Booking & Vendor Payout Architecture (Hardened)

**Status:** Production-grade planning specification (audited for bugs, loopholes, fraud, accounting integrity, and concurrency).
**Model:** **Platform-Managed Merchant Collection with a Signed Double-Entry-Style Vendor Ledger.**
**Scope:** Implementation-ready planning for v1 (sandbox collection + simulated payout ledger) with a drop-in upgrade path to v2 (live SSLCommerz + automated MFS/bank disbursement rails).

---

## 1. Executive Critique of the Initial 6-Step Concept

The initial concept proposed:
1. Client books a service and pays upfront.
2. Payment goes to the platform admin.
3. Admin confirms the booking and notifies the vendor.
4. Vendor visits the client and completes the work.
5. Client and vendor confirm job completion.
6. Admin deducts platform commission and pays the remaining amount to the vendor.

### Where we changed it — and why

| Initial Step | Flaw / Loophole | Hardened Design |
|---|---|---|
| **1 → 3: Pay before vendor accepts; Admin confirms every booking** | Paying before vendor availability is confirmed creates avoidable refund traffic (gateway MDR fees are often non-refundable; refunds take 5–7 working days). Manual admin confirmation bottlenecks every normal booking. | **Vendor accepts first (locks final price) → `awaiting_payment` → Client pays within `payment_window_hours` → Verified IPN moves to `confirmed` & notifies vendor.** Admin handles **exceptions only**. |
| **2: "Payment goes to platform admin"** | Ambiguous personal-account wording creates compliance and audit risk. | Payments settle into the **platform's corporate merchant bank account** via SSLCommerz. Every poisha is tracked in immutable tables (`payments`, `payment_events`, `vendor_ledger_entries`, `audit_logs`). |
| **5: Require both client and vendor confirmation** | Dual manual opt-in gives either party unilateral veto power: an unresponsive or malicious client can freeze vendor earnings forever. | **Multi-signal verification:** 6-digit **Arrival OTP** (proves physical arrival only, NOT completion) → Vendor submits completion + proof photos → **48-hour client confirm-or-dispute window** → **auto-verify** if no dispute opened. |
| **6: Admin deducts & pays per booking** | Ad-hoc per-booking transfers do not scale and cause math/double-pay errors. | Commission is snapshotted at capture. Verified bookings enter `vendor_ledger_entries` and move past **`payout_hold_days`** (longer for new vendors / high-value jobs) into **scheduled weekly batches** (`vendor_payouts`). |
| **Missing: Scope changes on-site** | Real service jobs uncover extra work on-site; without an in-platform flow, vendors demand cash off-platform. | **In-platform Change Order (`booking_change_orders`)**: max 1 pending per booking, expires automatically, requires client approval + supplemental gateway payment (`payments.type = supplemental`). |
| **Missing: Refunds, clawbacks, duplicate captures** | Mutable `status` rows cannot safely represent partial refunds, negative carry-forward balances, late webhooks, or failed refund API calls. | Immutable **`vendor_ledger_entries`** (signed `bigInteger` poisha), **`duplicate_captured` / `captured_after_expiry`** auto-refund paths, **outbox-pattern async refunds** (`refund_pending → refund_succeeded|refund_failed`), and **Credit Notes** (never overwrite issued invoices). |

---

## 2. Recommended Payment Architecture

```
Client Browser / Phone
   │
   ▼
Kachei Laravel Backend (Merchant of Record / Platform Collector)
   ├── 1. Collection Layer: PaymentGatewayDriver interface
   │      ├── v1: SslCommerzSandboxDriver (hosted checkout: Cards, bKash, Nagad, Rocket, Net Banking)
   │      └── v2: SslCommerzLiveDriver (+ optional direct bKash Tokenized PGW)
   │
   ├── 2. Verification, Idempotency & Reconciliation Layer
   │      ├── CSRF-exempt IPN webhook + raw-POST verify_sign check
   │      ├── Mandatory server-to-server Order Validation API (status, exact amount, currency_type=BDT)
   │      ├── payment_events (immutable log with UNIQUE event_key)
   │      ├── Booking-level duplicate-capture & late-expiry detector (auto-refunds excess captures)
   │      └── sslcommerz:reconcile (every 15m, withoutOverlapping, exponential backoff)
   │
   ├── 3. Financial Integrity Layer (integer poisha, BDT only, zero floats, restrictOnDelete)
   │      ├── payments (full, supplemental, refund, chargeback_debit) + store_amount & gateway_fee
   │      ├── vendor_ledger_entries (append-only SIGNED bigInteger poisha ledger; UNIQUE idempotency_key)
   │      ├── booking_change_orders (on-site scope changes, max 1 pending)
   │      ├── invoices (immutable sequential PDFs) + credit_notes (for refunds; never overwrite invoices)
   │      ├── platform_settings (commission, hold windows, fees, maker-checker threshold)
   │      └── audit_logs (append-only actor, role, IP, before/after JSON diff)
   │
   └── 4. Payout / Disbursement Layer: PayoutRailDriver interface
          ├── v1: SimulatedLedgerPayoutDriver (weekly batch + maker-checker + admin mark-paid)
          └── v2: BkashDisbursementDriver / NagadPayoutDriver / Corporate BEFTN-NPSB batch export
```

### Non-Negotiable Financial Invariants
1. **Integer poisha everywhere:** `unsignedBigInteger` for payment amounts; **`bigInteger` (signed)** for `vendor_ledger_entries.amount_signed` and adjustments. **Never floats.**
2. **Never trust client input for amounts:** `POST /checkout` and `POST /change-orders/{id}/approve` always read the payable amount strictly from locked DB records (`bookings.total_amount` / `booking_change_orders.amount`).
3. **Separate `amount` vs `store_amount`:** Always validate customer payment integrity against SSLCommerz `amount` (`currency_amount` when FX), and record `store_amount` + `gateway_fee = amount - store_amount` separately for exact bank reconciliation.
4. **Immutable financial records:** Never hard-delete `payments`, `payment_events`, `vendor_ledger_entries`, `invoices`, `credit_notes`, `vendor_payouts`, or `audit_logs` (`restrictOnDelete` FKs, 7+ year retention target for audit/tax compliance).
5. **Outbox / async external calls:** Never hold a DB transaction open while calling SSLCommerz HTTP APIs, generating PDFs, or sending emails/SMS. Commit state fast → dispatch queued job with `afterCommit()`.
6. **Payout idempotency:** `payout_items.payment_id` is `UNIQUE` (for full/supplemental settlement allocations) AND every ledger debit/credit carries a `UNIQUE idempotency_key`.

---

## 3. SSLCommerz Research & Bangladesh Provider Comparison

### 3.1 SSLCommerz Capabilities, Gotchas & Limitations

| Capability | Supported? | Implementation Details & Gotchas |
|---|---|---|
| **Central collection** (Cards, bKash, Nagad, Rocket, Internet Banking, EMI) | **Yes** | Primary PSO-licensed aggregator. Single hosted checkout covers nearly all local rails. |
| **Marketplace split payments / sub-merchant wallets** | **No** | Single-merchant gateway. 100% of funds settle into the platform's master corporate bank account. No Stripe Connect–style routing. |
| **Automated vendor payouts / B2C disbursements** | **No** | Must pair with an MFS Disbursement API (bKash/Nagad) or corporate bank rail (BEFTN/NPSB). |
| **Order Validation API** | **Yes** | `GET {base}/validator/api/validationserverAPI.php` (`val_id`, `store_id`, `store_passwd`, `v=1|4`, `format=json`). Expect `VALID` or `VALIDATED`. |
| **IPN (Instant Payment Notification)** | **Yes** | `POST` webhook with `verify_sign` and `verify_key`. **Gotcha:** Pass **raw POST strings** to MD5 `verify_sign` verification; never rely on `verify_sign` alone without calling `validationserverAPI.php`. |
| **`store_amount` vs `amount`** | **Critical** | `amount` = customer paid; `store_amount` = net after SSLCommerz MDR. Never compare `store_amount` against `bookings.total_amount`. |
| **Transaction Query API** | **Yes** | `merchantTransIDvalidationAPI.php` by `tran_id` for recovering missed webhooks. |
| **Full & Partial Refund API** | **Yes** | Requires `bank_tran_id`, `refund_amount`, `refund_remarks`, `refe_id`. **Gotcha:** API returns async `processing`/`success`/`failed` + `refund_ref_id`. Takes **5–7 working days** to reflect for customer. Never mark `refunded` until confirmed. |
| **Chargebacks** | **Facilitated** | Bank disputes route through SSLCommerz; platform submits POD (invoice, Arrival OTP log, completion photos, chat log). Final ruling follows card network (Visa/Mastercard/Amex) rules. |
| **Environments** | **Yes** | Sandbox: `https://sandbox.sslcommerz.com` · Live: `https://securepay.sslcommerz.com`. |

### 3.2 Fees, Settlement & Compliance (Bangladesh)
- **Setup fee:** ~BDT 25,500 one-time non-refundable (Basic; enterprise negotiated rates vary).
- **Transaction fees (MDR):** ~**2.5%** local Visa/Mastercard/bKash/Nagad/Rocket; ~**3.5%** Amex (plus applicable VAT/channel terms in merchant agreement).
- **Settlement cycle:** Typically **weekly** via **BEFTN** to the corporate/proprietorship bank account.
- **KYB required for live:** Trade License, TIN, BIN/VAT certificate (where applicable), corporate bank account, director/proprietor NID, published Terms of Service, Privacy Policy, and Refund/Cancellation Policy.
- **Bangladesh Bank regulatory boundary:** Platform collection and vendor payout flows fall under the Payment and Settlement Systems Act and PSO/PSP guidelines. **Action before live launch:** obtain written review from Bangladeshi legal counsel and the acquiring bank regarding fund-holding/payout wording and NBR VAT/TDS obligations on commissions and vendor payouts.

### 3.3 Alternative Collection Gateways (Bangladesh)

| Provider | Type | Typical Fees / Setup | Role for Kachei |
|---|---|---|---|
| **SSLCommerz** | Aggregator (PSO) | ~৳25,500 setup; ~2.5% cards/MFS, 3.5% Amex | **Primary collection gateway.** |
| **PortPos (PortWallet)** | Aggregator | Low / often zero setup; ~2.5% cards, ~2.2% MFS (+ flat fee) | Cost-effective backup aggregator. |
| **aamarPay** | Aggregator | Custom quote (~1.85%–2.75%) | Alternative aggregator. |
| **shurjoPay** | Aggregator (PSO) | Custom quote | Security/compliance-focused alternative. |
| **bKash Merchant PGW (Direct)** | Direct MFS | Commercial quote | Best **v2 add-on** for **Tokenized Checkout** (1-click repeat bKash payments). |

---

## 4. Vendor Payout Strategy & Signed Ledger

### 4.1 Signed Vendor Ledger (`vendor_ledger_entries`)
Instead of computing payouts loosely from mutable `payments.status` columns, every financial event affecting a vendor appends an **immutable signed entry** (`amount_signed` in poisha):
- `payment_earned` (`+amount` gross verified share)
- `commission_fee` (`-platform_fee` snapshotted at capture)
- `refund_reversal` (`-refund_vendor_share` when a refund is confirmed)
- `commission_reversal` (`+reversed_fee` proportional commission credit on refund)
- `chargeback_debit` (`-chargeback_amount` on lost chargeback)
- `payout_disbursed` (`-net_paid` when payout batch succeeds)
- `payout_reversal` (`+net_paid` if bank/MFS disbursement fails & bounces)
- `manual_adjustment` (`+/-` admin adjustment with mandatory reason + maker-checker)

**Payable Balance Formula:**
- `available_balance` = `SUM(amount_signed)` for entries that are **eligible** (`available_at <= now()`, no open dispute, no `chargeback_pending`, vendor not `banned` / `held_compliance`).
- **Negative carry-forward:** If `available_balance <= 0` (e.g., vendor owes a clawback from a past chargeback), **no payout is sent** (`net_amount = 0`); the negative balance stays on the ledger and automatically offsets future earnings!

### 4.2 Hold Windows (Risk-Tiered)
- **Standard verified vendor:** `payout_hold_days` = **3 days** post-verification.
- **New vendor (< 3 completed bookings):** `new_vendor_payout_hold_days` = **7 days**.
- **High-value booking (> `high_value_hold_threshold`, default BDT 15,000):** **14 days** (mitigates stolen-card cash-out).
- **Vendor banned / under fraud review:** Immediate **`held_compliance`** freeze on all unpaid payout batches.

### 4.3 v1 Simulated Ledger vs. v2 Automated Rails (`PayoutRailDriver`)
- **v1:** Weekly aggregation (`payouts:aggregate-weekly`) creates `vendor_payouts` (`pending`). Admin reviews, optionally requires **second-admin approval (maker-checker)** above `payout_approval_threshold` (default BDT 25,000), and marks paid with bank/MFS ref.
- **v2:** Drop-in drivers for:
  - **bKash B2C Disbursement API** (instant 24/7, mobile wallets)
  - **Nagad Disbursement API** (instant 24/7, mobile wallets)
  - **BEFTN Corporate Bulk File** (batch, low/negligible fee, bank accounts)
  - **NPSB** (instant 24/7, urgent/high-value bank transfers)

### 4.4 Payout Account Security (`vendor_payout_accounts`)
- Encrypted account number at rest; masked in UI (`****1234`).
- Any add/edit requires **current password + Phone OTP**.
- Triggers **48-hour cooling hold** (`cooling_until`) before any payout can be sent to the new account.
- Sends **immediate SMS + email alert to the previous phone/email** ("Payout account changed — contact support if this wasn't you").

---

## 5. Exact Math Rules: Commission, Partial Refunds & MDR

All integer poisha using half-up integer rounding (`(int) round($val)`):

1. **At Payment Capture (`full` or `supplemental`):**
   - `platform_fee = round(amount * commission_rate_snapshot)`
   - `gateway_fee = amount - store_amount` (from SSLCommerz; 0 if unavailable in sandbox)
   - `vendor_gross_share = amount - platform_fee`
2. **At Partial Refund (`refund_amount` against an original payment):**
   - Invariant: `SUM(active refunds: pending|processing|succeeded) + new_refund <= original.amount` (enforced under `lockForUpdate()`).
   - **Proportional Commission Reversal (default):**
     - `remaining_gross = original.amount - cumulative_refunded`
     - `target_fee = round(remaining_gross * original.commission_rate_snapshot)`
     - `commission_reversal = prior_net_fee - target_fee`
     - `vendor_reversal = refund_amount - commission_reversal`
   - **Gateway MDR Allocation:**
     - **Vendor-fault / system-fault / duplicate capture:** Platform absorbs non-refundable gateway MDR; client receives 100% of refund.
     - **Client-fault late cancel:** Covered by `late_cancel_fee_pct` (default 20%: 15% vendor, 5% platform covering MDR & ops).
3. **Invoice & Credit Note Integrity:**
   - Every successful payment (`full` or `supplemental`) emits an **immutable sequential Invoice** (`KC-INV-YYYY-XXXXXX`). **Never overwrite or delete an issued invoice.**
   - Every confirmed refund (`refund_succeeded`) emits a **linked Credit Note** (`KC-CN-YYYY-XXXXXX`) referencing the original Invoice number.

---

## 6. Hardened State Machines

### 6.1 Booking State Machine (`bookings.status`)

```mermaid
stateDiagram-v2
    [*] --> requested
    requested --> declined : Vendor declines (reason required)
    requested --> cancelled : Customer cancels / acceptance timeout
    requested --> awaiting_payment : Vendor accepts (price locked, payment_expires_at set)

    awaiting_payment --> confirmed : Verified primary payment (IPN / reconcile)
    awaiting_payment --> cancelled : Unpaid expiry (+5m grace) / customer cancels

    confirmed --> in_progress : 6-digit Arrival OTP verified (or photo fallback)
    confirmed --> cancelled : Policy cancel / vendor or client no-show
    confirmed --> disputed : Pre-work dispute

    in_progress --> completion_pending : Vendor submits complete (+ proof photos)
    in_progress --> cancelled_after_arrival : Abort w/ visit fee (e.g. blocked change order)
    in_progress --> disputed : Issue raised mid-job

    completion_pending --> completed : Client confirms OR 48h auto-verify
    completion_pending --> disputed : Client disputes within 48h

    completed --> disputed : Late dispute grace (while payment settled & pre-payout)

    disputed --> completed : Admin resolves (release / split)
    disputed --> cancelled : Admin resolves (full refund)
    disputed --> cancelled_after_arrival : Admin resolves (visit fee only)

    completed --> [*]
    declined --> [*]
    cancelled --> [*]
    cancelled_after_arrival --> [*]
```

### 6.2 Payment State Machine (`payments.status`)

```mermaid
stateDiagram-v2
    [*] --> pending
    pending --> paid : Verified IPN / reconcile (booking awaiting_payment)
    pending --> duplicate_captured : Verified IPN BUT booking already has paid primary!
    pending --> captured_after_expiry : Verified IPN BUT booking cancelled/expired!
    pending --> failed : Gateway fail / confirmed unpaid timeout
    pending --> cancelled : User aborted checkout

    failed --> pending : New attempt row (unique tran_id)
    cancelled --> pending : New attempt row (unique tran_id)

    duplicate_captured --> [*] : Auto-enqueues child refund row (refund_status = refund_pending)
    captured_after_expiry --> [*] : Auto-enqueues child refund row (refund_status = refund_pending)

    paid --> held : Dispute or chargeback opened
    paid --> settled : Completion verified (credits vendor_ledger_entries)
    paid --> partially_refunded : Confirmed partial refund
    paid --> refunded : Confirmed full refund

    held --> settled : Dispute resolved for vendor
    held --> partially_refunded : Split resolution refund (remaining share settles)
    held --> refunded : Dispute resolved for client

    settled --> partially_refunded : Post-completion partial refund (remaining share eligible)
    settled --> refunded : Post-completion full refund
    settled --> chargeback_pending : Bank chargeback notice
    chargeback_pending --> settled : Chargeback won
    chargeback_pending --> charged_back : Chargeback lost (ledger debit/clawback)
```

*(Note: `type = refund` child rows carry their own `refund_status`: `refund_pending → refund_processing → refund_succeeded | refund_failed`.)*

### 6.3 Vendor Payout Batch State Machine (`vendor_payouts.status`)

```mermaid
stateDiagram-v2
    [*] --> pending : Weekly aggregation (locked rows)
    pending --> awaiting_approval : Net > payout_approval_threshold (maker-checker)
    pending --> processing : Admin initiates (or auto rail)
    awaiting_approval --> processing : Second admin approves (approved_by != created_by)
    awaiting_approval --> held_compliance : Fraud/ban alert
    pending --> held_compliance : Vendor banned / fraud freeze
    held_compliance --> pending : Compliance clears freeze
    held_compliance --> cancelled : Fraud confirmed (funds forfeited/refunded)
    processing --> paid : Confirmed bank/MFS ref or webhook OK
    processing --> failed : Bounced / invalid account (ledger reversal posted)
    failed --> pending : Vendor fixes account (+48h cooling) & admin retries
    paid --> [*]
```

---

## 7. Complete Edge-Case, Loophole & Failure Matrix (30 Scenarios)

### A. Booking, Acceptance & Timing
| # | Scenario | Responsible | System Action & Fix | Financial Consequence | Abuse / Failure Prevention |
|---|---|---|---|---|---|
| 1 | Vendor declines booking after request | Vendor | No payment exists yet (`requested`); slot freed, reason required | ৳0 charged, ৳0 refund | Pay-after-accept (`awaiting_payment`) eliminates pre-acceptance refunds |
| 2 | Client doesn't pay after vendor accepts | Client | `bookings:expire-unpaid` (with **5m grace buffer**) cancels `awaiting_payment`, frees slot | ৳0 charged | Automated reminders at 50% & 90% of `payment_window_hours`; repeat-abandon flag |
| 3 | Client pays **after** unpaid expiry (`captured_after_expiry`) | System / Race | Lock `booking` + `vendor_profile`. **Never** silently double-book a freed slot! Mark `captured_after_expiry`, auto-enqueue 100% refund | 100% auto-refund; notify client to pick new slot | 5-minute grace buffer + atomic booking lock |
| 4 | Vendor accepts & client pays, vendor refuses to visit | Vendor | Cancel booking, auto-enqueue 100% refund, add `user_flags: vendor_cancel` | 100% refund; 0 to vendor | Reliability penalty in Phase 9 ranking; repeat offender suspension |
| 5 | Vendor no-show (no Arrival OTP by `slot + 30m`) | Vendor | Client gets 1-click "Report Vendor No-Show" → cancel + auto-refund + `no_show` flag | 100% refund; 0 to vendor | Automated pre-slot reminders + no-show threshold suspension |
| 6 | Client no-show (unreachable at address) | Client | Vendor logs check-in attempt + 2 in-app contact attempts + waits 30m → `cancelled_after_arrival` | Refund minus `visit_fee_amount` (BDT 300 default) | Evidence logged (timestamps + calls/chat) before fee applies |
| 7 | Recurring series (`booking_series`) partial failure | Client | **Each child booking is paid independently** — never collect 8 weeks upfront | Failed session #3 skipped/paused; sessions #4–#8 unaffected | Reduces chargeback/advance-payment risk dramatically |

### B. Payment Gateway, Webhooks & Concurrency
| # | Scenario | Responsible | System Action & Fix | Financial Consequence | Abuse / Failure Prevention |
|---|---|---|---|---|---|
| 8 | Two concurrent `Pay Now` tabs succeed (`duplicate_captured`) | Race condition | IPN locks `booking`. First `full` payment = `paid`. Second `full` payment = **`duplicate_captured`** → auto-enqueue 100% refund + admin alert | Excess capture refunded 100%; client charged exactly once | Booking-level lock + unique primary-payment check |
| 9 | SSLCommerz succeeds, redirect/IPN dropped | Gateway / Network | `sslcommerz:reconcile` polls `merchantTransIDvalidationAPI.php` every 15m (`withoutOverlapping`) | Payment transitions `pending → paid` safely once verified | Exponential backoff; never mark `failed` on transient 5xx |
| 10 | Forged webhook or tampered amount in POST | Attacker | Raw `verify_sign` check + mandatory `validationserverAPI.php` + compare exact integer poisha of `amount` + `currency_type === 'BDT'` | Rejected; `payment_events` logs `signature_valid=false` | Never trust browser redirect or form `amount` field |
| 11 | Replayed IPN webhook (sent 5 times) | Gateway / Attacker | `payment_events.event_key` `UNIQUE` + `lockForUpdate()`; returns `200 OK` no-op if already processed | Zero double credits, zero duplicate invoices | Idempotent event log + row locks |
| 12 | `store_amount` vs `amount` mismatch trap | Dev bug | Compare customer charge against `amount`; persist `store_amount` + `gateway_fee` separately | Accurate bank reconciliation & P&L | Unit test asserting MDR ≠ failure |
| 13 | Refund API times out or returns `FAILED` | Gateway | Refund runs asynchronously (`refund_pending → refund_processing → refund_succeeded|refund_failed`) with `refe_id` | Parent stays unchanged until confirmed; retries safely | Outbox pattern + admin retry queue on `refund_failed` |
| 14 | Partial refund over-refund race (2 admins click at once) | Concurrency | `lockForUpdate()` on parent payment; check `SUM(pending|processing|succeeded refunds) + new <= original.amount` | Second request rejected with 422 | Row-level lock + DB transaction |
| 15 | Price tampering between checkout page & submit | Attacker | Server ignores POSTed amount; reads locked `bookings.total_amount` / `change_order.amount` | Impossible to underpay | Strict server-derived amount |

### C. On-Site Work, Scope Changes & Arrival Verification
| # | Scenario | Responsible | System Action & Fix | Financial Consequence | Abuse / Failure Prevention |
|---|---|---|---|---|---|
| 16 | Actual work exceeds described scope on-site | Both | Vendor submits **Change Order** (max 1 `pending`, photo + price, `expires_at`). Client approves & pays `supplemental` | Only approved + paid supplemental work is guaranteed | Clear upfront scope + in-platform change order |
| 17 | Client rejects essential on-site Change Order | Both | Option A: do original scope. Option B: mutual `cancelled_after_arrival` with `visit_fee_amount` | Remaining balance refunded minus visit fee | Photo evidence required if claiming job unworkable |
| 18 | Original booking refunded while `supplemental` payment exists | System | Refunds/settlements/disputes aggregate **all** `full` + `supplemental` rows for `booking_id` | Zero orphaned supplemental payments | Booking-aggregate financial service |
| 19 | Arrival OTP brute-force or phone-dead fallback | Attacker / Client | **6-digit** hashed OTP, 5 max attempts, valid `[slot-2h, slot+4h]`. Fallback: photo check-in (`arrival_method = photo_fallback`) | Arrival proven; fallback flagged for higher dispute scrutiny | Rate limit + lockout + expiry window |
| 20 | Vendor asks for cash outside platform | Vendor | In-chat warning banner + 1-click "Report off-platform request" button | Off-platform payments **explicitly unprotected** | Policy ban + suspension of `operational_status` |

### D. Completion, Disputes & Chargebacks
| # | Scenario | Responsible | System Action & Fix | Financial Consequence | Abuse / Failure Prevention |
|---|---|---|---|---|---|
| 21 | Vendor marks complete, client is unresponsive | Client | Reminders at 0h, 24h, 40h; **48h auto-verify** (`auto_timeout`) → `completed`, payment `settled` | Vendor gets full net share after hold window | Eliminates silent veto |
| 22 | Client claims incomplete/bad work within 48h | Client / Admin | Payment transitions `paid → held`; dispute bundles Arrival OTP, proof photos, change orders, chat transcript | Funds held; admin resolves `release`, `refund`, `partial_split`, or `rework` | Mandatory evidence on quality disputes |
| 23 | Client discovers defect *during* 3-day payout hold (after 48h) | Client | **Late Dispute Grace** allowed while payment is `settled` and **not yet paid out** → flips to `held` | Removed from pending batch until resolved | Protects clients while still pre-payout |
| 24 | Client deliberately refuses to approve work | Bad-faith client | Upfront payment already captured! Unjustified dispute rejected by admin based on OTP + photos + chat | Vendor paid 100% net; client flagged | Upfront capture + evidence-only adjudication |
| 25 | Refund / chargeback **after** vendor payout (`charged_back`) | Bank / Platform | Post negative `chargeback_debit` to `vendor_ledger_entries`. Auto-offsets future payouts; negative carry-forward if balance < 0 | No `unsignedBigInteger` crash; submit evidence to SSLCommerz | Tiered hold windows (3/7/14d) + card evidence kit |

### E. Fraud, Admin Integrity & Operational Edge Cases
| # | Scenario | Responsible | System Action & Fix | Financial Consequence | Abuse / Failure Prevention |
|---|---|---|---|---|---|
| 26 | Stolen card cash-out (fake client + fake vendor collusion) | Fraudster | Flag matching IP/device hash, card BIN/last4, instant-confirm (< 60s), abnormal velocity; **14-day hold** on new vendors / > ৳15,000 | Freeze payouts (`held_compliance`) pending KYC/bank check | Risk-tiered holds + anomaly dashboard |
| 27 | Vendor payout account hijack (ATO) | Attacker | Require **password + Phone OTP** to edit; **48-hour cooling hold**; SMS/email alert to *old* phone/email | Payout held until cooling ends / owner confirms | Prevents instant batch draining |
| 28 | Rogue/careless admin issues huge refund or double-pays | Insider / Error | **Maker-checker** (`requested_by !== approved_by`) for refunds/batches > ৳25,000 + re-auth password + 2FA | Zero unilateral large payouts; full `audit_logs` diff | Dual control + mandatory 2FA |
| 29 | Vendor suspended or banned mid-job / pre-payout | Vendor | Block new bookings immediately; **banned** freezes unpaid batches (`held_compliance`); **impacts queue** lists paid upcoming jobs | Low-risk jobs finish OR force-cancelled with 100% refund | Never auto-pay a banned fraudster |
| 30 | Account deletion with open balances / disputes | User | Block deletion if any active booking, `pending` payment, `held` payout, open dispute, or **non-zero ledger balance** (`!= 0`) | Preserves audit trail and recovery path | Guard in both client & vendor role |

---

## 8. Admin Responsibilities & Required Controls

1. **Exception Queues Only:** Overdue `awaiting_payment`, `duplicate_captured` / `captured_after_expiry`, `refund_failed`, `no_show`, `disputed`, and `held_compliance` queues.
2. **Payment Reconciliation Console:** Filter by all states; **Re-verify with SSLCommerz** button (`merchantTransIDvalidationAPI.php`); view raw `payment_events` timeline; inspect `amount` vs `store_amount` vs `gateway_fee`.
3. **Maker-Checker Refund & Payout Controls:** Support triages disputes only (403 on refunds/releases). Admin executes refunds/batches; actions exceeding `payout_approval_threshold` require a **second distinct `admin`** (`DomainGuard` enforced). Re-auth + confirmed 2FA required.
4. **Dispute Adjudication Split View:** Booking snapshot, Arrival OTP / fallback log, change orders, proof photos, chat transcript, full payment/refund/ledger history, internal notes.
5. **Audit & Retention:** Every privileged action writes an append-only `audit_logs` row. Financial tables use `restrictOnDelete` and 7+ year retention.

---

## 9. Database & API Planning Implications

Key additions (full columns in `.planning/DATA-MODEL.md`):
- **`bookings`**: add `awaiting_payment`, `cancelled_after_arrival`, `disputed` statuses; `payment_expires_at`; upgrade Arrival OTP to 6-digit (`arrival_otp_hash` + `arrival_otp_encrypted` so customer Booking Detail can re-display it during `[slot-2h, slot+4h]`, verified via `hash_equals()`), `arrival_method` (`otp` | `photo_fallback`), `arrival_attempts`, `arrival_locked_at`, `completion_submitted_at`, `completion_verified_at`, `completion_verification_method`, `completion_notes`.
- **`payments`**: add `idempotency_key`, `bank_tran_id`, `val_id`, `store_amount`, `gateway_fee`, `commission_rate_snapshot`, `refunded_amount_total`, `refund_status`, `refund_ref_id`, `payout_eligible_at`, plus `status` enum values `duplicate_captured`, `captured_after_expiry`, `chargeback_pending`, `charged_back`.
- **`payment_events`** (immutable webhook/API log, `UNIQUE event_key`).
- **`vendor_ledger_entries`** (NEW — immutable **signed** `bigInteger` poisha ledger, `UNIQUE idempotency_key`).
- **`booking_change_orders`** (on-site scope changes, max 1 `pending`, `expires_at`).
- **`credit_notes`** (NEW — immutable sequential PDF credit notes for confirmed refunds).
- **`vendor_payout_accounts`** (encrypted, OTP-verified, 48h `cooling_until`).
- **`vendor_payouts`**: add `awaiting_approval`, `held_compliance`, `cancelled` statuses; `payout_rail`, `carry_forward_deficit`, `requested_by`, `approved_by`.
- **Scheduled Jobs** (all `withoutOverlapping()` + `onOneServer()` + idempotent):
  - `sslcommerz:reconcile` (every 15 min)
  - `bookings:expire-unpaid` (every 15 min, **5-min grace buffer**)
  - `bookings:auto-verify-completion` (hourly)
  - `change-orders:expire` (hourly)
  - `refunds:poll-processing` (every 30 min)
  - `payouts:aggregate-weekly` (weekly, locks every candidate payment row!)

---

## 10. Implementation Sequence

1. **Phase 5 updates:** `awaiting_payment` / `cancelled_after_arrival` / `disputed` states, 6-digit Arrival OTP (+ `photo_fallback`), `completion_pending` + proof photos, per-session recurring billing rule.
2. **Phase 6 Plan 01:** `platform_settings` (incl. risk-tier holds & maker-checker thresholds), `payments`, `payment_events`, `vendor_ledger_entries`.
3. **Phase 6 Plan 02:** `SslCommerzSandboxDriver` (raw `verify_sign`, Order Validation API, `store_amount` / `gateway_fee`, Transaction Query API), fast async IPN, `duplicate_captured` / `captured_after_expiry` auto-refund paths, `sslcommerz:reconcile`, `bookings:expire-unpaid`.
4. **Phase 6 Plan 03:** Immutable `invoices` + `credit_notes` PDFs (`laravel-mpdf`, `useOTL => 0xFF`, private disk, queued `afterCommit()`).
5. **Phase 6 Plan 04:** Outbox async refunds (`refund_pending → refund_succeeded|refund_failed`), proportional commission reversal math, `booking_change_orders`, booking-aggregate refund/settlement service, maker-checker admin console.
6. **Phase 6 Plan 05:** `PayoutRailDriver` + `SimulatedLedgerPayoutDriver`, signed `vendor_ledger_entries` aggregation with negative carry-forward, risk-tiered hold windows (3/7/14d), `vendor_payout_accounts` (OTP + 48h cooling + old-contact alert), `held_compliance` fraud freeze.
7. **Phase 8 Plan 02:** Dispute split view with all evidence sources, late dispute grace during payout hold, chargeback clawback handling, `DomainGuard::assertStaffNotParty()`.
8. **v2 Live Launch Gate:** Live SSLCommerz KYB, legal/tax review (NBR VAT/TDS + Bangladesh Bank fund-holding/payout wording), bKash/Nagad B2C Disbursement + BEFTN/NPSB rails, load/concurrency testing on MySQL/MariaDB.
