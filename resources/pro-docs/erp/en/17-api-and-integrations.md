# API and Integrations

ProERP has a full REST API made from the same definitions as its screens, with API keys, safe retries, instant notices (webhooks) to your programs, Excel import and export, and ready links to payment gateways, WhatsApp, couriers, banks and fingerprint devices.

## Principles

- **The API is part of every licence.** It is never a paid extra.
- **Every screen has an API.** The API is generated from the same definitions as the screens, so your own custom fields and records get API endpoints by themselves.
- **Same rules as the screens.** Permissions, validations, credit limits, stock rules and approval steps apply to API calls exactly as on screen.
- **A token never does more than the user behind it.**

## Basics

| Item | Rule |
|---|---|
| Style | REST with JSON, UTF-8 |
| Base address | `https://{your-domain}/api/v1/` |
| Dates | Business dates as `YYYY-MM-DD`; timestamps in UTC as ISO 8601 with `Z` |
| Money and quantities | Strings with fixed decimals (`"1250.50"`) plus a currency. Never floating point numbers. |
| Ids | Prefixed ids such as `inv_01JF...` (invoice), `cus_...` (customer), `itm_...` (item) |
| Legal number | A separate field `number` (for example `SINV-CAI-2026-00042`); search with `?number=` |
| Company | Header `ProERP-Company: cmp_...` when the user works in several companies |
| Language | Header `Accept-Language: ar` or `en` changes labels and error text, never field names or codes |
| Documentation | OpenAPI 3.1 file made for your own installation (with your custom fields), at `/openapi.json`, in Arabic or English |
| Health | `GET /api/health` (no sign-in, no business data) |

### Addresses

| Use | Example |
|---|---|
| A list | `GET /api/v1/sales-invoices` |
| One record | `GET /api/v1/sales-invoices/inv_01JF8Z...` |
| Actions | `POST /api/v1/sales-invoices/{id}/actions/post`, `/actions/cancel`, `/actions/submit-to-eta` |
| Your custom records | `/api/v1/x-gym-memberships` |
| Your Qayd endpoints | `/api/v1/x/{name}` |
| Reports | `GET /api/v1/reports/trial-balance?from=2026-01-01&to=2026-03-31` |
| Record definitions | `GET /api/v1/meta/entities` |

## Reading data

Filters go in the address:

```
GET /api/v1/sales-invoices?status=unpaid&customer=cus_01...&grand_total[gte]=1000&posting_date[between]=2026-01-01,2026-03-31
```

| Filter | Meaning |
|---|---|
| `field=value` | Equals |
| `[ne] [gt] [gte] [lt] [lte]` | Not equal, greater, less |
| `[in]` | One of a comma list |
| `[between]` | Between two values |
| `[contains] [starts]` | Text search, Arabic letter variants ignored |
| `[null]` | Empty or not |
| `q=` | Full-text search |

- **Paging**: by cursor, 50 records by default, up to 200. The reply has `has_more` and `next_cursor`.
- **Choose fields**: `fields=id,number,grand_total`.
- **Include linked records**: `expand=customer,lines.item`.
- **Sync**: `updated_since=...` on every list; `deleted=only` returns deleted records.
- Fields you may not read are left out of the reply.

## Writing data

| Call | Rule |
|---|---|
| `POST` | Create; returns `201` with the full record |
| `PATCH` | Change fields. For lines, send the full list: lines with an id are updated, without an id are added, missing ones are removed. |
| `DELETE` | Soft delete for master records; drafts can be deleted; posted documents return `409` (cancel them instead) |

- **Safe concurrent edits**: every record has a version. Replies send `ETag: "v7"`. Updates must send `If-Match: "v7"`. A wrong version returns `412`, so you never overwrite someone else's change.
- **Bulk**: `POST /api/v1/bulk` with up to 100 operations, all-or-nothing or one by one.
- **Slow work** (for example sending to the tax authority) returns `202` with a job id; check `GET /api/v1/jobs/{id}` or wait for the `job.completed` webhook.

## Safe retries (idempotency)

- Send an `Idempotency-Key` header (a UUID is best) on any `POST`.
- It is **required** for payments, refunds, posting and tax authority submission.
- If the network drops and you send the same request again with the same key, ProERP returns the saved reply with `Idempotent-Replayed: true`. Nothing is done twice.
- Same key with a different body returns `422`. A request still running returns `409`.
- Keys are kept for 24 hours.
- Offline devices (POS, phone app) send their own record id, so a replay never creates duplicates.

## Errors

Errors follow the standard problem format (RFC 9457):

```json
{
  "type": "https://docs.example.com/errors/validation-failed",
  "title": "Validation failed",
  "status": 422,
  "detail": "2 fields are not valid.",
  "code": "validation_failed",
  "request_id": "req_01JF9...",
  "errors": [
    {"pointer": "/lines/0/qty", "code": "must_be_positive", "detail": "Quantity must be more than 0."},
    {"pointer": "/customer", "code": "not_found", "detail": "Customer cus_01... does not exist."}
  ]
}
```

- Your program should check `code`, not the text.
- `request_id` lets our support find the full log.
- No internal details are ever returned.
- When a Qayd rule stops an action, the reply is `422` with your rule's code and message.

## Sign-in for programs

| Credential | For | Lifetime |
|---|---|---|
| API key | Server to server | Until revoked; optional expiry; "last used" shown |
| Personal access token | A person using tools such as Postman, Excel or a command line | Up to 1 year; expiry required |
| Session | ProERP's own web screens and phone app | Timeouts as in the permissions chapter |
| OAuth for third-party apps | Apps made by other companies | Later release |

- Keys are shown once and stored only as a hash. They have clear prefixes so leak scanners can find them.
- Each machine key belongs to an "integration user" with its own role.
- **Scopes** limit a key further: for example `sales.*:read`, `reports:read`, `webhooks:manage`, `eta:submit`. Sensitive scopes (payroll, bank accounts, user admin) need owner or admin approval and are shown in red.
- Effective access = role permissions AND scopes AND record rules.
- Optional IP allowlist per key.
- Every write records who did it: user, API key, token, script or webhook.

## Rate limits

| Limit | Default |
|---|---|
| Reads per key | 20 per second (bursts up to 60) |
| Writes per key | 10 per second (bursts up to 30) |
| Whole installation | 50 per second |
| Sign-in | 10 per minute per IP |
| Import and export jobs | 3 at the same time |

Over the limit returns `429` with `Retry-After`. Buyers who host ProERP on their own server may raise the limits.

## Webhooks (instant notices)

ProERP calls your program when something happens, using the Standard Webhooks format:

```
webhook-id: evt_01JF9...
webhook-timestamp: 1765012345
webhook-signature: v1,<base64 HMAC-SHA256 of "id.timestamp.body">
```

```json
{
  "type": "sales_invoice.posted",
  "timestamp": "2026-12-06T09:15:02Z",
  "api_version": "v1",
  "company": "cmp_01...",
  "data": {
    "object": {"id": "inv_01...", "number": "SINV-CAI-2026-00042", "grand_total": "1250.50", "currency": "EGP"},
    "previous": {"status": "draft"}
  }
}
```

| Rule | Value |
|---|---|
| Signature | A secret per endpoint; rotate with two valid signatures for 7 days |
| Payload | Full snapshot by default; "thin" (id and type only) by default for HR and payroll events |
| Timeout | 15 seconds; only a 2xx reply counts as success |
| Retries | About 3 days of retries with growing gaps |
| Disable | After 5 days of failures; the admin gets an email |
| Order | Not guaranteed; use `webhook-id` to ignore repeats |
| Log | Request, reply code, duration; "resend" for 30 days; "send test event" |
| Safety | Sent through a protected outbound proxy; HTTPS only |
| Limit | 20 endpoints per installation |

### Main events

| Area | Events |
|---|---|
| Sales | customer.created, quotation.sent, sales_order.confirmed, sales_invoice.posted, sales_invoice.cancelled, credit_note.posted, receipt_voucher.posted |
| Tax authority | eta_document.submitted, .valid, .invalid, .rejected, .cancelled; eta_receipt.submitted, eta_receipt.invalid |
| Purchasing | purchase_order.approved, goods_receipt.posted, supplier_bill.posted |
| Stock | stock_move.done, item.low_stock, item.price_changed |
| POS | pos_shift.closed, pos_order.paid |
| HR | employee.created, leave_request.approved, payroll_run.approved |
| Accounting | journal_entry.posted, period.closed |
| Platform | job.completed, job.failed, import.completed, integration.error, backup.failed |
| Custom | events from your own records and from Qayd scripts |

Every record type also sends created, updated and deleted events.

## Sample: create and post a cash invoice

Create the invoice:

```http
POST /api/v1/sales-invoices
Authorization: Bearer sk_live_...
Idempotency-Key: 6f1c2a1e-6c0a-4a43-9a52-1f1f6e0f9b10
ProERP-Company: cmp_01JF...
Content-Type: application/json

{
  "customer": "cus_01JF...",
  "posting_date": "2026-12-06",
  "currency": "EGP",
  "update_stock": true,
  "warehouse": "wh_01JF...",
  "lines": [
    {"item": "itm_01JF...", "uom": "uom_piece", "qty": "2", "unit_price": "100.00", "tax_group": "tg_vat14"}
  ]
}
```

Reply:

```json
{
  "id": "inv_01JG...",
  "number": null,
  "docstatus": "draft",
  "subtotal": "200.00",
  "tax_total": "28.00",
  "grand_total": "228.00",
  "currency": "EGP",
  "version": 1,
  "lines": []
}
```

Post it:

```http
POST /api/v1/sales-invoices/inv_01JG.../actions/post
Authorization: Bearer sk_live_...
Idempotency-Key: 0d9b5b0e-2b5e-4c55-8f0b-86b9a8c4b7a2
If-Match: "v1"
```

Reply:

```json
{
  "id": "inv_01JG...",
  "number": "SINV-CAI-2026-00042",
  "docstatus": "posted",
  "status": "unpaid",
  "eta_status": "queued",
  "journal_entry": "je_01JG...",
  "version": 2
}
```

A rule that blocks the post (for example the credit limit script in the Qayd chapter) replies:

```json
{
  "title": "Operation refused",
  "status": 422,
  "detail": "Customer Al Nour Co. is over the credit limit (50,000.00). Open balance 48,500.00.",
  "code": "CREDIT_LIMIT",
  "request_id": "req_01JG..."
}
```

## Import and export

- Download an Excel template per record type: row 1 has Arabic labels, row 2 has field codes, with dropdowns, an example row and a help sheet. Your custom fields are included.
- Upload Excel (`.xlsx`, `.xls`) or CSV (Arabic encodings are detected), up to 50 MB or 200,000 rows.
- Match columns by code, Arabic label or English label; save the mapping for next time.
- **Dry run**: every check runs first; errors are listed in Arabic and can be downloaded.
- Modes: insert, update or both; documents as drafts or posted.
- Runs in the background in batches of 500 with a progress bar.
- **Undo import**: removes the records it created, if they were not used since.
- Clean-up: Arabic digits, Egyptian phones to the +20 form, day/month/year dates and Excel date numbers, Arabic letter variants for matching.
- Exports respect field permissions and are logged.

## Ready connectors

| Connector | Status |
|---|---|
| Egyptian Tax Authority (e-invoice, e-receipt) | First release (v1) |
| Payment gateways: Paymob, then Fawry (or Kashier) | First release (v1) |
| WhatsApp Business (official platform) | First release (v1) |
| SMS (one provider plus a general web adapter) | First release (v1) |
| Bosta (courier, cash on delivery) | First release (v1) |
| ZKTeco fingerprint devices | First release (v1) |
| Bank statements from Excel and CSV | First release (v1) |
| Shopify, WooCommerce, Salla, Zid, Aramex, Mylerz | Later release |
| Sign-in with Google or Microsoft | First release (v1) for people |

- A payment from a gateway marks an invoice paid only after ProERP confirms it with the gateway.
- Incoming notices from gateways and couriers are checked for their signature and processed once, even if they arrive twice.
- Every connection shows its status, last success and last error. Failures raise a notice; nothing fails silently.

## Developer tools

- **TypeScript SDK** that adds idempotency keys, retries, paging and webhook checks by itself.
- A command that writes types for your own custom fields.
- Postman collection per release.
- Command-line tool: sign in, write types, forward webhooks to your PC for testing, push and pull Qayd scripts, import and export.
- PHP SDK: later release.
- A separate test copy (sandbox) with test keys: as agreed in your contract.

## Versioning

- The major version is in the address (`/api/v1/`). Inside v1, changes only add things; your program should accept new fields.
- Anything removed is marked deprecated with warning headers for at least 6 months first.
- An old major version is kept for at least 18 months after a new one.
- A changelog is published with every release.

## Status

| Part | Status |
|---|---|
| REST API from definitions, filters, paging, ETag and If-Match, idempotency keys, problem errors, API keys, OpenAPI 3.1 per installation | In the demo build |
| Personal tokens, scopes, IP allowlist, rate limits, webhooks, bulk, jobs, Excel import and export, connectors, SDK, Postman, command-line tool | First release (v1) |
| OAuth for third-party apps, PHP SDK, online store platforms | Later release |
