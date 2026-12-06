# Payments and Wallet

ProMarket takes cash on delivery, card, mobile wallets, Fawry, InstaPay transfers and an in-app wallet, and books every payment, fee and refund in the ledger. This chapter explains each method, the wallet, the cash flow choices and how failures are handled.

## Purpose

Customers should pay the way they like, and you should never lose a payment or send a refund twice. Every payment is checked with the gateway by the server, not trusted from the phone.

## Payment methods

| Method | How it works | Needs |
|---|---|---|
| Cash on delivery | The courier collects cash at the door | Nothing |
| Card | Payment page of the gateway | Paymob or Kashier account **(needs account)** |
| Mobile wallet | Payment page of the gateway | Paymob account **(needs account)** |
| Fawry | A payment code the customer pays at an outlet, before it expires | Paymob account **(needs account)** |
| In-app wallet | Paid from the customer's balance, alone or with another method | Nothing |
| InstaPay transfer | The customer transfers and uploads the receipt; staff confirm | **(optional)** |
| Installments with valU | Through Kashier at checkout, above a minimum order | **(optional, needs account)** |

Without a payment gateway, ProMarket works with cash and the wallet only.

## How an online payment is confirmed

1. The customer picks card, wallet or Fawry and confirms.
2. The order waits as "pending payment" (default 30 minutes).
3. The gateway sends a signed notice (webhook) to the server. The server checks it and moves the order on.
4. The app checks the order with the server and never trusts the redirect from the payment page.
5. If the time runs out, the order is cancelled. A payment that arrives late is booked and then refunded automatically.
6. A second charge on the same order is booked and refunded, and operations are alerted.

## The in-app wallet

- Each customer has a wallet with a full history.
- Money comes in from refunds, cashback, referral rewards and compensation from support.
- Top-up by card, with optional bonus tiers (for example, top up 500 and get a percent extra, up to a cap) **(optional, needs account)**.
- The wallet can pay the whole order or part of it.
- Support staff can add compensation within limits per role (by default 50 EGP for support and 200 EGP for operations; finance, admin and owner without a limit).
- A customer cannot delete the account while the wallet holds money.

## Cash flow choices

You choose how cash moves between couriers, stores and the platform:

| Mode | What happens |
|---|---|
| Platform collects (default) | The courier collects the customer's cash and deposits it with the platform. Stores are paid in settlements. |
| Pay the store at pickup, net **(optional)** | The courier pays the store its share in cash at pickup. |
| Pay the store at pickup, full **(optional)** | The courier pays the store the full goods value; the store owes the commission. |
| Store cash at end of day **(optional)** | The courier settles cash with the store at the end of the day, with a deadline and a limit per store. |
| Courier prepaid balance **(optional)** | The courier keeps a prepaid balance; the platform's cut is taken from it automatically. |

Guards for cash: a cash limit per courier, a time limit to deposit cash **(optional)**, a limit of cash a store may hold, and cash-on-delivery limits for new customers or after refused deliveries **(optional)**.

## Gateway fees

The gateway fee of each online payment (by default 2.75% plus 3 EGP) is booked as a platform cost, so your profit report is true.

## Refunds

- Before delivery: automatic refund to the card or the wallet.
- After delivery: a refund request, approved by staff, to the card, as cash or to the wallet.
- A card refund is saved before the gateway is called. If the gateway does not answer, it waits as "uncertain" until staff check the gateway dashboard and mark it done or not done. A refund the gateway confirms but the ledger has not booked yet is booked by a job every minute.
- Failed refunds for cancelled orders are retried automatically up to five times.

## Failed payments

The admin panel lists failed payments and refund issues, so finance staff can follow each one.

## Status

| Part | Status |
|---|---|
| Cash on delivery, in-app wallet, InstaPay transfers, cash flow modes, cash limits, refunds, failed payments list | In the demo build |
| Card, mobile wallet and Fawry through Paymob; card through Kashier | First release (v1), with your gateway account |
| Wallet top-up by card, valU installments | First release (v1), optional, with your gateway account |
