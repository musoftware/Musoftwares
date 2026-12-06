# Stock and Warehouses

The stock module tracks every item in every warehouse, with units and barcodes, batches and expiry, serial numbers, transfers, counts and adjustments, and keeps the stock value in the accounts equal to the stock report at all times.

## Purpose

Your stock is money on shelves. ProERP records every move in a ledger that is never edited, keeps balances per warehouse and batch, and values stock by moving average (or FIFO where you choose). The inventory account in the balance sheet always equals the stock valuation report.

## Features

### Items

- Code, Arabic and English names, group (a tree), brand.
- Type: stock item, service, kit, consumable.
- Base unit and other units with a conversion factor (for example box = 10 strips = 100 tablets).
- Default purchase unit and default sales unit.
- **Many barcodes per item**, one per unit if needed.
- **Scale barcodes**: the scale label prefix is a setting, so the price or weight is read from the label.
- Batch tracking, expiry tracking with shelf life in days, serial tracking.
- Sales and purchase tax codes, income and expense accounts (or from the item group).
- E-invoice fields: item type (GS1 or EGS), item code, unit type, product class code.
- Minimum quantity for alerts.
- **Kits**: an item made of other items, sold as one line. The components leave stock.
- Company-specific accounts when you run several companies.

### Warehouses

- Many warehouses per branch.
- Warehouse types: normal, transit, damaged, van, consignment, scrap, project site.
- **Negative stock policy per warehouse**: block, or allow with a warning. Batch and serial items can never go negative.
- Van warehouses linked to an employee (for van sales).

### Stock ledger and balances

- Every movement writes one line in the stock ledger: item, warehouse, batch, serial, quantity in or out, unit cost, value, source document. Ledger lines are never edited or deleted.
- Balances per item, warehouse and batch are updated in the same step as the ledger, with locks that stop two users from selling the last unit at the same time.
- Reserved quantity for confirmed orders.

### Costing

- **Moving weighted average** per company by default.
- **FIFO** per item group as an option.
- **Specific cost per serial** as an option (for expensive serial items).
- No LIFO.
- The method is locked after the first move of an item.
- Cost is kept per company, so transfers between warehouses keep the same cost.
- If an item went negative and then a receipt arrives, ProERP corrects the cost and posts the difference to cost of goods sold.
- Landed costs raise the cost of received goods (see the purchasing chapter).
- Back-dated moves into closed periods are blocked. There is no mass re-posting that changes old figures.

### Batches and expiry

- Batch number, manufacturing date, expiry date and supplier per batch.
- **First expiry, first out**: the system proposes the batch that expires first.
- Near-expiry list and expired stock report.
- Returns of expired goods to suppliers.
- A Qayd rule can block selling batches that expire within N days (see the Qayd chapter for an example).

### Serial numbers

- Serial per unit with status: in stock, sold, returned, in repair, scrapped.
- Warranty end date and the customer who bought it.
- Full history per serial.

### Transfers

- Direct transfer between two warehouses of the same branch.
- **Transfer through transit** between branches: dispatched, then received. If the received quantity differs, the transfer closes as "received with difference" and the difference is recorded.

### Stock counts

- Count per warehouse, with a scope filter (for example one item group).
- **Blind count**: counters do not see the expected quantity.
- The system takes a snapshot of expected quantities at the start.
- Counting can be done on a phone with the camera as a barcode reader (ProERP Mobile).
- Review screen shows differences, then posting creates the adjustment entries.

### Adjustments

- Stock adjustment with a reason (damage, loss, found, sample) and lines.
- Posts the stock move and the journal entry.

### Reorder

- Reorder rule per item and warehouse: minimum, maximum, order multiple, preferred supplier and lead time.
- Default is manual: a "to reorder" list shows items under the minimum, and creates draft purchase requests.
- Suggested quantity = maximum minus forecast, rounded up to the multiple.

## Main workflow

1. Set up warehouses per branch and their negative stock policy.
2. Import items with units, barcodes and opening stock from Excel.
3. Goods come in by goods receipts or supplier invoices.
4. Goods go out by delivery notes, sales invoices, POS sales or production.
5. Move goods between branches with transfers through transit.
6. Count stock each month or quarter with blind counts; post differences.
7. Watch the near-expiry list and reorder list each week.
8. At month end, compare the inventory account with the stock valuation report. They match by design.

## Documents and their states

| Document | States |
|---|---|
| Stock transfer | Dispatched, received, received with difference |
| Stock count | Counting, review, posted |
| Stock adjustment | Draft, posted, cancelled |
| Serial | In stock, sold, returned, in repair, scrapped |

## Key reports

| Report | Use |
|---|---|
| Stock balance and value | Per warehouse, item group, batch |
| Item movement card | Every move of one item, with running balance |
| Slow and dead stock | Items with no sales for a period |
| Reorder suggestions | Items under minimum |
| Near expiry and expired | By days left |
| Count differences | After each count |
| Serial history | Where every unit went |

## Settings

- Costing method per company and item group.
- Negative stock policy per warehouse.
- Scale barcode prefixes.
- Units and conversion factors.
- Reorder rules.
- Blind count on or off.
- Days before expiry to warn or block.

## Limits

- Bins (shelf locations inside a warehouse) are off by default in the first release. Multi-step picking and put-away come in a later release.
- A quality inspection module comes in a later release.
- Offline stock in POS warehouses may go negative with a warning (never for batch or serial items), so cashiers can keep selling when the internet drops.

## Status

| Part | Status |
|---|---|
| Items and item groups, warehouses, stock ledger, balances, moving average cost per company, negative stock blocked per warehouse, stock balance and item movement reports | In the demo build |
| Units and barcodes, scale labels, kits, FIFO and serial costing, batches and expiry, serials, transfers through transit, blind counts, adjustments, reorder | First release (v1) |
| Bins with multi-step picking, quality module | Later release |
