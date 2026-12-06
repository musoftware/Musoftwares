# The Admin Panel

The admin panel is the web control room of your marketplace: every order live, dispatch, stores, couriers, the catalogue, marketing, people, finance, reports and settings, in Arabic and English.

## Purpose

The owner and the staff must see what needs attention now and fix it in a few clicks, while every change to money and settings is checked and logged.

## Sections

### Dashboard

- Daily numbers: orders, sales, delivery times, completion and returning customers.
- Targets, with defaults of 92% completion, 45-minute delivery and 35% returning customers.
- Items that need attention: orders not accepted, orders with no courier, late orders, refund requests, transfers waiting for confirmation, couriers with overdue cash.
- A daily summary sent to operations in the evening (on by default).

### Orders

- All orders with filters, and the full details of each order: items, money, steps, courier, chat, photos and the delivery code check.
- Cancel, change status within the allowed steps, reassign a courier.
- Confirm InstaPay transfers.
- Refund requests: approve or reject, with the amount and who bears it.
- Phone orders entered by customer care for a caller **(optional)**.

### Live dispatch

- Unassigned, ongoing and problem orders on one screen.
- "Find another courier" sends an order back to automatic dispatch.
- Late-order targets per step (accept, prepare, pick up, deliver) **(optional)**.

### Catalogue

- Categories, units, brands and products.
- The approval queue for new products and price changes.
- Product reviews.
- Shared master catalogue **(optional)**.

### Stores

- The onboarding queue of new stores, and store accounts.
- Commission per store, featured stores, store reviews.
- Per-store overrides of settings.
- Open a store's account as that store, for support (a separate permission).

### Marketing

- Coupons: welcome, store, free delivery, percent or fixed, paid by the platform or by the store.
- Flash sales, buy X get Y, bundles, banners.
- App badges and a seasonal theme for the home screen.
- Push broadcasts with an image, a target and a schedule.
- Campaigns, ads, customer segments and video moderation **(optional)**.

### People

- Customers: wallet, points, blocking, contact inbox, newsletter.
- Couriers: approval, documents, cash limits, reviews.
- Staff: accounts, roles and permissions. See the chapter "Roles and permissions".

### Finance

- The double-entry ledger, with an integrity check.
- Store and courier withdrawals.
- Settlements (daily, weekly or monthly) with PDF statements, automatic payouts, cash collections and courier cash.
- Commissions, VAT reports, failed payments and refund issues.

See the chapters "Payments and wallet" and "Commissions and payouts".

### Reports

Transactions, profit, store and courier earnings, results by business type, best sellers, low stock, courier performance, delivery per zone, wallets and memberships, with Excel exports. See the chapter "Reports and exports".

### Settings

- **Zones**: zones on a map, sub-areas, delivery fees, surge fees. See the chapter "Zones and delivery fees".
- **Business types and commissions**: default, minimum and maximum commission per business type, service fee per type.
- **Taxes**: allowed VAT rates.
- **Orders**: accept time, cancel rules and reasons, scheduling, pickup, delivery code, prescriptions, reminders.
- **Feature switches**: every optional feature in this guide.
- **Website**: texts, home sections, legal pages, SEO per page, analytics tags (Google Analytics, Tag Manager, Meta Pixel).
- **Brand**: the city, the default map point, the site's headline texts.
- **Notifications**: which events go by push, SMS or email, and their texts.
- **Email**: the email server and email templates.
- **Security**: two-factor login for staff, SMS sign-in for staff, bot check on the website.
- **System**: system health, audit log, security log, app versions and maintenance message.

Every setting is checked before it is saved, and changes that affect money apply to new orders only.

## Status

| Part | Status |
|---|---|
| Dashboard, orders, dispatch, catalogue, stores, marketing, people, finance, reports, settings | In the demo build |
| Phone orders by customer care, campaigns, ads, segments, video moderation, late-order targets | In the demo build (optional) |
| Email sending, analytics tags | First release (v1), with your accounts |
