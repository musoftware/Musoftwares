# Purchasing and Suppliers

The purchasing module takes you from a purchase request to a paid supplier invoice, with supplier quotations, purchase orders, goods receipts, three-way matching, withholding tax, returns and landed costs that raise the true cost of your stock.

## Purpose

Purchasing protects your money. ProERP makes sure you pay only for what was ordered and received, at the agreed price, and that import costs such as freight and customs end up in the item cost, not lost in general expenses.

## Features

### Suppliers

Suppliers use the same party record as customers (see the sales chapter). Supplier-specific fields:

- Payable account (own or default).
- Withholding category, and "exempt until" date with a reason.
- Payment terms and supplier reference.
- Currency for foreign suppliers.
- Preferred supplier per item and warehouse, with lead time (used by reorder suggestions).

### Purchase requests

- Any allowed employee can request items, with the date they are needed.
- Approval by role and by amount, set as approval steps.
- Approved requests become requests for quotation or purchase orders in one click.
- Reorder suggestions from stock create draft purchase requests.

### Requests for quotation and supplier quotations

- Send one request to several suppliers.
- Record each supplier's prices and dates.
- **Compare screen**: suppliers side by side per line, choose the best per line.
- The chosen quotation becomes a purchase order.

### Purchase orders

- Supplier, supplier reference, expected date, delivery terms (Incoterm) and currency.
- Budget check when the budget module is on.
- Approval steps by amount.
- Partial receipt and partial billing allowed.

### Goods receipts

- Quantity received and quantity rejected per line.
- Batch number and expiry date for batch items; serial numbers for serial items.
- Receipt into any warehouse the user may use.
- Stock and cost update on posting.

### Supplier invoices

- Can be made from a purchase order, a goods receipt, or directly.
- Can move stock directly (short flow), for shops that buy and receive at once.
- **Three-way match**: billed quantity cannot exceed received quantity; billed price must be within a price tolerance you set (percent).
- Withholding lines calculated by the supplier's category, above the legal limit.
- VAT input posted to the input VAT account.
- Due dates from payment terms; payment vouchers settle the oldest invoice first unless you choose.

### Purchase returns and debit notes

- Return goods to the supplier, referring to the receipt or invoice.
- Debit note for price corrections.

### Landed costs

- A landed cost document links one or more goods receipts to extra costs: freight, customs, clearance, insurance and other costs, each optionally linked to its own supplier invoice.
- Split methods: by quantity, value, weight, volume or manual.
- ProERP raises the unit cost of the received lines. The part of the goods already sold goes to cost of goods sold, so the books stay right.

## Main workflow (full flow)

1. A storekeeper or the reorder list creates a purchase request.
2. The manager approves it (by amount and role).
3. The buyer sends a request for quotation to three suppliers and records their offers.
4. The compare screen picks the best offer. It becomes a purchase order.
5. The order is approved and sent to the supplier.
6. Goods arrive. The storekeeper posts a goods receipt with batches and expiry dates. Rejected quantity is recorded.
7. The supplier invoice arrives. The accountant makes it from the receipt. ProERP checks quantity and price against the order and receipt.
8. Freight and customs invoices arrive. The accountant posts a landed cost document to add them to the item cost.
9. Payment voucher pays the supplier, with withholding tax deducted.
10. At quarter end, the Form 41 list shows all withholding per supplier.

Short flow for shops: one supplier invoice that moves stock and posts accounts at once.

## Documents and their states

| Document | States |
|---|---|
| Purchase request | Submitted, approved, ordered; or rejected |
| Request for quotation and supplier quotation | Sent, quoted, closed |
| Purchase order | Confirmed, partly received, partly billed, done |
| Goods receipt | Done |
| Supplier invoice | Unpaid, partly paid, paid |
| Purchase return, debit note | Posted |
| Landed cost | Posted |

All documents also have the general states: draft, posted, cancelled.

## Key reports

| Report | Use |
|---|---|
| Purchases by supplier, item, branch | Spending view |
| Open purchase orders | What is still expected |
| Receipts not billed | Goods received without a supplier invoice |
| Supplier statement and payables ageing | What you owe and when |
| Price history per item and supplier | Negotiation |
| Form 41 list | Quarterly withholding |
| Budget against actual against committed | When budgets are on |

## Settings

- Flow preset (short or full).
- Approval steps and amount limits for requests and orders.
- Price tolerance for three-way match.
- Default landed cost split method.
- Withholding categories and limits.
- Number series per branch.
- Who may receive into which warehouse.

## Limits

- Supplier portal (suppliers entering their own quotations online) is not part of the first release.
- Bins and multi-step put-away inside a warehouse are in a later release (see the stock chapter).

## Status

| Part | Status |
|---|---|
| Supplier invoice that moves stock and posts accounts with VAT input; payment vouchers with oldest-first allocation | In the demo build |
| Purchase requests, requests for quotation and compare screen, purchase orders, goods receipts, three-way match, withholding lines, purchase returns, debit notes, landed costs, approval steps | First release (v1) |
