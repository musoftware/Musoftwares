# Point of Sale (POS)

The ProERP point of sale runs in the browser on any PC or tablet, keeps selling when the internet drops, issues the Egyptian e-receipt with a QR code, and closes each cashier shift with a counted cash drawer and one clean journal entry.

## Purpose

A shop cannot stop selling because the internet is down. The ProERP POS keeps a copy of items, prices and customers on the device, sells offline, builds the e-receipt on the device in the right order, and sends everything when the connection comes back. The manager sees each shift, each cash move and each difference.

## Features

### Selling

- Works in a modern browser on a PC, laptop or tablet. It can be installed like an app.
- Item search by name or code, in Arabic or English, ignoring letter variants.
- Barcode scanner support, including **scale labels** with weight or price.
- Units (piece, box) and their barcodes.
- Quantity, line discount and document discount within the cashier's limit; above it a supervisor approves.
- Customer selection (optional), with buyer fields when the e-receipt requires them.
- **Parked sales**: hold a sale and serve the next customer.
- Payments: cash, card, wallet and other methods set per POS profile; split payment over several methods.
- Change calculation.
- Void before payment is free. Returns after payment need a permission.

### Offline work

- Items, prices, barcodes, customers, tax codes and promotions are stored on the device and refreshed every few minutes when online.
- Every sale gets its own unique id on the device and a device receipt number (for example POS2-000123), so replaying never creates duplicates.
- A shift can be opened offline if the device is registered and its last sync is less than 24 hours old.
- Stock in POS warehouses may go negative offline, with a warning. Batch and serial items never go negative.
- The device never clears its queue until the server confirms it received the sales.

### E-receipt

- The device builds each e-receipt in the tax authority format and links it to the device's previous receipt.
- The QR code is printed from local data, offline.
- A visible counter shows "N receipts not sent". Warning at 12 hours, manager alert at 20 hours.
- The server sends receipts per device in chain order.
- Buyer name and ID are requested when the buyer is a business or the receipt reaches 150,000 EGP.
- Returns refer to the original receipt.

See the tax chapter for all e-receipt rules.

### Shifts and cash

- **Open shift** with opening cash.
- **Cash in and cash out** during the shift with a reason; amounts above a limit need a supervisor.
- **Close shift**: count by denomination (from 200 EGP down to 50 piasters), optional blind close (the cashier does not see the expected amount), supervisor approval when the difference is above the tolerance.
- Expected and counted amounts per payment method; difference recorded.
- The server posts **one summary journal entry per closed shift**, plus stock moves per item, not one entry per receipt.
- Reprints are logged.

### Printing

- Thermal receipts at 58 mm or 80 mm. The whole receipt is printed as an image, so Arabic always prints correctly on any printer.
- Two print paths, both included:
  - Browser print with a receipt-size page.
  - The **ProERP local agent** on the shop network for silent printing and opening the cash drawer, for busy shops.
- Receipt layout per POS profile: logo, header and footer text, QR code.

### Restaurant mode

Part of the Restaurant template, on the same POS:

- Tables and floor plan.
- Order rounds per table.
- **Kitchen display by station** (grill, drinks, desserts).
- Modifiers (no onion, extra cheese).
- Split bill.
- Service charge.
- Void log with manager PIN.
- End-of-day (Z) report.
- Recipe deduction: selling a dish takes its ingredients out of stock.

## Main workflow

1. The admin registers the POS device in ProERP and on the ETA portal and sets its POS profile (branch, warehouse, price list, payment methods, receipt layout, mode).
2. The cashier logs in and opens a shift with the opening cash.
3. The cashier sells: scans items, takes payment, prints the receipt with QR.
4. During the day: cash in, cash out, returns with permission, parked sales.
5. If the internet drops, selling goes on. The "not sent" counter grows. When the internet is back, it goes down to zero.
6. At the end of the shift, the cashier counts the drawer by denomination and closes the shift.
7. The supervisor approves any difference above the tolerance.
8. The server posts the shift summary to the accounts and the stock moves.

## Documents and their states

| Document | States |
|---|---|
| POS shift | Open, closing, closed, posted |
| POS order | Paid; returned (with reference) |
| Cash move | Recorded (in or out), approved where needed |
| E-receipt | Queued, submitted, valid, invalid |

## Key reports

| Report | Use |
|---|---|
| Shift close | Expected, counted and difference per method |
| Sales by cashier, device, hour | Performance |
| Voids and returns | Control |
| Reprints | Control |
| E-receipt queue per device | Tax deadline follow-up |
| Z report (restaurants) | End of day |

## Settings (POS profile)

- Branch, warehouse, price list.
- Payment methods.
- Receipt layout and paper width.
- Mode: retail or restaurant.
- Negative stock policy for offline work.
- Discount limits and supervisor approvals.
- Cash difference tolerance and blind close.
- Idle lock: POS sessions stay open longer (up to 8 hours) with a quick PIN unlock.

## Limits

- The POS runs in the browser. A desktop program version is not part of the first release; it can be added later if a buyer needs it.
- Silent printing and the cash drawer need the local agent on the shop network.
- Thermal printer models are checked before go-live. Native text printing (faster) is enabled only on printers we have certified.
- Accounting, reports and admin screens need a connection. Offline work covers selling, shifts and cash.

## Status

| Part | Status |
|---|---|
| Offline POS, shifts, cash moves, e-receipt chain, thermal printing, local agent | First release (v1) |
| Restaurant mode with kitchen display and recipes | First release (v1), with the Restaurant template |
| Desktop program version of the POS | Later release, only if needed |

Today, sales are entered in the desk sales invoice form, which is ready now.
