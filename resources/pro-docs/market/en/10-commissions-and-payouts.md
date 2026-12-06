# Commissions, Ledger and Payouts

This chapter explains how ProMarket earns money for you, how every pound is kept in a double-entry ledger that can never be edited, and how stores and couriers are paid.

## Purpose

You, your stores and your couriers must all trust the numbers. Each one can see a statement that adds up, and nobody can quietly change the past.

## Where the platform's money comes from

| Income | How it is set |
|---|---|
| Commission on the store's goods | Per business type, with a different rate for any store |
| Delivery fee | When a platform courier delivers (see the chapter "Zones and delivery fees") |
| Commission on store delivery fees | When a store delivers itself (default 10%) |
| Service fee | Per order, per business type |
| Store subscription plans **(optional)** | Instead of commission, for a monthly price |
| Ads and sponsored places **(optional)** | Paid by stores |

Costs booked against it: discounts the platform pays, courier pay, gateway fees and refunds the platform bears.

## Commission rules

- Each business type has a default commission, a minimum and a maximum. A store's own rate must stay between them.
- Every change of a store's rate is recorded with who changed it and why.
- **Commission base**: after the store's own discounts (default), or after all discounts. Platform-paid discounts never lower the store's commission by default.
- **Commission mode**: taken from the store's money (default), or added on top of the store's prices so that the store gets its price in full.
- Each order keeps the rate and rules it was placed with, so a change only affects new orders.
- A store on an active subscription plan pays no commission per order **(optional)**.

## The ledger

- Every money movement is a journal with equal debits and credits.
- Entries can never be edited or deleted. The application never updates them, and the database itself rejects any change. A mistake is fixed with a new reversal or adjustment journal.
- Money is kept in whole piasters, so there are no rounding errors.
- Each store and each courier has an account. The balance is what the platform owes them.
- The admin panel has an integrity check that confirms every journal balances and no running balance drifts.

## A worked example

A customer orders goods for 500 EGP. The store gives a 20 EGP discount and a platform coupon gives 10 EGP. Delivery is 30 EGP and the service fee is 5 EGP. The commission is 10% and the commission base is set to "after all discounts" (470 EGP), so 47 EGP. With the default base (after the store's discount only) it would be 10% of 480, so 48 EGP.

| Line | Amount |
|---|---|
| Customer pays | 500 − 20 − 10 + 30 + 5 = 505 EGP |
| Store receives | 500 − 20 − 47 = 433 EGP |
| Platform keeps before costs | 505 − 433 = 72 EGP |

From the 72 EGP, the platform then pays the courier and the gateway fee. The ledger books all of this at delivery, and each party's statement shows its part.

## Store settlements

- Stores are paid in settlements: daily, weekly (default, Monday to Sunday, Cairo time) or monthly.
- Each settlement lists the orders and entries it covers, with a PDF statement.
- Finance staff approve, pay or hold a settlement.
- A week where the store owes the platform (for example, after refunds the store bears) is carried to the next week by default, or turned into a statement to collect by hand.
- Stores can also ask for a withdrawal between settlements (default minimum 100 EGP, with a 48-hour hold on new money).
- Automatic payouts can pay due settlements without a click.

## Courier payouts

- The courier's pay per order: fixed (default 25 EGP), by distance, or a percent of the delivery fee, with a minimum and a maximum, and optionally never more than the delivery fee.
- Tips belong to the courier in full.
- Couriers ask for withdrawals (default minimum 100 EGP) or get a weekly automatic payout **(optional)**.
- Cash the courier collected is netted: what the courier holds is deducted from what the platform owes.

## Statements

- Store statements as PDF. The PDF uses English with Latin digits; the Arabic statement is shown on screen from the same data.
- Courier earnings and history in the app.
- Excel export of the ledger and statements.

## With ProERP

When the ProERP link is on, every delivered order, refund and payout also makes documents in ProERP. See the chapter "The ProERP link".

## Status

| Part | Status |
|---|---|
| Commissions, commission base and mode, ledger, integrity check, settlements, withdrawals, automatic payouts, courier pay formulas, statements | In the demo build |
| Store subscription plans, ads | In the demo build (optional) |
| Arabic PDF statement | Later release (Arabic is on screen today) |
