# The ProERP Link

ProMarket can send its accounting to ProERP, our full ERP, so your accountant gets real sales invoices, purchase invoices, receipts and payment vouchers for every order and payout. The link is optional and off by default. ProERP is sold separately at its own price.

## Purpose

ProMarket keeps its own ledger, statements and finance reports, and that is enough for many platforms. When your accountant wants full books, VAT returns and one place for all the company's accounts, the link fills ProERP for you, with no typing and no double entries.

## When it is off

Nothing changes. ProMarket keeps its own ledger, statements and finance reports. You can turn the link on at any time later.

## What each event makes in ProERP

| ProMarket event | ProERP document | Party | Amount |
|---|---|---|---|
| Order delivered | Sales invoice, posted | Customer | One line per product (after discounts), the delivery fee, the service fee, the packaging fee, the store's VAT and the tip. The lines add up to the order total, and the remarks list the discounts. |
| Order delivered | Purchase invoice, posted | Store | The store's share: goods, packaging, store VAT and store-delivered fees, less the store's discount and your commission |
| Order delivered by a platform courier | Purchase invoice, posted | Courier | The courier's delivery pay, and the tip if any |
| Order delivered, paid by cash, card, wallet, Fawry or transfer | Receipt voucher, posted | Customer | The order total less the part paid from the in-app wallet |
| Refund after delivery | Credit note, posted, linked to the order's invoice | Customer | The refunded amount |
| Store payout | Payment voucher, posted | Store | The amount paid |
| Courier payout | Payment voucher, posted | Courier | The amount paid |
| Customer wallet top-up | Receipt voucher, posted (an advance) | Customer | The amount topped up |

Customers, stores and couriers are created in ProERP as parties the first time they appear, and reused after that. The lines use a few service items (not stock items) that the link creates once.

## What is not sent, on purpose

| Event | Why |
|---|---|
| Order cancelled or refunded before delivery | No invoice was made: revenue is booked at delivery |
| A courier hands collected cash to the platform | An internal move between cash boxes; book it in ProERP as a cash transfer if you track it there |
| Correction journals | Fix the same mistake by hand in ProERP |
| The store's part of a refund, and weeks where a store owes the platform | They need a purchase return in ProERP; record them by hand for now |
| Subscriptions, memberships, cashback, points, referral and top-up bonuses, gateway fees | Platform income and costs that the accountant books from ProMarket's reports |

## Accounts

ProMarket sends no account codes. ProERP picks the accounts from its own setup: sales income and the customer's receivable for sales invoices, the expense and the supplier's payable for purchase invoices, and the cash or bank account for vouchers. The accountant can set the income or expense account of each service item once, in ProERP, after the first sync.

Keep the tax code of these items as zero or exempt. ProMarket sends final amounts, so a 14% tax code on them would add VAT twice.

## How it stays safe

- Each money journal that matters to ProERP is queued in the same database step as the journal itself. A journal is never lost and never queued without being booked.
- A worker sends the queue every 20 seconds.
- Each document carries its own key, so if the connection drops halfway, sending again never makes a second document.
- If ProERP is busy or down, the row is retried after 1 minute, 5 minutes, 30 minutes, 2 hours, then every 6 hours, up to 12 tries. Errors that a retry cannot fix (a wrong key, a validation error) stop with the reason shown.
- A status command shows the queue and the last failures, and a retry command sends failed rows again after the cause is fixed.

## Turning it on

1. In ProERP, create an integration user with a role that may create and post parties, items, sales invoices, credit notes, purchase invoices, receipt vouchers and payment vouchers, and an API key for it.
2. In ProMarket's server settings, turn the link on and enter the ProERP address (HTTPS) and the API key. The server refuses to start if a value is missing.
3. Restart. Journals from that moment on are sent. Older journals are not sent; enter opening balances in ProERP.

To turn it off, switch it off and restart. Rows already queued stay and are sent if you turn it on again.

## Status

| Part | Status |
|---|---|
| Sales invoices, purchase invoices for stores and couriers, receipt vouchers, payment vouchers, wallet top-ups, parties and service items, queue, retries, status and retry commands | First release (v1) |
| Credit notes for refunds after delivery | First release (v1) |
| The store's part of refunds and negative store weeks sent as purchase returns | Later release |
| ProERP itself | Sold separately at its own price |
