# Roles, Permissions and Audit

ProERP controls who can do what with three layers of permissions (actions, records and fields), enforced on the server for every screen, report, export, print, API call and script, and records every important action in an audit log that cannot be changed.

## Purpose

In a company, the cashier should not see cost prices, a sales rep should see only his own customers, and the person who creates a supplier should not also approve its payment. ProERP makes these rules simple to set and impossible to bypass, because they are checked in one place on the server.

## The three permission layers

### 1. Actions per record type

For each role and each record type (for example sales invoice), you choose the allowed actions:

| Action | Meaning |
|---|---|
| Read | See records |
| Create | Make new records |
| Write | Edit drafts |
| Delete | Delete drafts and unused master records |
| Post | Post (submit) documents |
| Cancel | Cancel posted documents |
| Amend | Copy a cancelled document to a new draft |
| Print | Print |
| Export | Export lists and reports |
| Import | Import from Excel or CSV |
| Share | Send by WhatsApp or email |

- Roles add up: a user with two roles has the actions of both.
- Everything is denied unless a role allows it.

### 2. Record rules

Rules that limit which records a role sees, for example:

- Only the user's branches.
- Only the user's own sales (salesperson = me).
- Only the user's warehouses.

Company-wide rules always apply. Role rules work inside them.

### 3. Sensitive field groups

Fields can be hidden, read-only or editable per role. Typical sensitive fields: cost price, salary, margin, credit limit, medical notes.

Hidden fields are removed from screens, lists, reports, exports, search results, printouts, API responses and scripts. They are not shown as empty with a hint; they are simply not there.

### Example

A sales rep role on sales invoices:

```json
{
  "role": "sales_rep",
  "entity": "sales_invoice",
  "actions": ["read", "create", "write", "print"],
  "record_rule": "salesperson_id = $user.id and branch_id in $user.branch_ids",
  "hidden_fields": ["cost_total", "gross_profit"],
  "readonly_fields": ["discount_pct"]
}
```

This rep can create and print invoices, sees only his own invoices in his branches, never sees cost or profit, and cannot change the discount.

## Ready roles

- Base roles in every company: **owner**, **accountant**, **viewer**.
- Each template adds its own roles. For example the retail template adds cashier, storekeeper, branch manager and purchaser.
- Your admin can copy and change any role, or create new ones.

## Extra controls

- **Approval limits by amount**: for example purchase orders above a set amount need the manager (set as approval steps; see the customization chapter).
- **Maximum discount per role**, with approval above it.
- **Segregation of duties report**: shows risky combinations, for example the same user created a supplier and approved its payment.
- **"View as user"** for admins: see the system exactly as another user sees it, read-only, and logged.
- **Credit limit override** needs its own permission and a written reason.
- **Reopening a closed period** needs its own permission and is logged.

## Sign-in and sessions

- Passwords of at least 8 characters; long passphrases allowed; known leaked passwords are refused; passwords are stored with strong one-way hashing (Argon2id).
- **Two-step sign-in** (authenticator app codes) for everyone, and **required for admin, accountant and HR roles**. SMS or WhatsApp codes as a fallback (weaker). Backup codes.
- Sign-in with Microsoft or Google work accounts (single sign-on).
- Too many failed sign-ins slow down and then lock; the admin is alerted.
- Idle timeout per company (default 30 minutes for finance roles; up to 8 hours for POS with quick PIN unlock). Every session ends after 12 hours at most.
- Session list with "sign out other devices". A password change signs out all other sessions.
- Optional IP allowlist per role.
- Phone app: company code and user, a device-bound sign-in, and unlock with the phone's fingerprint or face.

## Audit log

### What is recorded

- Every save, with only the changed fields (including line changes), the old and new values.
- Post, cancel, print, export.
- Sign-in, sign-out and failed sign-ins.
- Changes to permissions, customization and scripts.
- Who did it, when, from which IP, and through which channel (screen, API key, personal token, script, webhook).

### Why you can trust it

- The audit log can only be added to. The application's own database user is allowed to insert and read, but not to change or delete.
- Each row carries a security hash linked to the row before it. A scheduled check verifies the chain, so any change made outside ProERP is detected.
- Posted journal entries carry their own linked hash chain per company.
- Accounting data is never deleted automatically.

### Where you see it

- **Activity panel** on every document: comments, attachments and the full change history.
- **Audit report** for admins and auditors: filter by user, record type, action and date.

### Other protections

- **Posted is final**: posted documents and entries cannot be edited or deleted; only reversed.
- **Gapless numbers** for invoices and journal entries, so no document can disappear unnoticed.
- **Optimistic locking**: if two users edit the same record, the second save is refused with a clear message instead of silently overwriting the first.
- **Soft delete** for master records (customers, items, accounts): deleted records can be restored, and a record that is used by documents cannot be deleted. ProERP shows the documents that use it.

## Key reports

| Report | Use |
|---|---|
| Audit log | Who changed what and when |
| Segregation of duties | Risky permission combinations |
| Users and roles | Who has which access |
| Sign-in history | Failed and unusual sign-ins |
| Exports log | Who exported which data |

## Status

| Part | Status |
|---|---|
| Users and roles, role actions, sensitive fields (for example cost hidden from cashiers), audit log with hash chain, posted is final, gapless numbering, soft delete with link check, optimistic locking | In the demo build |
| Record rules UI, segregation of duties report, view as user, two-step sign-in, single sign-on, session list, IP allowlist | First release (v1) |
| Passkeys (sign-in without password) | Later release |
