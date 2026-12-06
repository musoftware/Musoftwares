# Customization and the Qayd Language

ProERP can be shaped to your work without code (fields, screens, approval steps, print layouts, number series and reports), and for deeper changes it has its own simple and safe scripting language, Qayd, which you can write with English or Arabic words.

## Why customization is safe in ProERP

- **Your changes live in their own layer.** ProERP keeps three layers: our base product, your template, and your own changes. Updates change the first two and never overwrite the third.
- **Every change is versioned.** Every script save is a new revision with one-click rollback and a comparison view.
- **Try before going live.** Formulas show their value on a real record while you type. Scripts can be tried on a real record inside a test run that is always rolled back.
- **Permissions always apply.** A script never sees or changes more than the user who runs it could do on screen.
- **Before every update**, ProERP checks that every one of your scripts, print layouts and reports still works with the new version.

## Customization levels

| Level | What you can do | Who usually does it | Code? |
|---|---|---|---|
| 0. Settings | Custom fields, form layout, print layouts, approval steps, menu actions | Admin | No |
| 1. Formula field | A field that calculates its value (for example line total with tax) | Admin, accountant | One-line formula |
| 2. Field rule | Show, hide, require, lock or check a field by a condition, with your own message | Admin, accountant | One-line formula |
| 3. Document event | Run checks or actions when a document is saved, posted or cancelled | Developer | Qayd script |
| 4. Scheduled job | Run work every day, week or month (reminders, clean-ups) | Developer | Qayd script |
| 5. Custom report | Your own report with formulas | Admin, developer | Formula or script |
| 6. Custom API endpoint | A new API address for your other programs | Developer | Qayd script |
| 7. Button on a form or list | A new action (for example "make term fee invoice") | Developer | Qayd script |
| 8. Shared functions | Your own functions used by other scripts | Developer | Qayd script |

## Customization without code

### Custom fields

- Field types: text, long text, number, money, percent, quantity, date, date and time, yes or no, choice list, multi-choice, link to another record, table, attachment, image, phone, email, barcode, signature, map location, national ID (validated and encrypted).
- Arabic and English labels, position on the form, default value, required or not.
- Show, lock, require or check the field by a condition (level 2 rules).
- Mark a field "searchable" to filter lists by it quickly. On very large tables the screen warns how long the index will take.
- Sensitive field groups: hide a field from roles that should not see it.

### Custom records (screens)

- Create a whole new record type (for example "gym visits") with its own list, form, permissions, API and reports, without code.

### Approval steps (workflows)

- States, transitions, the roles allowed for each transition, and a condition (for example "grand total above 50,000 needs the manager").
- A comment can be required.
- No self-approval by default. Editing a document after approval resets the approval.
- Overdue approvals escalate automatically. Approvers get a notice in the app, on the phone or on WhatsApp, and can approve from ProERP Mobile.

### Print layouts

- 4 to 6 ready layouts per document type, with settings: logo, accent color, columns, header and footer text in Arabic and English, paper size, margins, bank details, terms, signature and stamp image, Arabic and English side by side.
- An HTML editor with live preview and version history for admins.

### Number series

- Patterns with year, month, branch, company, device and counter (for example SINV-CAI-2026-00042).
- Gapless for tax documents.
- Different series by condition (for example one series for export invoices).

## The Qayd language

### What Qayd is

Qayd is the scripting language of ProERP. It has two modes:

| Mode | Used for | What it can do |
|---|---|---|
| **Formula** (expression) | Formula fields, field rules, approval conditions, print layouts, report columns, payroll formulas | Calculate and check. No loops, no changes, always finishes. Looks like an Excel formula. |
| **Script** | Document events, scheduled jobs, buttons, custom API endpoints | Everything in formula mode, plus variables, loops, functions, reading and writing records, and sending messages |

### Made for accountants and developers

- Formulas look like Excel: `round(qty * rate, 2)`, `if(total > 10000, "big", "normal")`.
- `=` means "equals". Empty values do not crash.
- Blocks end with the word `end`, so scripts survive being pasted in WhatsApp or email.
- Comments start with `--`.
- Text joins with `&`, and `"Invoice {doc.number}"` puts values inside text.
- `14%` means 0.14.
- Arabic digits (٠-٩) and Arabic field names are accepted. The formatter writes Western digits.
- Errors are written in plain Arabic and English, with the line number and a suggested fix (for example "the field `custmer` does not exist in Sales Invoice. Did you mean `customer`?").

### Arabic keywords

Every keyword has an official Arabic word. Both work the same. The editor can show scripts with Arabic words with one switch.

| English | Arabic |
|---|---|
| if, then, elif, else, end | إذا، إذن، وإلا_إذا، وإلا، نهاية |
| let | ليكن |
| for, in, do | لكل، في، نفذ |
| while | طالما |
| function, return | دالة، أرجع |
| and, or, not | و، أو، ليس |
| true, false, blank | صح، خطأ، فارغ |
| fail | ارفض |
| test, expect | اختبار، توقع |
| on | عند |

Functions too, for example `round` = `تقريب`, `sum` = `مجموع`, `today` = `اليوم`, `count` = `عدد`.

### Correct money

- Numbers are exact decimals, never floating point.
- Money carries its currency. You cannot add Egyptian pounds to dollars by mistake; `convert(...)` uses your company rates.
- Rounding is always written explicitly.
- Dates use the Cairo time zone by default.
- `tafqeet(amount, lang: "ar")` writes an amount in Arabic words.

### Standard library (about 120 functions)

| Group | Examples |
|---|---|
| Math | round, floor, ceil, abs, min, max, mod, power |
| Money | money, convert, tafqeet |
| Text | len, left, right, contains, replace, split, join, format, normalize_ar, digits_only |
| Dates | today, add_days, add_months, end_of_month, days_between, weekday, hijri, fiscal_year, is_holiday |
| Lists | map, filter, sum, avg, count, first, last, sort_by, group_by, any, all, unique |
| Logic | if, switch, is_blank, coalesce |
| Records (read) | get, find, count, exists, sum by field, aggregate |
| Records (write) | new, save, submit, cancel, set_value (in after-events and jobs only) |
| Context | doc, old, changed, user, company, branch, has_role, can, settings |
| ERP helpers | item_price, stock_qty, party_balance, tax_amount, account_balance |
| Messages | send_whatsapp, send_sms, send_email, notify, http_post (allowed domains only) |
| Buttons | open, message, download |
| Tests | expect, expect_equal, expect_fail, fixture, freeze_time, as_user |

Tax rates and legal numbers come from `settings(...)`, never written inside scripts, so law updates reach your scripts by themselves.

## Examples

### 1. Formula: line amount with VAT

```
qayd 1
formula for SalesInvoiceLine.amount_with_vat
round(qty * unit_price * (1 - discount_pct) * (1 + settings("vat_rate")), 2)
```

### 2. Field rule: company tax number must be 9 digits

```
qayd 1
rule valid_if for Party.tax_reg_no
if(type = "company", len(digits_only(tax_reg_no)) = 9, true)
-- message: "Company tax registration number is 9 digits"
```

### 3. Document event: stop a sale above the credit limit

```
qayd 1
on SalesInvoice before_submit

let open_balance = party_balance(doc.customer)
let limit = doc.customer.credit_limit ?? money(0, "EGP")
if limit > 0 and open_balance + doc.grand_total > limit and not has_role("sales_manager") then
  fail "Customer {doc.customer.name_en} is over the credit limit ({format(limit)}).",
       code: "CREDIT_LIMIT"
end
```

### 4. Document event: pharmacy, never sell an expired or near-expiry batch

```
qayd 1
on SalesInvoice before_submit

let min_days = settings("min_days_before_expiry") ?? 30
for line in doc.lines do
  if line.batch <> blank then
    let left = days_between(today(), line.batch.expiry_date)
    if left < 0 then
      fail "Batch {line.batch.batch_no} has expired.", code: "BATCH_EXPIRED"
    elif left < min_days then
      fail "Batch {line.batch.batch_no} expires in {left} days.", code: "BATCH_NEAR_EXPIRY"
    end
  end
end
```

### 5. Scheduled job: WhatsApp reminder 3 days before an installment is due

```
qayd 1
job "daily 09:00"

let due_day = today() + days(3)
each(Installment, where: due_date = due_day and status = "unpaid", batch: 200) do inst ->
  let c = inst.contract.customer
  if c.phone <> blank and c.whatsapp_opt_in then
    send_whatsapp(c.phone, template: "installment_reminder",
      params: [c.name_ar, format(inst.amount), format(inst.due_date, "dd/MM/yyyy")])
    set_value(inst, "last_reminder_at", now())
  end
end
```

### 6. Custom API endpoint: price and stock check for a kiosk

```
qayd 1
api get "price-check"
params barcode: Text, branch: Text

let item = first(find(Item, where: barcode = params.barcode, limit: 1))
if item = blank then
  fail "Item not found", code: "NOT_FOUND"
end
return {name: item.name_en,
        price: item_price(item, price_list: "retail"),
        in_stock: stock_qty(item, warehouse: get(Branch, params.branch).warehouse) > 0}
```

This endpoint appears at `/api/v1/x/price-check` and in your API documentation by itself.

### Testing a script

```
qayd 1
test "A discount above 10% needs manager approval"
  let inv = new(SalesInvoice, {customer: fixture("cust_cash"), discount_pct: 15%})
  expect_fail(submit(inv), code: "DISCOUNT_APPROVAL")
end
```

Tests run on a real test database that is rolled back after each test. Template scripts cannot be published if a test fails.

## How scripts run

| Situation | Behavior |
|---|---|
| Formula or rule | Read only. Runs in the browser for instant feedback and again on the server, which decides. |
| Before an event (before save, before post) | Inside the document save. May change only this document. `fail` stops the save with your message. |
| After an event | Inside the same save. May write other records. Any error undoes the whole save. |
| Messages (WhatsApp, email) | Queued in the same save and sent only after the save succeeds. Nothing is sent if the save fails. |
| Scheduled job | Its own run, saved in batches; failed rows are logged. |
| API endpoint, button | One unit of work per call; `fail` returns a clear error with your message. |

### Limits per run (defaults, adjustable per installation)

| Level | Steps | Time | Records read | Messages |
|---|---|---|---|---|
| Formula, field rule | 10,000 | 50 ms | 200 | 0 |
| Document event | 200,000 | 2 s | 10,000 | 20 |
| Button, API endpoint | 500,000 | 10 s | 50,000 | 100 |
| Report | 2,000,000 | 30 s | 500,000 | 0 |
| Scheduled job | 20,000,000 | 10 min | 5,000,000 | 5,000 |

A script that passes its limit stops with a clear message (for example "the script stopped after 200,000 steps; there may be a loop that never ends in line 12").

## Security of Qayd

- ProERP runs Qayd in its own interpreter. Scripts have no direct access to the database, files, network or the server.
- Every record read or write goes through the same permission checks as the screens and the API.
- Hidden fields read as blank; writing them fails.
- Outside web calls go only to domains your admin allows.
- Only users with the "script developer" role write scripts. Running a script with system rights needs a "script admin", is logged, and still checks that the caller may start the script.
- Text tricks that hide code with direction marks are blocked.
- Every run is logged for 30 days: script, version, user, record, result.

## Editor

- A code editor with color, completion of your own field names (with Arabic labels), help on hover, live error marks, formatting and quick fixes.
- Formula bar with a function picker and the live value for the current record.
- "Try it" panel: pick a real record and see the result, the changes and the messages that would be sent. Nothing is saved.
- Revision history with comparison and one-click rollback.
- Move scripts from a test company to the live company as a package.

## Status

| Part | Status |
|---|---|
| Custom fields with Qayd formulas and field rules, with Arabic keywords and functions | In the demo build |
| Script mode (events, jobs, buttons, API endpoints), editor, "Try it", revisions, tests, packages | First release (v1) |
| Custom records, approval step designer, print layout editor, number series screen | First release (v1) |
| Step-by-step debugger, extension for outside code editors | Later release |
