# Roles and Permissions

ProMarket gives each person exactly the access their job needs: platform staff roles with permissions you can take away, store owners and store employees with their own permissions, and separate sign-in for every app. Important actions are logged.

## Purpose

A support agent should help a customer without touching settlements. A store cashier should handle orders without seeing the store's money. And a mistake in permissions should only ever reduce access, never add it.

## Platform staff roles

| Role | Typical use |
|---|---|
| Owner | Everything, including staff and permissions. Never restricted. |
| Admin | Runs the whole platform day to day |
| Operations | Orders, dispatch, stores and couriers |
| Support | Customers, complaints and chats |
| Finance | Settlements, withdrawals, the ledger and finance reports |

## Staff permissions

The role sets what a staff member can reach. The owner can then take away any of these permissions from one person:

| Permission | Allows |
|---|---|
| Manage orders | Cancel, change status, reassign couriers |
| Refund | Refund customers and give wallet credits |
| Manage customers | Block and unblock customers |
| Manage stores | Create, suspend and verify stores; onboarding |
| Store commission | Change a store's commission |
| Approve catalogue | Approve or reject products |
| Manage couriers | Approve couriers, set cash limits |
| Courier cash | Record cash deposits, pay couriers |
| Settlements | Approve, pay or hold settlements |
| Ledger | Ledger adjustments and reversals |
| Moderate reviews | Hide and restore reviews |
| Marketing | Coupons, banners, surge rules |
| Broadcasts | Send push broadcasts |
| Content | Legal pages, notification texts, cancel reasons |
| Settings | Platform settings, zones, feature switches |
| Reports | Reports and exports |
| Open accounts as the user | Open a store, courier or customer account for support |

These 17 permissions are deny-only: taking one away always reduces access, and no permission can give more than the role allows. The server checks every permission on every request, and an automatic test fails if any action is left unchecked.

## Store roles and permissions

| Role | Access |
|---|---|
| Store owner | Everything in the store. Never restricted. |
| Store employee | What the owner leaves on |

The store owner can take away any of these from an employee:

| Permission | Allows |
|---|---|
| Orders | Accept, prepare, hand over and edit orders |
| Phone and walk-in orders | Enter phone or walk-in orders |
| Catalogue | Products, categories and stock |
| Marketing | Coupons, offers, flash sales, ads, banners, videos |
| Reviews | Read and answer reviews |
| Finance | Balance, statements, reports, withdrawals |
| Settings | Store profile, hours, delivery areas, own couriers |

Whether stores may add employees and their own couriers is set by the owner: for all stores, only for stores you allow, or for none.

## Separate apps, separate sign-in

- The customer, store, courier and admin sides each sign in with their own app. A token from one never works in another.
- Staff sign in with a password. SMS-only sign-in for staff is off unless you turn it on.
- Two-factor login with an authenticator app for staff **(optional)**.
- Signing out ends that session on the server. "Sign out of all devices" ends every session.

## Logs

- **Audit log**: who changed what and when, with the value before and after, for settings, commissions and other important records.
- **Security log**: sign-ins, failed sign-ins and other security events.
- Every change of a store's commission is kept with who changed it and why.
- Compensation limits per role (see the chapter "Payments and wallet").

## Status

| Part | Status |
|---|---|
| Staff roles, 17 permissions, store employee permissions, separate sign-in per app, audit log, security log, two-factor login | In the demo build |
