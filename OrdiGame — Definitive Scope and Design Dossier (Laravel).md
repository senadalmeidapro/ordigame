# OrdiGame — Definitive Scope and Design Dossier (Laravel)

Version 1.0 · 25 November 2026 · Working name: OrdiGame

## 0. Purpose and status

This dossier fixes the definitive scope of the platform and completes every analysis deliverable that does not depend on behaviour or data diagrams. It replaces the NestJS/Next.js stack of the first draft with Laravel.

**Included:** scope, actors and roles, detailed functional specifications with acceptance criteria, business rules, non-functional requirements, detailed use cases, final class catalog, API architecture, technical architecture and project structure, delivery plan, risks and open decisions.

**Deliberately deferred:** sequence diagrams, state diagrams, MCD/MLD/MPD, test plan, UI mockups. This dossier only names them as dependencies where needed.

Status tags used throughout: **\[D\]** decided; **\[P\]** proposed default, to confirm or change before development starts.

## 1. Product definition and scope

### 1.1 Vision

OrdiGame is a web store selling downloadable digital files: games first, plus photos and videos. It has a customer storefront and an admin back-office. Customers can create an account, browse products, build a cart, maintain a wishlist and prepare checkout using their account and cart. Payment methods will be implemented behind a feature flag but remain disabled until a provider is selected and configured. Once activated, customers can pay, keep purchases in a personal library and download through short-lived authorised links. There is no online play.

### 1.2 Final decisions

| # | Decision | Choice | Status |
| --- | --- | --- | --- |
| 1 | Business model | Hybrid: OrdiGame's own products and third-party publishers' products, all entered and published by admins only | D |
| 2 | Product types | Games (core). Photos and videos as extra downloadable types through the same generic product model | D |
| 3 | Game platforms | Windows, Linux and Other; one minimum and one recommended requirements record per OS | D |
| 4 | Delivery | Browser download through a short-lived signed URL; no launcher, no DRM | P |
| 5 | Online play, matchmaking, streaming | Out of scope | D |
| 6 | Payments | Mobile Money and Visa/Mastercard are planned through one aggregator; no provider is selected. Payment methods are implemented behind a feature flag and remain disabled until provider selection, configuration and activation approval | P |
| 7 | Currency | XOF only; amounts stored as integers | P |
| 8 | Tax | Prices tax-inclusive; one configurable rate; no tax engine | P |
| 9 | Sign-in | Email + password, email verification, Google sign-in (Socialite); mandatory 2FA for every admin account | D |
| 10 | Refunds | Manual, admin-approved, full refunds only; window defined in §4 | P |
| 11 | Publishers | Reference records linked to products; no portal, no automated payouts in the MVP | D |
| 12 | Language | French UI first, translation-ready from day one | P |
| 13 | Stack | Laravel, Livewire storefront, Filament back-office, PostgreSQL, Redis, S3-compatible storage | D |

### 1.3 Scope by release

**MVP (release 1)**

The storefront, accounts, cart, wishlist and checkout preparation are usable in release 1. Customers can review their cart and account details and proceed through the checkout flow up to the payment step. Payment initiation and paid-order confirmation remain disabled until a provider is selected, configured and verified in its sandbox. The cart and account are resolved server-side; a cart ID supplied by the browser is only a reference and is never trusted as proof of ownership or price.

- Accounts: registration, email verification, login, Google sign-in, password reset, profile, session control, suspension, admin 2FA.
- Catalog: products (game, photo, video), categories, genres, platforms, system requirements, media, versions, files, prices, publishers.
- Storefront: browse, search, filters, sorting, product pages, cart, wishlist, ratings and threaded comments, promo codes, checkout preparation, order history, printable receipt for paid orders.
- Payments (implemented but disabled until activation): Mobile Money and card through a configurable aggregator, payment attempts, webhooks, server-side verification, reconciliation job and admin-managed full refunds. No payment provider is selected yet.
- Library and delivery: automatic grant after payment, library, signed time-limited downloads, download history, licence revocation.
- Promotions: promo codes (percentage or fixed amount) with validity window and usage limits.
- Finance: immutable ledger, revenue reports, CSV export, per-publisher sales report (read-only).
- Administration: roles and permissions, audit log, settings, legal pages, basic dashboard.
- Support: minimal ticket system tied to orders.
- Operations: transactional emails, backups, monitoring.

**Version 2**

- Publisher commissions and settlements, expenses, PDF reports.
- Product-level sale prices, category promotions, flash sales, seasonal campaigns.
- Update-notification emails.
- Partial refunds, several payment providers, multi-currency, tax engine.
- Account deletion/anonymisation tool, in-app notifications, advanced analytics.

**Out of scope**

- Multiplayer hosting, matchmaking, game servers, game streaming.
- Game development tooling, advanced social network, publisher self-service portal.
- Gifting and licence transfer, desktop launcher, DRM.

### 1.4 Open business questions

These do not block analysis but must be answered before specifications freeze.

1. Which payment aggregator will be selected, and does it support Mobile Money refunds by API or only manually? This is required before payment activation, not before the rest of the storefront is built.
2. Do receipts or invoices need tax details for the legal entity selling? Confirm with an accountant.
3. Who signs distribution agreements with third-party publishers, and what do they allow (price, territories, refunds)?
4. Is the refund window in §4 acceptable commercially?
5. Expected catalog size in GB and monthly download volume, which decide storage and bandwidth cost.
6. Confirm that no DRM and no per-device activation are wanted.

## 2. Actors and roles

### 2.1 Actors

| Actor | Type | Description |
| --- | --- | --- |
| Visitor | Human | Browses the catalog without an account |
| Customer | Human | Verified account; buys, downloads, requests support |
| Super admin | Human | Full access, including roles, settings and audit |
| Catalog manager | Human | Products, versions, files, taxonomies, publishers |
| Finance manager | Human | Payments, refunds, ledger, reports |
| Marketing manager | Human | Promo codes and promo reports |
| Support agent | Human | Tickets, order look-up, refund proposals |
| Payment provider | External system | Processes payments and sends webhooks |
| Email service | External system | Delivers transactional email |
| Object storage / CDN | External system | Holds files and serves signed downloads |

Publishers are not actors in the MVP: they exist only as data.

### 2.2 Role and permission matrix

R = read, W = read and write, — = no access. Permissions use the pattern `module.action` (for example `catalog.manage`, `orders.view`, `refunds.approve`, `promotions.manage`, `finance.view`, `users.manage`, `settings.manage`, `audit.view`, `tickets.handle`).

| Role | Catalog | Orders and payments | Refunds | Promotions | Finance reports | Users and roles | Settings and audit | Support |
| --- | --- | --- | --- | --- | --- | --- | --- | --- |
| Super admin | W | W | W | W | W | W | W | W |
| Catalog manager | W | — | — | — | — | — | — | — |
| Finance manager | R | R | W (approve) | R | W (export) | — | — | R |
| Marketing manager | R | R (aggregates) | — | W | R (promo only) | — | — | — |
| Support agent | R | R | Propose only | — | — | R (customers) | — | W |

Rules: roles are data, not code; every admin action goes through a Laravel policy; the last super admin cannot be removed or demoted.

## 3. Detailed functional specifications

Each requirement has an ID, a priority (MVP or V2) and acceptance criteria that testers can later turn into cases.

### 3.1 AUTH — Accounts and authentication

| ID | Requirement | Pri | Acceptance criteria |
| --- | --- | --- | --- |
| AUTH-01 | Register with email and password | MVP | Password of at least 10 characters, stored hashed; duplicate email gives a generic message; account starts unverified |
| AUTH-02 | Verify email address | MVP | Signed link valid 60 minutes; unverified users can browse but cannot check out |
| AUTH-03 | Login and logout | MVP | Rate limited (5 attempts per minute per email and IP); session regenerated on login; logout invalidates the session |
| AUTH-04 | Google sign-in (Socialite) | MVP | Links to an existing account only when the email is verified; otherwise creates a new account |
| AUTH-05 | Password reset | MVP | Single-use token, 60-minute expiry; other sessions revoked after reset |
| AUTH-06 | Edit profile | MVP | Email change requires re-verification; password change requires the current password |
| AUTH-07 | Session management | MVP | Customer can log out other devices |
| AUTH-08 | Suspend and reactivate account | MVP | Suspended user cannot log in or download; purchases are kept; action is audited |
| AUTH-09 | Admin two-factor authentication | MVP | Back-office is unreachable without a TOTP code; recovery codes issued once |
| AUTH-10 | Account deletion and anonymisation | V2 | Personal data erased; ledger and order totals preserved |

### 3.2 CAT — Catalog management (admin)

| ID | Requirement | Pri | Acceptance criteria |
| --- | --- | --- | --- |
| CAT-01 | Create a product (game, photo, video) | MVP | Starts as draft; required fields: type, title, slug, description, price |
| CAT-02 | Edit a product | MVP | Every change is audited with before and after values |
| CAT-03 | Public product page | MVP | Visible only when published; archived products return 404 to visitors but stay in owners' libraries |
| CAT-04 | Publish | MVP | Blocked unless the product has a price, a cover image and at least one distributable version (games) or file (photos, videos) |
| CAT-05 | Unpublish | MVP | Disappears from the store at once; existing owners keep access |
| CAT-06 | Archive or delete | MVP | Hard delete allowed only if the product was never ordered; otherwise archive |
| CAT-07 | Categories and genres | MVP | CRUD with many-to-many assignment; deletion blocked while in use |
| CAT-08 | Product media | MVP | A product can have a cover, multiple screenshots and multiple video media items through Spatie Media Library; distributable files remain private |
| CAT-09 | System requirements | MVP | One minimum and one recommended record per game and OS (Windows, Linux or Other) |
| CAT-10 | Compatible platforms | MVP | Each game version targets at least one of Windows, Linux or Other |
| CAT-11 | Versions and files | MVP | Version number unique per product; each file stored privately with size and SHA-256 checksum |
| CAT-12 | Large-file upload | MVP | Chunked, resumable upload straight to object storage; admin only |
| CAT-13 | Price management | MVP | A new price affects future orders only; price history kept |
| CAT-14 | Publisher link | MVP | A product has zero or one publisher |
| CAT-15 | Publisher records | MVP | CRUD with name, contact, contract status and an uploaded contract file |
| CAT-16 | Release notes and latest-version flag | MVP | Exactly one version per product and platform is marked latest |
| CAT-17 | Preview derivatives for photos and videos | MVP | Public previews are low-resolution or watermarked; originals are never public |

### 3.3 SHOP — Storefront, cart and orders

| ID | Requirement | Pri | Acceptance criteria |
| --- | --- | --- | --- |
| SHOP-01 | Browse and search | MVP | Full-text search on title and description; 24 results per page |
| SHOP-02 | Filters | MVP | By category, genre, platform, price range, publisher, product type |
| SHOP-03 | Sorting | MVP | Newest, price ascending and descending, best-selling |
| SHOP-04 | Cart | MVP | Guest cart kept in session and merged on login; authenticated cart is associated with the customer; quantity is always 1; already-owned products cannot be added; the server resolves and validates the cart rather than trusting a browser-supplied cart ID |
| SHOP-05 | Apply a promo code | MVP | Discount shown before payment; clear error for expired, exhausted or inapplicable codes |
| SHOP-06 | Price calculation | MVP | Subtotal, discount, tax included and total computed server-side; displayed amount equals charged amount |
| SHOP-07 | Create order | MVP | Pending order with unique reference and a price snapshot on every line |
| SHOP-08 | Order history and detail | MVP | A customer sees only their own orders |
| SHOP-09 | Receipt | MVP | Printable receipt page per paid order; PDF invoice in V2 |
| SHOP-10 | Pending order expiry | MVP | Scheduled job cancels unpaid orders after 60 minutes |
| SHOP-11 | Wishlist | MVP | Customer can add and remove products and view a persistent wishlist; guest wishlist can be merged after sign-in |
| SHOP-12 | Checkout preparation | MVP | Verified customer reviews cart items, account/contact details and server-calculated totals before payment; while payments are disabled, the customer can review checkout but cannot initiate payment or create a paid order |
| SHOP-13 | Ratings and threaded comments | MVP | An authenticated customer can leave one 1–5 rating and review per product, comment on a review and reply to comments; comments are scoped to that review and can be moderated |

### 3.4 PAY — Payments and refunds

| ID | Requirement | Pri | Acceptance criteria |
| --- | --- | --- | --- |
| PAY-01 | Mobile Money payment | MVP (implemented, disabled) | Payment initiation is unavailable until a provider is selected, configured and activated; after activation, final status comes only from verified server-side confirmation |
| PAY-02 | Card payment | MVP (implemented, disabled) | Payment initiation is unavailable until activation; after activation, use aggregator-hosted checkout so no card data reaches OrdiGame servers |
| PAY-03 | Webhook endpoint | MVP (implemented, disabled) | Payment processing is off until activation; when enabled, signatures are verified, raw payloads stored and events processed idempotently by provider transaction id |
| PAY-04 | Server-side verification | MVP (implemented, disabled) | Once activated, OrdiGame calls the configured provider status API before marking a payment successful |
| PAY-05 | Failures and timeouts | MVP (implemented, disabled) | Once activated, failed or expired payment attempts leave the order unpaid; customer can retry with a new attempt |
| PAY-06 | Reconciliation | MVP (implemented, disabled) | Once activated, scheduled job re-checks pending payments older than 15 minutes; report lists mismatches |
| PAY-07 | Payment history | MVP | Admin sees all attempts per order; customer sees their own; no attempts can be created while payment initiation is disabled |
| PAY-08 | Record a full refund | MVP (implemented, disabled with payments) | Requires `refunds.approve`; once activated, licences are revoked and provider refund is triggered by API if supported, otherwise flagged "manual payout pending" until confirmed |
| PAY-09 | Partial refunds | V2 | — |
| PAY-10 | Several payment providers | V2 | — |

### 3.5 LIB — Library, licences and downloads

| ID | Requirement | Pri | Acceptance criteria |
| --- | --- | --- | --- |
| LIB-01 | Grant after confirmed payment | MVP | Library items and licences created in the same transaction that marks the order paid; replaying the webhook creates nothing new |
| LIB-02 | Library view | MVP | Lists owned products with versions and platform filter |
| LIB-03 | Download authorisation | MVP | Server checks an active licence, then issues a signed URL valid at most 15 minutes |
| LIB-04 | Resumable download | MVP | Storage serves HTTP range requests; checksum displayed for verification |
| LIB-05 | Download history | MVP | Each authorisation is logged with user, version, IP and time |
| LIB-06 | Abuse limit | MVP | At most 20 authorisations per licence per day (configurable) |
| LIB-07 | Access to all versions | MVP | Owners can download every version of an owned product, including later updates |
| LIB-08 | Licence revocation | MVP | Admin action with reason; effective immediately for new downloads |
| LIB-09 | Update notification emails | V2 | — |

### 3.6 PRM — Promotions

| ID | Requirement | Pri | Acceptance criteria |
| --- | --- | --- | --- |
| PRM-01 | Create promo codes | MVP | Percentage or fixed amount; start and end dates; global maximum uses; per-customer maximum (default 1) |
| PRM-02 | Validation messages | MVP | Distinct messages for not started, expired, exhausted, already used |
| PRM-03 | Usage tracking | MVP | A use is recorded when the order is paid, not when the code is applied |
| PRM-04 | Promo performance report | MVP | Uses, total discount given, revenue of orders using the code |
| PRM-05 | Product sale prices, category promotions, flash sales, campaigns | V2 | — |

### 3.7 FIN — Finance

| ID | Requirement | Pri | Acceptance criteria |
| --- | --- | --- | --- |
| FIN-01 | Immutable ledger | MVP | Every payment and refund creates ledger entries; entries are never edited; corrections are reversing entries |
| FIN-02 | Revenue reports | MVP | By period and by product: gross, discounts, refunds, net |
| FIN-03 | CSV export | MVP | Any report exportable; export action is audited |
| FIN-04 | Publisher sales report | MVP | Net sales per publisher and period; read-only, no payouts |
| FIN-05 | Commissions and settlements | V2 | — |
| FIN-06 | Expenses and PDF reports | V2 | — |

### 3.8 RBAC, STAT, SUP, NOT, SYS

| ID | Requirement | Pri | Acceptance criteria |
| --- | --- | --- | --- |
| RBAC-01 | Manage roles and permissions | MVP | Super admin creates roles and assigns permissions |
| RBAC-02 | Enforce permissions | MVP | Policies on every admin action; denied attempts logged |
| RBAC-03 | Admin account management | MVP | Invite, assign roles, deactivate admins |
| RBAC-04 | Super admin protection | MVP | Last super admin cannot be removed or demoted |
| STAT-01 | Dashboard KPIs | MVP | Customers, active customers (activity in the last 90 days), published products, orders, revenue, average basket, payment success rate, refund rate, downloads |
| STAT-02 | Top sellers and period filter | MVP | Top 10 products over a selectable period |
| STAT-03 | Cached daily aggregates | MVP | Dashboard reads rollup tables, not live scans of orders |
| STAT-04 | Cohorts and funnels | V2 | — |
| SUP-01 | Support request tied to an order | MVP | Logged-in customer opens a ticket; support receives an email |
| SUP-02 | Ticket handling | MVP | Statuses open, pending, resolved; replies by email and in the back-office |
| SUP-03 | Refund request | MVP | From the order page; creates a ticket flagged "refund" |
| NOT-01 | Transactional emails | MVP | Verification, reset, order confirmation, refund; queued and retried |
| NOT-02 | Email log | MVP | Delivery status stored per message |
| SYS-01 | Audit log | MVP | Who, what, when, IP, and before/after values for sensitive entities |
| SYS-02 | Settings | MVP | Store name, tax rate, currency, download-link lifetime, refund window, abuse limit |
| SYS-03 | Legal pages | MVP | Terms, privacy policy and refund policy editable by admins |
| SYS-04 | Backups | MVP | Daily database and file-metadata backup, tested restore |
| SYS-05 | Health monitoring | MVP | Error tracking and uptime check on storefront, webhook endpoint and queue |
| SYS-06 | Payment activation control | MVP | Payment initiation is disabled by default and can only be enabled after provider configuration and sandbox verification; the activation change is restricted to super admins and audited |

## 4. Business rules (consolidated)

Rules apply regardless of technology. They fix, extend or replace the first draft's RG-01 to RG-15.

### 4.1 Accounts and catalog

| ID | Rule |
| --- | --- |
| RG-01 | A verified account is required to check out. |
| RG-02 | A suspended account cannot log in, buy or download; its data is retained. |
| RG-03 | Only published products appear in the store. |
| RG-04 | A product can be published only with a price, a cover image and at least one distributable version or file. |
| RG-05 | An unpublished or archived product cannot be bought, but existing licences stay valid. |
| RG-06 | A product that has been sold is never hard-deleted. |
| RG-07 | A version becomes distributable only after its files are stored and their checksums verified. |

### 4.2 Orders and pricing

| ID | Rule |
| --- | --- |
| RG-08 | An order may contain several products, each at most once; a customer cannot buy a product they already own with an active licence. |
| RG-09 | Every order has a unique, non-guessable reference. |
| RG-10 | Unit price, discount, tax and total are copied into the order lines at creation; later price changes never alter them. |
| RG-11 | Totals are computed only on the server. |
| RG-12 | A pending order expires after 60 minutes without confirmed payment; an expired order cannot be paid and a new one must be created. |

### 4.3 Payments

| ID | Rule |
| --- | --- |
| RG-13 | An order is paid only after server-side verification with the provider; a browser redirect proves nothing. |
| RG-14 | Webhooks are authenticated and idempotent: one provider transaction id is processed once. |
| RG-15 | Amount and currency reported by the provider must equal the order total; on mismatch the payment is flagged and nothing is granted. |
| RG-16 | Marking an order paid, creating licences and writing ledger entries happen in one database transaction. |
| RG-17 | A transaction is counted in the ledger exactly once. |
| RG-18 | A confirmation arriving after an order expired is flagged for an admin to refund or reinstate. |

### 4.4 Library, licences and downloads

| ID | Rule |
| --- | --- |
| RG-19 | A customer can access only products for which they hold an active licence. |
| RG-20 | A licence is a revocable right to download, not ownership of a file. |
| RG-21 | Every download needs a fresh signed URL (lifetime 15 minutes at most) issued after a licence check; there is no permanent public file URL. |
| RG-22 | New versions of an owned product are free for its owners. |
| RG-23 | At most 20 download authorisations per licence per day, adjustable in settings. |

### 4.5 Promotions

| ID | Rule |
| --- | --- |
| RG-24 | A code is valid only between its start and end dates. |
| RG-25 | A code has an optional global usage cap and a per-customer cap (default 1). |
| RG-26 | A use is counted when the order is paid; expired or cancelled orders do not consume a use. |
| RG-27 | One code per order; the discount never exceeds the subtotal and the total is never negative. |

### 4.6 Refunds, finance and security

| ID | Rule |
| --- | --- |
| RG-28 | **\[P\]** A full refund is granted on request within 7 days of payment if no file from the order was downloaded; after any download, only at the finance manager's discretion (duplicate payment, wrong file, defect, fraud). |
| RG-29 | Only holders of `refunds.approve` approve refunds; support agents can only propose them. |
| RG-30 | A refund revokes the licences of the refunded lines and writes reversing ledger entries. The refunded amount is what the customer actually paid. |
| RG-31 | Ledger entries are immutable; corrections are new reversing entries. |
| RG-32 | Every financial operation is traceable to a user, an order and a provider reference. |
| RG-33 | Reports are computed from the ledger, never by recomputing current orders or prices. |
| RG-34 | An admin can perform only the actions their permissions allow; denied attempts are logged. |
| RG-35 | Publishing, price changes, refunds, role changes, suspensions and licence revocations are always audited. |
| RG-36 | Two-factor authentication is mandatory for every admin account. |
| RG-37 | Publisher revenue is reported only in the MVP; settlements require contract and commission data and arrive in V2. |
| RG-38 | Payment methods and payment initiation are disabled by default. They can be enabled only after a provider is selected, credentials and callbacks are configured, sandbox flows are verified, and an administrator explicitly activates the feature. |

## 5. Non-functional requirements

The first draft left these without numbers. The targets below are **\[P\]** proposals sized for a first release; adjust after answering the open questions in §1.4.

| Domain | Requirement | Target |
| --- | --- | --- |
| Performance | Storefront page server time | p95 under 800 ms at 50 concurrent users |
| Performance | Search and checkout | Search under 500 ms; order creation under 1.5 s |
| Performance | Dashboard | Under 2 s, read from daily rollups |
| Weight on slow networks | First page load | Under 1.5 MB transferred, lazy-loaded images, usable on mobile data |
| Availability | Monthly uptime | 99.5% (about 3.6 hours of downtime per month) |
| Recovery | Data loss and restore time | RPO 1 hour (database WAL archiving), RTO 4 hours |
| Scalability | Design size | 10,000 customers, 500 products, 2 TB of files; revisit once real volumes are known |
| Security | Reference standard | OWASP ASVS level 2 as checklist |
| Security | Credentials | Passwords hashed (bcrypt or argon2id); admin 2FA; rate limiting on login, reset and promo endpoints |
| Security | Transport and headers | HTTPS everywhere, HSTS, CSRF protection, strict security headers |
| Security | Files | Private bucket only; signed, short-lived URLs; no listing; checksums verified |
| Security | Payments | No card data stored or processed; webhook signatures verified; secrets only in environment or a secret store |
| Privacy | Personal data | Collect only what is needed; retention period for logs (12 months) and sessions defined; confirm applicable data-protection law with a legal adviser |
| Auditability | Sensitive actions | Audit log retained at least 5 years for financial events |
| Reliability | Financial consistency | Database transactions, idempotent jobs and webhooks, unique constraints on provider transaction ids |
| Maintainability | Code structure | Modular monolith with one module per domain; static analysis and automated style checks in CI |
| Maintainability | Automated checks | CI runs style, static analysis and the test suite on every pull request (test content comes later) |
| Usability | Language and layout | French first, translation-ready; responsive, mobile-first |
| Accessibility | Web standard | WCAG 2.1 AA for storefront; best effort in back-office |
| Compatibility | Browsers | Current and previous major version of Chrome, Edge, Firefox, Safari |
| Observability | Operations | Structured logs, error tracking, queue dashboard, alerts on failed jobs and webhook errors |
| Backups | Data | Daily full database backup plus WAL; weekly restore drill; object storage versioning on |

## 6. Detailed use cases

### 6.1 Use-case catalog by subsystem

| Subsystem | Use cases |
| --- | --- |
| Accounts | UC-01 Register and verify; UC-02 Sign in |
| Storefront | UC-03 Browse and search; UC-04 Manage cart and apply a promo code; UC-05 Place an order and pay |
| Library | UC-06 View library and download |
| Support | UC-07 Request support or refund; UC-16 Handle a ticket |
| Catalog admin | UC-08 Create and publish a product; UC-09 Release a new version |
| Marketing | UC-10 Manage promo codes |
| Finance | UC-11 Review payments and reconcile; UC-12 Approve a refund; UC-15 View dashboard and export reports |
| Administration | UC-13 Revoke a licence or suspend a customer; UC-14 Manage roles and admins |
| System | UC-17 Process a payment webhook; UC-18 Run scheduled maintenance |

### 6.2 Customer-side use cases

| ID | Use case and actor | Preconditions | Main scenario | Alternatives and exceptions | Postconditions |
| --- | --- | --- | --- | --- | --- |
| UC-01 | Register and verify — Visitor | No account for this email | 1. Visitor submits name, email, password. 2. System creates an unverified account and sends a verification email. 3. Visitor opens the link. 4. System marks the email verified | Email already used: generic message, no disclosure. Link expired: visitor requests a new one. Weak password: rejected with guidance | Verified customer account exists |
| UC-02 | Sign in — Visitor or Customer | Account exists and is not suspended | 1. User submits email and password, or chooses Google. 2. System authenticates, regenerates the session. 3. User lands on the previous page | Wrong credentials: generic error, attempt counted. Rate limit hit: temporary lock. Suspended: refused with support contact. Google email not verified: refused | Active session |
| UC-03 | Browse and search — Visitor or Customer | None | 1. User opens the catalog. 2. Applies search, filters and sorting. 3. Opens a product page | No result: suggestions shown. Unpublished or archived product: 404 | None |
| UC-04 | Manage cart, wishlist and promo code — Visitor or Customer | Product published | 1. User adds or removes products in the cart and wishlist. 2. Signs in or registers; guest cart and wishlist are merged into the account. 3. Reviews the cart. 4. Enters a promo code. 5. System recomputes totals | Product already owned: add refused. Product unpublished meanwhile: line removed with notice. Invalid code: specific message. Cart reference does not match the signed-in user: access refused | Cart and wishlist are associated with the customer and reflect current catalog data |
| UC-05 | Prepare checkout and pay — Customer | Verified account; non-empty cart | 1. Customer proceeds from the cart to checkout. 2. System resolves the cart for the signed-in customer and loads account/contact details. 3. Customer reviews products and server-calculated totals. 4. If payments are enabled, customer chooses a method, starts payment and receives provider instructions. 5. Provider confirms payment (UC-17), then the system shows confirmation | While payment is disabled, customer can review checkout but cannot create a paid order or payment attempt; a clear notice is shown. Cart ID or account details supplied by the browser are validated against the authenticated customer. Once enabled: failed or expired payment can be retried; browser closure does not prevent webhook confirmation; expired order requires a new order | Before payment activation, cart and checkout preparation are saved without granting products. Once enabled and paid, licences and library items are created and confirmation email is sent |
| UC-06 | View library and download — Customer | Active licence | 1. Customer opens the library. 2. Selects a product, version and platform. 3. System checks the licence and daily limit. 4. System issues a signed URL. 5. Browser downloads the file | Licence revoked or suspended account: refused. Daily limit reached: message with retry time. Link expired: request a new one | Download event logged |
| UC-07 | Request support or refund — Customer | Logged in; order exists for refund | 1. Customer opens an order and chooses "Get help" or "Request refund". 2. Fills the message. 3. System creates a ticket and emails support | Refund outside the window: ticket still created, flagged as discretionary | Open ticket linked to the order |

### 6.3 Admin-side use cases

| ID | Use case and actor | Preconditions | Main scenario | Alternatives and exceptions | Postconditions |
| --- | --- | --- | --- | --- | --- |
| UC-08 | Create and publish a product — Catalog manager | `catalog.manage`; 2FA passed | 1. Manager creates a draft with type, texts, taxonomy, publisher, price. 2. Uploads cover and screenshots. 3. For a game: adds a version with platform builds and requirements. 4. Uploads files; system stores them privately and computes checksums. 5. Manager publishes | Upload interrupted: resume from the last chunk. Checksum fails: version stays non-distributable. Missing price, cover or distributable version: publish blocked with the reasons | Product visible in the store; audit entry written |
| UC-09 | Release a new version — Catalog manager | Product exists | 1. Manager adds a version with release notes. 2. Uploads files. 3. Marks it latest | Wrong build: manager unpublishes the version; older versions stay available | Owners can download the new version |
| UC-10 | Manage promo codes — Marketing manager | `promotions.manage` | 1. Creates a code with type, value, dates and caps. 2. Activates it. 3. Reads usage report later | Duplicate code: refused. End date before start: refused. Deactivation mid-campaign: unused orders lose the discount at next recompute | Code usable within its rules |
| UC-11 | Review payments and reconcile — Finance manager | `orders.view` | 1. Opens the payment list. 2. Filters pending or mismatched payments. 3. Triggers a provider status check. 4. Resolves each case | Late confirmation on expired order: reinstate or refund. Amount mismatch: flagged, order not granted | Each payment has a final, explained status |
| UC-12 | Approve a refund — Finance manager | `refunds.approve`; paid order | 1. Opens a refund proposal or request. 2. Checks the policy (RG-28). 3. Approves and enters a reason. 4. System revokes licences, writes reversing ledger entries, calls the provider refund API if available | Provider has no refund API: status "manual payout pending" until the manager confirms the payout. Order already refunded: refused | Refund recorded; customer emailed |
| UC-13 | Revoke a licence or suspend a customer — Super admin or Support (with permission) | `users.manage` or `licenses.revoke` | 1. Opens the customer or licence. 2. Chooses the action and a reason. 3. System applies it at once | Customer has active downloads: running transfers may finish, new authorisations are refused | Audited change; customer informed by email |
| UC-14 | Manage roles and admins — Super admin | Super admin with 2FA | 1. Invites an admin. 2. Assigns roles. 3. Edits role permissions | Removing the last super admin: refused | Permissions effective on next request |
| UC-15 | View dashboard and export reports — Finance or Super admin | `finance.view` | 1. Opens the dashboard. 2. Selects a period. 3. Exports CSV | Large export: generated in a background job and emailed or downloadable later | Export logged in the audit trail |
| UC-16 | Handle a ticket — Support agent | `tickets.handle` | 1. Opens a ticket. 2. Reads linked order. 3. Replies or proposes a refund. 4. Sets status | Needs finance: assigns to a finance manager | Ticket resolved or escalated |

### 6.4 System use cases

| ID | Use case and actor | Preconditions | Main scenario | Alternatives and exceptions | Postconditions |
| --- | --- | --- | --- | --- | --- |
| UC-17 | Process a payment webhook — Payment provider | Payment attempt exists | 1. Provider calls the webhook. 2. System verifies the signature and stores the raw event. 3. System calls the provider status API. 4. If successful and amount matches, it marks the payment and order paid, creates licences, library items and ledger entries in one transaction. 5. Queues the confirmation email | Duplicate event: acknowledged, nothing repeated. Invalid signature: rejected and logged. Amount mismatch: flagged. Unknown reference: stored and flagged. Provider status says failed: payment marked failed | Consistent paid or failed state |
| UC-18 | Run scheduled maintenance — Scheduler | None | 1. Expire pending orders older than 60 minutes. 2. Re-check pending payments older than 15 minutes. 3. Build daily statistics rollups. 4. Prune expired sessions and tokens | A job fails: retried with back-off; persistent failure raises an alert | Data fresh and clean |

## 7. Final class catalog

This is the final domain model in textual form: every class, its main attributes, its behaviour and its relations. Each class maps to an Eloquent model. Column types, constraints and indexes belong to the deferred data-model deliverable, so attributes are listed without types. Money is an integer in XOF.

Changes from the first draft: `LibraryItem` is removed (the library is the set of a customer's active licences); `GameFile`, `GameVersion` and `Game` become `ProductFile`, `ProductVersion` and `Product` so photos and videos fit the same model; `LedgerEntry`, `PaymentEvent`, `ProductPriceHistory` and `SupportTicket` are added.

### 7.1 Identity and access

| Class | Key attributes | Behaviour | Notes |
| --- | --- | --- | --- |
| User | name, email, email\_verified\_at, password, status, last\_login\_at, two-factor fields | suspend(), reactivate(), isStaff(), ownsProduct(product) | One model for customers and staff; staff are users holding at least one role |
| SocialAccount | user, provider, provider\_user\_id | link(), unlink() | Created by Google sign-in |
| Role | name, description | givePermission(), revokePermission() | Provided by Spatie permission |
| Permission | name (`module.action`) | — | Provided by Spatie permission |
| AuditLog | actor, action, subject\_type, subject\_id, old\_values, new\_values, ip, created\_at | record() | Append-only |

### 7.2 Catalog

| Class | Key attributes | Behaviour | Notes |
| --- | --- | --- | --- |
| Product | type, title, slug, summary, description, price, status, published\_at, publisher | canBePublished(), publish(), unpublish(), archive(), changePrice(amount) | Cover, screenshots and video media use Spatie collections; large distributable files stay private |
| ProductPriceHistory | product, old\_price, new\_price, changed\_by, changed\_at | — | Written by changePrice() |
| Category | name, slug, parent (optional) | — | Many-to-many with Product |
| Genre | name, slug | — | Many-to-many with Product; used for games |
| Publisher | name, contact\_email, country, contract\_status, contract\_file | — | Reference data only in the MVP |
| Platform | code, name | — | Windows, Linux, Other |
| ProductVersion | product, version\_number, release\_notes, released\_at, status, is\_latest | markDistributable(), withdraw(), markLatest() | Photos and videos use one implicit version |
| ProductFile | version, platform (optional), kind, filename, storage\_key, size\_bytes, sha256, status | verifyChecksum(), signedUrl(user) | kind is build, original or preview; originals and builds are never public |
| SystemRequirement | product, platform (OS), tier, os\_version, cpu, ram, gpu, storage | — | Unique product + OS + tier |
| ProductReview | product, user, rating, body, status, published\_at | — | One rating from 1 to 5 per customer and product |
| ProductReviewComment | review, user, parent\_comment, body, status | — | Replies are nested under comments from the same review |

### 7.3 Commerce and promotions

| Class | Key attributes | Behaviour | Notes |
| --- | --- | --- | --- |
| Cart | user or session id | add(product), remove(product), merge(cart), totals() | Totals always recomputed server-side |
| CartItem | cart, product | — | Quantity is implicit and equals 1 |
| Order | reference, user, status, subtotal, discount\_total, tax\_total, total, currency, promotion, expires\_at, paid\_at | markPaid(), expire(), cancel(), markRefunded() | Created from a cart with price snapshots |
| OrderItem | order, product, title\_snapshot, unit\_price, discount, tax, total | — | Immutable after creation |
| Promotion | code, type, value, starts\_at, ends\_at, max\_uses, max\_uses\_per\_user, is\_active | isApplicableTo(order, user), discountFor(order) | Uses counted only when an order is paid |
| PromotionUsage | promotion, order, user, discount\_amount | — | Written when the order becomes paid |

### 7.4 Payments and finance

| Class | Key attributes | Behaviour | Notes |
| --- | --- | --- | --- |
| Payment | order, provider, method, provider\_reference, amount, currency, status, paid\_at, failure\_reason | initiate(), markSucceeded(), markFailed(), flag() | Several attempts per order allowed; unique provider reference |
| PaymentEvent | payment (optional), provider\_event\_id, payload, signature\_valid, outcome, processed\_at | process() | Raw webhook store; unique on provider event id; basis of idempotency |
| Refund | order, payment, amount, reason, status, requested\_by, approved\_by, provider\_refund\_reference, completed\_at | approve(), reject(), confirmManualPayout() | Full refunds only in the MVP |
| LedgerEntry | type, order, payment, refund, amount (signed), currency, occurred\_at, description, reverses | reverse() | Append-only; never updated or deleted |
| DailyStat | date, orders, revenue, discounts, refunds, new\_customers, downloads | rebuild(date) | Rollup feeding the dashboard |

### 7.5 Library and delivery

| Class | Key attributes | Behaviour | Notes |
| --- | --- | --- | --- |
| Licence | user, product, order\_item, status, issued\_at, revoked\_at, revoked\_reason | isActive(), revoke(reason), authoriseDownload(file) | The library is the set of a user's active licences |
| DownloadGrant | licence, product\_file, user, ip, user\_agent, issued\_at, expires\_at | — | Logs each authorisation; completion is not tracked in the MVP |

### 7.6 Support and system

| Class | Key attributes | Behaviour | Notes |
| --- | --- | --- | --- |
| SupportTicket | user, order (optional), subject, category, status, assigned\_to | assign(), resolve(), escalate() | Category general, technical or refund |
| SupportMessage | ticket, author, body, is\_internal | — | Internal notes hidden from customers |
| Setting | key, value | get(), set() | Cached |
| LegalPage | slug, title, body, locale | — | Terms, privacy, refunds |
| MailLog | recipient, template, status, provider\_message\_id, sent\_at | — | Delivery tracking |

### 7.7 Relations and cardinalities

| From | To | Cardinality | Meaning |
| --- | --- | --- | --- |
| User | Order | 1 to 0..\* | A customer places orders |
| User | Licence | 1 to 0..\* | A customer holds licences |
| User | Role | 0..\* to 0..\* | Staff roles |
| Role | Permission | 0..\* to 0..\* | Role permissions |
| User | SupportTicket | 1 to 0..\* | Tickets opened |
| Publisher | Product | 0..1 to 0..\* | Optional publisher of a product |
| Product | Category, Genre | 0..\* to 0..\* | Classification |
| Product | ProductVersion | 1 to 0..\* | Versions of a product |
| ProductVersion | ProductFile | 1 to 1..\* | Files of a version |
| ProductFile | Platform | 0..\* to 0..1 | Platform of a build file |
| Product | SystemRequirement | 1 to 0..\* | Requirements per OS and tier; at most one minimum and one recommended record per OS |
| Product | ProductReview | 1 to 0..\* | One review per customer and product |
| ProductReview | ProductReviewComment | 1 to 0..\* | Comments and nested replies attached to that review |
| Product | ProductPriceHistory | 1 to 0..\* | Price changes |
| Order | OrderItem | 1 to 1..\* | Lines of an order |
| OrderItem | Product | 0..\* to 1 | Product bought |
| Order | Payment | 1 to 0..\* | Payment attempts |
| Payment | PaymentEvent | 1 to 0..\* | Webhook events |
| Payment | Refund | 1 to 0..1 | Full refund in the MVP |
| Order | Promotion | 0..\* to 0..1 | Code applied |
| Promotion | PromotionUsage | 1 to 0..\* | Recorded uses |
| OrderItem | Licence | 1 to 0..1 | Licence created for a paid line |
| Licence | DownloadGrant | 1 to 0..\* | Download authorisations |
| DownloadGrant | ProductFile | 0..\* to 1 | File authorised |
| Order | LedgerEntry | 1 to 0..\* | Financial entries |
| SupportTicket | SupportMessage | 1 to 1..\* | Conversation |

### 7.8 Enumerations

| Enumeration | Values |
| --- | --- |
| ProductType | game, photo, video |
| ProductStatus | draft, published, unpublished, archived |
| VersionStatus | draft, processing, distributable, withdrawn |
| FileStatus | uploading, uploaded, verified, failed |
| FileKind | build, original, preview |
| PlatformCode | windows, linux, other |
| RequirementTier | minimum, recommended |
| OrderStatus | pending, paid, expired, cancelled, refunded |
| PaymentMethod | mobile\_money, card |
| PaymentStatus | initiated, pending, succeeded, failed, expired, flagged |
| RefundStatus | requested, approved, manual\_payout\_pending, completed, rejected |
| LicenceStatus | active, revoked |
| PromotionType | percentage, fixed\_amount |
| LedgerEntryType | sale, refund, adjustment |
| UserStatus | active, suspended |
| TicketCategory | general, technical, refund |
| TicketStatus | open, pending, resolved |
| ReviewStatus | pending, published, hidden |
| ReviewCommentStatus | pending, published, hidden |

The allowed transitions between these statuses are the subject of the deferred state diagrams. Until then, rules RG-12, RG-13, RG-16 and RG-30 are the binding constraints.

## 8. API architecture

### 8.1 Where an API is actually needed

With Livewire for the storefront and Filament for the back-office, most screens call PHP code directly and need no REST API. A public contract is still required for three things: payment webhooks, download authorisation, and any future non-web client (mobile app, desktop launcher).

Decision **\[P\]**: all business logic lives in single-purpose Action classes (see §9.4). Livewire components and API controllers are thin callers of the same Actions. The REST contract below is complete, but implementation order is: webhook and download endpoints first, the rest when a second client appears. There is no admin REST API in the MVP; Filament resources and Actions serve the back-office.

### 8.2 Conventions

| Topic | Convention |
| --- | --- |
| Base path and format | `/api/v1`, JSON only, UTF-8 |
| Authentication | Laravel Sanctum: session cookie for the first-party web app, personal tokens for other clients |
| Authorisation | Laravel policies; queries always scoped to the current user (no access to other customers' orders or licences) |
| Money | Integer XOF; field names end in `_amount` or are named `total`; currency code always present |
| Dates | ISO 8601 in UTC |
| Pagination | `page` and `per_page` (maximum 50); response carries `data`, `links`, `meta` |
| Errors | RFC 9457 problem details: `type`, `title`, `status`, `detail`, plus `errors` for validation |
| Idempotency | `Idempotency-Key` header required on order and payment creation; the same key returns the original result |
| Rate limits | Auth endpoints 5/min; promo and download-grant endpoints 10/min per user; public catalog 120/min per IP |
| Documentation | OpenAPI generated from code (Scramble or Scribe) and published for developers |
| Versioning | Breaking changes only in a new `/v2`; additive changes allowed in `/v1` |

### 8.3 Status codes used

| Code | Use |
| --- | --- |
| 200, 201, 204 | Success, creation, success without body |
| 401 | Not authenticated |
| 403 | Authenticated but not allowed (policy, suspended account, revoked licence, unverified email at checkout) |
| 404 | Unknown or not visible resource |
| 409 | State conflict: product already owned, order expired, order already paid |
| 422 | Validation failed |
| 429 | Rate limit or daily download limit reached; `Retry-After` header set |
| 502 | Payment provider unavailable or returned an unusable answer |

### 8.4 Authentication and account

| Method and path | Purpose | Access | Notes |
| --- | --- | --- | --- |
| POST `/auth/register` | Create account | Public | Body: name, email, password, password\_confirmation |
| POST `/auth/login` | Sign in | Public | Rate limited |
| POST `/auth/logout` | Sign out | Customer | 204 |
| POST `/auth/forgot-password`, `/auth/reset-password` | Password reset | Public | Always answers 200 on forgot-password |
| GET `/auth/google/redirect`, `/auth/google/callback` | Google sign-in | Public | Browser redirects, not JSON |
| POST `/email/verification-notification` | Resend verification | Customer | Rate limited |
| GET, PATCH `/me` | Read and update profile | Customer | Email change triggers re-verification |
| DELETE `/me/sessions/others` | Log out other devices | Customer | Requires current password |

### 8.5 Catalog (public)

| Method and path | Purpose | Parameters | Response |
| --- | --- | --- | --- |
| GET `/products` | List published products | `q`, `type`, `category`, `genre`, `platform`, `publisher`, `min_price`, `max_price`, `sort` (newest, price\_asc, price\_desc, popular), `page`, `per_page` | Paginated product summaries |
| GET `/products/{slug}` | Product page data | — | Full product with media, requirements, platforms, latest version info; 404 if not published |
| GET `/categories`, `/genres`, `/platforms` | Filter vocabularies | — | Lists |

### 8.6 Cart, orders and payments

| Method and path | Purpose | Access | Notes |
| --- | --- | --- | --- |
| GET `/cart` | Current cart with computed totals | Visitor or Customer | Guest carts tied to the session |
| POST `/cart/items` | Add a product | Visitor or Customer | Body: `product_id`; 409 if already owned |
| DELETE `/cart/items/{product_id}` | Remove a product | Visitor or Customer | 204 |
| GET `/wishlist`, POST `/wishlist/items`, DELETE `/wishlist/items/{product_id}` | Read and manage wishlist | Visitor or Customer | Guest list tied to session and merged into the account at sign-in; customer-owned data is scoped to the authenticated user |
| POST `/cart/promo`, DELETE `/cart/promo` | Apply or remove a code | Visitor or Customer | 422 with a specific reason when invalid |
| GET `/checkout` | Prepare checkout from the current cart | Verified customer | Resolves cart and account details server-side; returns server-calculated totals; available while payments are disabled |
| POST `/orders` | Create a pending order from the cart | Verified customer; payment feature activated | Needs `Idempotency-Key`; disabled until payment activation; 201 with the order when enabled |
| GET `/orders`, GET `/orders/{reference}` | History and detail | Customer (own only) | Includes line snapshots and payment attempts |
| POST `/orders/{reference}/payments` | Start a payment attempt | Customer (own order); payment feature activated | Disabled until payment activation; when enabled, body: `method` (mobile\_money or card), `phone` for Mobile Money, `return_url`; 201 with `redirect_url` or `instructions` |
| GET `/orders/{reference}/payments/{id}` | Poll payment status | Customer (own order) | Status is informational; the webhook decides |
| POST `/webhooks/payments/{provider}` | Provider callback | Payment feature activated; signature required | Payment processing stays disabled until activation; when enabled, stores the raw event, returns 200 quickly and processes asynchronously; duplicates return 200 and do nothing |

Example order response (abridged):

```json
{
  "reference": "GH-7K3QX9M2",
  "status": "pending",
  "currency": "XOF",
  "subtotal": 12000,
  "discount_total": 1200,
  "tax_total": 1647,
  "total": 10800,
  "expires_at": "2026-12-01T10:30:00Z",
  "items": [
    { "product_id": 41, "title": "Example Game", "unit_price": 12000, "discount": 1200, "total": 10800 }
  ]
}
```

### 8.7 Library and downloads

| Method and path | Purpose | Access | Notes |
| --- | --- | --- | --- |
| GET `/library` | Owned products | Customer | Only active licences; filter by `platform` |
| GET `/library/{product_id}/files` | Versions and files available to the owner | Customer with active licence | 403 if revoked |
| POST `/library/files/{file_id}/download-grants` | Request a download link | Customer with active licence | 201 with `url` and `expires_at`; 429 when the daily cap is reached |
| GET `/library/downloads` | Download history | Customer | Authorisations, not completed transfers |

Example grant response:

```json
{ "url": "https://files.example/signed/…", "expires_at": "2026-12-01T10:15:00Z", "sha256": "…", "size_bytes": 4294967296 }
```

### 8.8 Support

| Method and path | Purpose | Access |
| --- | --- | --- |
| POST `/support/tickets` | Open a ticket, optionally with `order_reference` and category | Customer |
| GET `/support/tickets`, GET `/support/tickets/{id}` | List and read own tickets | Customer |
| POST `/support/tickets/{id}/messages` | Add a message | Customer |

### 8.9 Access rules summary

| Audience | Can do |
| --- | --- |
| Visitor | Catalog read, guest cart, register, sign in |
| Customer (unverified) | Everything a visitor can, plus profile; cannot create orders |
| Customer (verified) | Orders, payments, library, downloads, support on own data |
| Staff | Use the Filament back-office according to permissions in §2.2; the extra permission `licenses.revoke` covers licence revocation |
| Payment provider | Webhook endpoint only, authenticated by signature |

## 9. Technical architecture and project structure

### 9.1 Architectural style

OrdiGame is a **modular monolith**: one Laravel application, one database, one deployment, with strict module boundaries inside it. For a small team this gives transactional integrity (essential for payments and licences) without the operational cost of microservices. Modules talk through Actions, events and interfaces, never by reaching into each other's tables.

| Layer | Contents | Rule |
| --- | --- | --- |
| Presentation | Livewire storefront components, Filament admin resources, API controllers, webhook controllers | Thin: validate, authorise, call an Action, render |
| Application | Action classes, queued jobs, event listeners | One Action per use case; owns the database transaction |
| Domain | Models, value objects (Money), enums, policies, domain events | No HTTP or framework-view code |
| Infrastructure | Payment gateway adapters, storage, mail, search | Behind interfaces so providers can change |

### 9.2 Stack and packages

| Concern | Choice | Reason |
| --- | --- | --- |
| Framework | Laravel (current stable release) on a supported PHP version | Decided |
| Storefront UI | Livewire starter kit, Blade and Tailwind | Server-rendered, fast on slow networks, SEO-friendly |
| Back-office | Filament | Resources, tables, forms and actions cover most admin needs |
| Authentication | Starter-kit auth, Socialite (Google), Filament or Fortify two-factor for staff | Covers AUTH-01 to AUTH-09 |
| Authorisation | Spatie permission plus policies | Roles and permissions as data |
| Media | Spatie media library for covers, screenshots and previews | Conversions and responsive images; not used for the large game files |
| Large files | Laravel filesystem on an S3-compatible disk with direct multipart upload | Keeps multi-gigabyte files off the PHP workers |
| Database | PostgreSQL | Strong transactions, partial and unique indexes, full-text search |
| Cache, queue, sessions | Redis, with Laravel Horizon | Queue visibility and retries |
| Audit | Spatie activity log plus explicit audit calls for sensitive actions | Meets SYS-01 |
| Backups | Spatie backup plus PostgreSQL WAL archiving | Meets SYS-04 and the RPO target |
| Search | PostgreSQL full-text first; Scout with Meilisearch later if needed | Avoids a new service in the MVP |
| API docs | Scramble or Scribe | OpenAPI from code |
| Quality | Pest, Larastan, Pint | Style and static analysis in CI; test content is a later deliverable |
| Errors and metrics | Sentry or Flare, Laravel Pulse | Observability targets in §5 |
| Dev assistance | Laravel Boost | Already part of the development setup |
| Not used | Laravel Cashier | It targets Stripe-style billing; a custom gateway adapter fits Mobile Money better |

### 9.3 Project structure

```
ordigame/
├── app/
│   ├── Domain/
│   │   ├── Identity/        Models, Actions, Policies, Events
│   │   ├── Catalog/         Product, Version, File, Taxonomy, Publisher
│   │   ├── Commerce/        Cart, Order, pricing calculator
│   │   ├── Promotions/      Promotion, usage rules
│   │   ├── Payments/        PaymentGateway interface, Gateways/, Webhooks/, Refunds
│   │   ├── Library/         Licence, DownloadGrant
│   │   ├── Finance/         LedgerEntry, reports, DailyStat
│   │   ├── Support/         Tickets and messages
│   │   └── Platform/        Settings, audit, legal pages, mail log
│   ├── Filament/            Admin panel: one folder of resources per domain
│   ├── Livewire/            Storefront components
│   ├── Http/
│   │   ├── Controllers/Api/V1/
│   │   ├── Controllers/Webhooks/
│   │   └── Middleware/
│   ├── Jobs/                Queued work by domain
│   ├── Console/             Scheduled commands
│   └── Support/             Money value object, helpers
├── config/ordigame.php       Business settings defaults (limits, TTLs, expiry)
├── database/                migrations, factories, seeders (roles, permissions, demo data)
├── lang/                    fr and en
├── resources/views/         Blade for storefront and emails
├── routes/                  web.php, api.php, webhooks.php
├── tests/                   Pest suites (content defined in the test plan)
└── docs/                    This dossier, ADRs, OpenAPI export
```

### 9.4 Key technical patterns

| Pattern | Description |
| --- | --- |
| Actions | Single-purpose classes such as CreateOrder, ConfirmPayment, GrantLicences, IssueDownloadGrant, ApproveRefund, PublishProduct. Livewire, API and Filament all call them |
| Money value object | Wraps integer XOF; prevents float arithmetic; formats for display |
| Gateway interface | `initiate()`, `verify()`, `refund()`, `parseWebhook()`; one adapter per provider, selected by configuration; no provider configured means payment initiation fails closed |
| Webhook pipeline | Controller verifies the signature and stores a PaymentEvent (unique on provider event id), returns 200, dispatches a job. The job calls the provider status API, then runs ConfirmPayment inside a transaction with a row lock on the order |
| Idempotency | Unique indexes on provider event id and provider transaction id; `Idempotency-Key` on order and payment creation; Actions safe to replay |
| Atomic grant | In one transaction: mark payment succeeded, mark order paid, create licences, record promotion usage, write ledger entries. Emails and notifications dispatch after commit |
| Domain events | OrderPaid, PaymentFlagged, RefundApproved, LicenceRevoked, ProductPublished; listeners handle side effects |
| File upload | Admin browser uploads parts directly to object storage using presigned part URLs; a job streams the object to compute SHA-256, compares it, then sets the file status |
| File download | `temporaryUrl` on the storage disk with a 15-minute lifetime and content-disposition set; object storage serves range requests so downloads can resume |
| Authorisation | Policies on every model; scoped queries (`where user_id = current user`) for customer data; Filament panel access requires staff role and completed 2FA |
| Queues | Separate queues: payments (highest priority), mail, files (low), default; Horizon supervises; failed jobs alert |
| Scheduler | Every 5 minutes: expire orders, re-check pending payments. Nightly: statistics rollup, prune sessions and tokens, backup |
| Caching | Settings and catalog listings in Redis, invalidated by model events |
| Internationalisation | Strings in `lang/fr` and `lang/en`; prices formatted by locale |

### 9.5 Security design

| Threat | Control |
| --- | --- |
| Forged payment confirmation | Signature check, provider status API call, amount and currency comparison (RG-13 to RG-15) |
| Price tampering | Totals computed server-side only; price snapshot on order lines |
| Access to other customers' data | Policies and scoped queries on orders, licences, tickets |
| Link sharing of downloads | Short-lived signed URLs plus a daily cap per licence; shared links remain usable until they expire, which is an accepted limit without DRM |
| Leaked game files | Private bucket, no public listing, access logs on the bucket, checksums, audit of grants |
| Brute force and enumeration | Rate limits, generic error messages, lockout, non-guessable order references |
| Malicious uploads | Upload restricted to authenticated staff, type and size checks on images, files never executed on the server |
| XSS from product text | Descriptions stored as sanitised Markdown or purified HTML |
| Injection, mass assignment | Eloquent parameter binding, explicit fillable lists |
| Abusive promo use | Rate limit on code attempts, per-customer caps, server-side validation |
| Card fraud and chargebacks | Hosted card checkout, provider fraud tools, ability to revoke licences and suspend accounts quickly |
| Dependency risk | `composer audit` and `npm audit` in CI, scheduled dependency updates |
| Secrets exposure | Secrets only in environment variables or a secret store, never in the repository |

### 9.6 Infrastructure and deployment

| Component | Role | Notes |
| --- | --- | --- |
| Web | Nginx and PHP-FPM | Horizontally scalable later; stateless thanks to Redis sessions |
| Worker | Horizon under a process supervisor | Own process so uploads and mail never slow the web |
| Scheduler | One cron entry running the Laravel scheduler | Single instance |
| Database | PostgreSQL with WAL archiving | Managed service or self-managed with tested restore |
| Cache and queue | Redis | Persistence enabled for the queue |
| Object storage and CDN | S3-compatible bucket behind a CDN | Compare providers on egress cost, since bandwidth is the largest running cost; test download speed from Cotonou before choosing a region |
| Email | Transactional email provider | SPF, DKIM and DMARC configured |
| Monitoring | Error tracking, uptime checks, Pulse | Alerts to a channel the team actually reads |

**Environments:** local (containers), staging (same stack; connect a provider sandbox after one is selected), production. Payment initiation stays disabled in all customer-facing environments until activation is approved.

**CI/CD (GitHub Actions):** on every pull request run Pint, Larastan, the Pest suite and `composer audit`; on merge to main deploy to staging; production deploys on a tag with zero-downtime release, migrations run before the switch, and a one-command rollback.

## 10. Delivery plan, risks and next steps

### 10.1 Milestones

Sizes are relative (S, M, L), not calendar estimates, because the team size is not fixed.

| Milestone | Content | Size |
| --- | --- | --- |
| M0 Foundations | Project setup, CI, auth, 2FA, roles, audit, settings, mail | M |
| M1 Payment readiness | Select an aggregator and validate one Mobile Money and one card flow in its sandbox, including webhooks, verification and refund behaviour; required before activation but does not block the rest of the platform | S |
| M2 Catalog admin | Products, taxonomy, publishers, versions, direct upload, checksum job | L |
| M3 Storefront | Browse, search, filters, product page, cart, wishlist and checkout preparation | M |
| M4 Checkout and ledger | Implement order and payment flows behind a disabled feature flag, webhook pipeline, atomic grant, ledger and receipts; customer payment stays unavailable until M1 is complete and activation is approved | L |
| M5 Library and downloads | Licences, library, signed downloads, history, daily cap | M |
| M6 Promotions, refunds, support | Promo codes, refund flow, tickets | M |
| M7 Dashboard and reports | Rollups, KPIs, CSV exports | S |
| M8 Hardening and launch | Backups and restore drill, monitoring, security review, legal pages, load check | M |

Payment readiness is tracked separately from the rest of delivery. No aggregator is selected yet. Its refund, webhook and sandbox behaviour must be validated before enabling payment; this does not prevent implementing cart, wishlist, checkout preparation or the payment domain behind a disabled feature flag.

### 10.2 Risk register

| Risk | Impact | Mitigation |
| --- | --- | --- |
| Selected aggregator lacks refund API or has unreliable webhooks | Payment activation may be delayed or refund/reconciliation handling may need adjustment | Validate provider behaviour in M1 before activation; manual payout status and reconciliation job are already included |
| Distribution rights for third-party games unclear | Legal exposure, takedowns | Contract record per publisher; no publishing without a contract status of signed |
| File bandwidth and storage cost | Margin erosion | Early cost model; CDN caching; compare egress prices; daily caps |
| Piracy through shared links or leaked builds | Revenue loss | Short-lived links, caps, audit, watermarking previews; accept the no-DRM limit |
| Card fraud and chargebacks | Financial loss | Hosted checkout, quick licence revocation, customer verification |
| Scope creep from V2 items | Late delivery | This scope is frozen; V2 items need a change request |
| Small team dependency | Delays | Documentation in `docs/`, ADRs, automated checks |
| Poor networks for customers | Failed downloads or interrupted checkout | Light pages, resumable downloads and a retry-friendly checkout/payment flow |

### 10.3 Decisions still to confirm

Every **\[P\]** item in §1.2, the refund window (RG-28), the daily download cap (RG-23), the NFR targets in §5, and the six open questions in §1.4.

### 10.4 Deferred deliverables and suggested order

1. **State diagrams** for order, payment, refund, licence, product and version. They turn §4 into precise allowed transitions.
2. **Sequence diagrams** for checkout with webhook, download, refund, and product publication with upload.
3. **MCD, MLD and MPD** derived from §7, with constraints, indexes and delete rules.
4. **Test plan** built from the acceptance criteria in §3 and the exceptions in §6.
5. **UI mockups** for storefront and back-office, using the roles in §2 and the flows in §6.
