# Accounting and Finance

The accounting modules keep a full double-entry ledger with an Egyptian chart of accounts, cash and banks, cheques, fixed assets, budgets and currencies, and every other module posts into them by itself.

## Purpose

Accounting is the center of ProERP. Sales, purchasing, stock, POS and payroll do not keep their own money records. When a document is posted, ProERP builds the journal entry from a ready posting rule, so the books always match the operations. The accountant reviews, adjusts and closes, instead of typing every entry by hand.

## Features

### Chart of accounts

- Ready **Egyptian unified chart** (1 assets, 2 liabilities and equity, 3 expenses, 4 revenues) as the default.
- An **IFRS-style chart** as an option.
- Unlimited levels. Group accounts collect; posting accounts take entries.
- Arabic and English name per account.
- Each account has a type (asset, liability, equity, income, expense), a normal side, an optional currency lock and a cost center rule (none, optional, required).
- **System accounts**: every chart must have accounts for main jobs such as receivables, payables, VAT output, VAT input, withholding, payroll tax, social insurance, notes receivable, cheques at bank, gateway clearing, exchange gains and losses, rounding and retained earnings. Reports find accounts by their job, not by their code, so you can change codes freely.
- Your business template adds the accounts your kind of business needs.

### Journals and journal entries

- Separate journals: general, sales, purchases, cash, bank, cheques, payroll, fixed assets, opening, closing, exchange.
- Manual journal entries in a fast grid. The grid shows the running difference in red and refuses to save until debit equals credit.
- Every line can carry a customer or supplier, a cost center, a project, up to 5 extra analysis dimensions, a due date and a memo.
- One line can be split over several cost centers by percent.
- Entries made by other modules cannot be edited by hand. You correct the source document.
- Posted entries are final. A correction is a **reversal entry** that points to the original.
- Entry numbers are gapless per journal and fiscal year.
- Each posted entry carries a security hash linked to the entry before it, so any change outside the system can be detected.

### Fiscal years and periods

- Fiscal year with monthly periods; optional 13th period for year-end adjustments.
- Period states: **open**, **soft closed** (only allowed roles can post), **closed** (no posting).
- Lock dates per module (for example, close sales but keep the general journal open for adjustments).
- Reopening a period needs a special permission and is recorded in the audit log.
- Year-end closing entry for income and expense accounts into retained earnings.

### Cost centers and dimensions

- Tree of cost centers.
- Up to 5 more dimensions (for example branch, product line, region).
- Profit and loss report per cost center.

### Receivables and payables

- Every customer and supplier has its own control account, or uses the default one.
- Matching of payments to invoices, including partial payments and advances.
- Ageing buckets: not due, 1-30, 31-60, 61-90, 91-180, 181-365, over 365 days.
- A party that is both customer and supplier can be settled with a netting entry.

### Currencies

- Any number of currencies, with a daily rates table (manual entry, or a rates job). Egyptian pound (EGP), Saudi riyal (SAR), UAE dirham (AED), US dollar and euro come ready.
- Dates can also show the Hijri date next to the normal date (user setting).
- Each document keeps its currency, rate, amounts in the currency and amounts in your base currency.
- **Realized** exchange difference posted when an invoice is paid at a different rate.
- **Unrealized** month-end revaluation of open balances, reversed at the start of the next month.

### Cash and bank

- Cash boxes per branch, with the users allowed to use each one.
- Bank accounts with IBAN.
- **Receipt vouchers** and **payment vouchers** by cash, bank transfer, card, wallet or InstaPay, linked to one or more invoices. If you do not choose invoices, the payment settles the oldest invoice first. Any amount left stays as an advance.
- Transfers between cash boxes and banks.
- **Cash count** document that posts the shortage or overage.
- **Bank reconciliation**: import the bank statement from Excel or CSV with a saved mapping per bank, then match lines to entries.
- **Payment gateway clearing**: card and wallet payments go to a clearing account, then the gateway settlement moves them to the bank with the fees (and the VAT on fees when invoiced).

### Cheques

- Cheques received and cheques issued in one portfolio.
- Cheque books per bank account.
- Deposit slips for many cheques at once.
- Every change of state posts its own entry by itself.
- Alerts for cheques due today and this week.
- Warning for cheques older than 6 months, the presentation period in Egyptian trade law.
- Post-dated cheques count in the customer's credit exposure.
- Bounced cheque history per customer, to judge credit risk.
- Amount in words (تفقيط) printed on cheques.

### Fixed assets

- Asset categories with depreciation method (straight line, declining balance, units of production), useful life, and accounts.
- Asset card: code, barcode, branch, cost center, custodian employee, purchase and in-service dates, cost, salvage value.
- **Two books per asset**: the accounting book and the tax book, with a difference report for deferred tax.
- Monthly depreciation job, prorated by days.
- Asset events: addition, revaluation, impairment, transfer, disposal, write-off.

### Budgets

- Budget per fiscal year, with versions.
- Lines per account, cost center and month.
- Control level: none, warn, or block. Checked when purchase orders and expenses are approved.
- Report: budget against actual against committed amounts.

## Main workflow: from operation to financial statements

1. Set up the company, branches and fiscal year. The template loads the chart of accounts, journals and taxes.
2. Enter opening balances (import from Excel or an opening entry).
3. Daily work in other modules posts entries by itself: sales invoices, supplier invoices, receipts, payments, stock moves, payroll.
4. The accountant adds manual entries for accruals, prepayments and adjustments.
5. At month end: reconcile banks, count cash, run depreciation, revalue currencies.
6. Soft-close the month so only accountants can post. Review the trial balance.
7. Close the month.
8. At year end: post adjustments in period 13 if used, run the closing entry, close the year.

## Documents and their states

All documents in ProERP share three main states:

| State | Arabic word on screen | Meaning |
|---|---|---|
| Draft | مسودة | Can be edited or deleted. No effect on accounts or stock. |
| Posted | مُرحّل | Number given, entries posted. Cannot be edited. |
| Cancelled | ملغي | Reverse entries posted. Can be copied to a new draft (amend). |

A document in a closed period cannot be cancelled. You make a return or credit note dated in an open period.

| Document | Business states |
|---|---|
| Journal entry | Draft, posted, reversed |
| Receipt voucher, payment voucher | Draft, posted, cancelled |
| Cash transfer, cash count | Draft, posted |
| Cheque received | Received, deposited, collected, bounced; or endorsed, returned, cashed |
| Cheque issued | Issued, cleared, cancelled, bounced |
| Period | Open, soft closed, closed |
| Fixed asset | Draft, in service, disposed |

## Key reports

Every number in a report opens the documents behind it.

| Report | Notes |
|---|---|
| Trial balance | Opening, movement and closing; choose the tree level |
| General ledger and account statement | Per account, with running balance |
| Income statement | Monthly columns, against last year, against budget |
| Balance sheet | |
| Cash flow statement | Indirect method |
| Changes in equity | |
| Customer and supplier statements | |
| Receivables and payables ageing | |
| Profit and loss per cost center | |
| Bank reconciliation | |
| Cheque portfolio by due date | |
| Fixed asset register | Both books |
| Budget against actual | |

## Settings

- Chart style (Egyptian unified or IFRS style).
- Fiscal year start and time zone (Cairo by default).
- Base currency and allowed currencies.
- Number series per journal.
- Lock dates per module.
- Default accounts per company, branch, item group and party.
- Cost center rule per account.
- Budget control level.

## Limits

- No LIFO costing (not allowed by accounting standards).
- Consolidation of several companies with eliminations: report-level only if needed in the first release; full consolidation in a later release.
- Automatic expected-credit-loss calculation: later release.
- Bank statement import uses Excel and CSV. Bank standard formats (MT940, camt.053) come in a later release.
- Corporate income tax is not calculated. The system reminds you of the return date only.

## Status

| Part | Status |
|---|---|
| Egyptian unified chart, journals, fiscal years and periods, manual entries, posting and reversal, trial balance, general ledger, income statement, balance sheet, customer and supplier balances | In the demo build |
| Receipt and payment vouchers with oldest-first allocation | In the demo build |
| Cost centers and dimensions, currencies and revaluation, ageing, cash flow, bank reconciliation, gateway clearing, cheques, fixed assets, budgets, period 13 and year-end close | First release (v1) |
| Group consolidation with eliminations, expected credit loss, bank standard statement formats | Later release |
