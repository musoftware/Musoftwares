# The Store App and Store Panel

The store app and the store panel are where each store takes orders, manages its products and stock, runs its own offers and follows its money. The app runs on Android and iOS; the panel has the same main tools in a browser, plus a kitchen view.

## Purpose

A store must never miss an order. The store app rings like an alarm until the order is accepted or rejected, and every other tool the store needs is one tap away.

## Features

### The order board

- A live board of new, preparing and ready orders.
- A new order rings on the alarm sound and vibrates every few seconds, even with a low notification volume, and a large banner stays on top until someone accepts or rejects it. "Silence" mutes only the orders already showing; a later order rings again.
- With the app closed, orders arrive as high-importance push messages shown on the lock screen **(needs account: push)**.
- Accept, or reject with a reason.
- Edit the order items (for example, an item is out of stock). The customer is told of the change.
- Mark the order ready. A courier offer goes out at once.
- For pickup orders, hand the order to the customer with the pickup code.
- Repeated reminders for orders that nobody handles, and for orders past their preparation time.
- Pharmacy: review the prescription, approve or reject.

### Products and stock

- Products, categories, stock, sizes and add-ons.
- Excel import and export of products.
- Approval by the platform before new products or price changes go live, when the owner turns it on.
- Shared master catalogue: copy ready products instead of typing them **(optional)**.
- Barcode scanner in the app **(optional)**.
- AI product assistant that fills product text from a photo **(optional, needs a paid AI key)**.

### Store settings

- Store status: open, busy or closed, and temporary close.
- Opening hours.
- VAT rate of the store (from the rates the owner allows: 0%, 5% or 14% by default).
- Order options: pickup and scheduled orders.
- Packaging fee **(optional)**.
- Own delivery areas and fees **(optional)**.

### The store's own marketing

- Coupons, within the limits the owner sets (default: up to 50%, up to 100 EGP, 10 active at once).
- Buy X get Y, bundles and flash sales.
- Banners in the store page.
- Sponsored ads, stories and videos **(optional)**.

### Money

- Balance, statements, and withdrawal requests (default minimum 100 EGP, with a 48-hour hold on new money).
- Settlement statements as PDF.
- Reports, best sellers and order history.
- Store funnel: views, carts and orders **(optional)**.

### Reviews and followers

- Read customer and product reviews and reply to them.
- See followers.
- A printable store QR code that opens the store page.

### Team

- Staff accounts with permissions. The store owner can take away any of these from an employee: handle orders, enter phone and walk-in orders, manage the catalogue, run marketing, reply to reviews, see finance, change store settings.
- The store's own couriers, who use the courier app for this store's orders **(optional per store)**.
- Phone and walk-in orders entered by the store **(optional)**.
- Kitchen ticket printing for new orders **(optional)**.
- Subscription plans instead of commission **(optional)**.

## Main workflow

1. A store joins from the website or the admin adds it. The admin reviews it in the onboarding queue and activates it.
2. The store adds its products (by hand or from Excel), opening hours and settings.
3. The store opens. New orders ring on the board.
4. Staff accept, prepare and mark ready.
5. A courier picks up the order. A store that delivers itself assigns one of its own couriers.
6. After delivery, the store's share is added to its balance.
7. The store withdraws, or receives its money in the next settlement.

## Rules that protect the marketplace

| Rule | Default |
|---|---|
| Time to accept a new order | 120 seconds, then operations are alerted |
| Unaccepted order cancelled automatically | After 15 minutes |
| Cancel rate warning | 10% over 30 days (from 20 orders) |
| Cancel rate automatic suspension | 25% over 30 days (from 20 orders) |
| Store may cancel or edit orders, reply to reviews, self-register | On, each one a switch |

The owner can change each value in the admin settings, and can set a different value for one store.

## Status

| Part | Status |
|---|---|
| Order board with alarm, products, stock, settings, offers, money, reviews, team, store panel with kitchen view | In the demo build |
| Push for orders while the app is closed | First release (v1), with your push account |
| Kitchen printing, barcode scanner, master catalogue, phone orders, ads, stories, videos, subscription plans | In the demo build (optional) |
| AI product assistant | In the demo build (optional, needs a paid AI key) |
