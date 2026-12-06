# Sales and Customers

The sales modules cover customers, prices, quotations, orders, deliveries, invoices, returns, credit control, van sales and sales commissions, and every posted sale updates stock, customer balance, tax and accounts at once.

## Purpose

Sales should be fast at the counter and safe for the accountant. ProERP gives a short flow by default (the invoice moves the stock) and a full flow when your work needs it (quotation, order, delivery, invoice). Prices, discounts and credit limits are checked on the server every time, so no screen or API call can skip them.

## Customers and suppliers

ProERP keeps **one record per person or company**. The same record can be a customer, a supplier or both.

- Type: company, person or foreign.
- Arabic and English names.
- Tax registration number and national ID (stored encrypted; searchable by exact match).
- E-invoice receiver type (business, person, foreign), filled from the type.
- Phone in international form, unique per company. The phone is also the WhatsApp match key.
- WhatsApp consent with date and source.
- Customer group (a tree), with its own credit limit and price list.
- Price list, payment terms, credit limit and maximum overdue days.
- Own receivable and payable accounts, or the defaults.
- Withholding category and "exempt until" date.
- Salesperson, governorate, city and sales route.
- Contacts and addresses. Addresses keep governorate, city, street and building number for the e-invoice.
- **Payment terms** with several lines (for example 50% now, 50% after 30 days).
- A party that is both customer and supplier can be settled with a netting entry.

## Prices and discounts

- **Price lists** per currency, with valid-from and valid-to dates.
- Prices per item and unit, with **quantity breaks** (minimum quantity).
- Price lookup order: the customer's price list, then the customer group's list, then the default list, then the item's base price.
- Line discount (percent or amount) and document discount. The document discount is spread over lines for VAT and the e-invoice.
- **Maximum discount per role.** A bigger discount needs approval.
- Special pricing rules (for example "buy 10, get 1 free" for one customer group) are written as a short Qayd rule, not as more settings.

## Sales documents

| Document | Use |
|---|---|
| Quotation | Price offer with a valid-until date |
| Sales order | Confirmed order with delivery date, sales channel (shop, phone, WhatsApp, van, online) and salesperson |
| Delivery note | Goods leave the warehouse, with batch and serial numbers |
| Sales invoice | The legal invoice; can move stock directly |
| Sales return | Goods come back, referring to the invoice line, with a reason |
| Credit note and debit note | Money corrections; sent to the ETA as e-invoice types |

### Flow presets

Your template chooses one preset per company. Your admin can change it.

| Preset | Steps | Fits |
|---|---|---|
| Invoice only | Invoice (moves stock) | Shops, counters |
| Order and invoice | Order, then invoice (moves stock) | Phone and WhatsApp orders |
| Full | Quotation, order, delivery note, invoice | Distributors, project sales |

## Main workflow (full flow)

1. Create a quotation, print it or send it by WhatsApp or email.
2. When the customer accepts, convert it to a sales order in one click. Lines are copied; nobody retypes.
3. ProERP checks the credit limit. If the customer is over the limit, the order goes **on hold**.
4. A user with the credit override permission can release it, with a written reason that is logged.
5. The storekeeper makes the delivery note from the order and picks batches or serials.
6. The accountant makes the invoice from the delivery or the order. Partial deliveries and partial invoices are allowed.
7. Posting the invoice: number given, VAT calculated, journal entry posted, e-invoice queued.
8. A receipt voucher settles the invoice. With no choice, it settles the oldest invoice first.
9. A return refers to the original invoice line. It brings stock back to the chosen warehouse and creates a credit note.

Every document shows a "related documents" panel: what it came from, what was made from it, stock moves, the journal entry, messages and attachments.

## Credit control

- **Credit exposure** = unpaid invoices + confirmed orders not delivered yet + post-dated cheques not cleared yet.
- Over the credit limit or over the maximum overdue days: the order goes on hold.
- Release needs the "override credit" permission and a logged reason.
- Bounced cheque history is shown on the customer.
- A Qayd rule can add your own checks (for example block sales to a customer with a bounced cheque this month).

## Document states

| Document | States |
|---|---|
| Quotation | Sent, accepted, expired, lost |
| Sales order | Confirmed, partly delivered, partly invoiced, done; on hold (credit) |
| Delivery note | Ready, done |
| Sales invoice | Unpaid, partly paid, paid; overdue is calculated by due date. The e-invoice state is shown on its own. |
| Sales return | Received, credited |
| Credit and debit note | Posted |

All of them also have the general states: draft, posted, cancelled.

## Van sales

For distributors whose reps sell from a van, with or without internet. Works in the ProERP Mobile app.

- **Routes** per sales rep, with a van warehouse, days of the week and the customer order on the route.
- **Trips**: the van is loaded from the main warehouse, the stock on the van is recorded.
- **Visits**: check-in with GPS location, result (sold, order, no sale with a reason), photo.
- Offline invoices and collections on the phone, with receipts printed on a Bluetooth printer.
- Each phone has its own number series, so numbers never clash.
- When the phone syncs, the server checks prices and credit limits again and flags any conflict.
- **Settlement** at the end of the day: stock returned, cash expected against cash handed, the difference recorded.

Trip states: planned, loaded, on route, unloading, settled.

## Sales commissions

- **Commission rules** per salesperson or role, based on invoiced or collected money, per item group, with rates and tiers.
- **Monthly commission statement**: calculated, approved, paid.
- The statement feeds payroll (for employees) or a supplier invoice (for outside agents).

## Key reports

| Report | Notes |
|---|---|
| Sales by item, customer, salesperson, branch, day | With drill-down to invoices |
| Gross profit | Per item, customer, invoice; hidden from roles that cannot see cost |
| Customer statement and ageing | |
| Orders not delivered, deliveries not invoiced | |
| Credit exposure per customer | |
| Van trip settlement | |
| Commission statement | |

## Settings

- Flow preset per company.
- Price lists and lookup order.
- Maximum discount per role and approval rules.
- Credit limit rules, overdue days and who may override.
- Return rules (return without reference needs a permission; return reasons).
- Payment allocation (oldest first by default).
- Number series per branch and document.
- Commission basis per rule.

## Limits

- Marketing automation and lead scoring are not part of the core. See the CRM chapter for what is included.
- Links to online store platforms are mostly in a later release (see the API and integrations chapter).

## Status

| Part | Status |
|---|---|
| Customers and suppliers (basic fields), items, sales invoice that moves stock and posts accounts, receipt vouchers with oldest-first allocation | In the demo build |
| Full party fields, price lists and quantity breaks, discounts with approval, quotations, orders, delivery notes, returns, credit and debit notes, credit control, related documents panel | First release (v1) |
| Van sales with the mobile app, sales commissions | First release (v1) |
