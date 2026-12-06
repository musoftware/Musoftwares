# Orders from Start to Finish

Every order in ProMarket follows one set of steps that the system enforces. This chapter lists the steps, who may move an order from one step to the next, the timers, and what happens on cancellation, refunds and special orders.

## Purpose

When everyone can only move an order along the allowed steps, there are no lost orders, no double charges and no disputes about who did what. Any move that is not allowed is refused.

## The order steps

| Step | Meaning |
|---|---|
| Awaiting prescription review | Pharmacy order waiting for the pharmacist |
| Pending payment | Waiting for the online payment to be confirmed |
| Pending | Placed and waiting for the store to accept |
| Confirmed | The store accepted it |
| Preparing | The store is preparing it |
| Ready | Ready for pickup by a courier or by the customer |
| On the way | The courier picked it up |
| Delivered | Handed to the customer; the money is booked |
| Completed | Closed after the complaint window (default 120 minutes after delivery) |
| Cancelled | Ended before delivery, with a reason |
| Rejected | The store or the pharmacist refused it |

## Who may move an order

| From | To | Who |
|---|---|---|
| Awaiting prescription review | Pending payment or pending | The pharmacy |
| Awaiting prescription review | Rejected | The pharmacy |
| Pending payment | Pending | The system, when the gateway confirms |
| Pending | Confirmed or rejected | The store, or operations |
| Confirmed | Preparing or ready | The store, or operations |
| Confirmed | Cancelled | The customer, the store, or operations (preparation has not started) |
| Preparing | Ready | The store, or operations |
| Preparing | Cancelled | The store or operations, with a reason |
| Ready | On the way | The courier, operations, or a store that delivers itself |
| Ready | Delivered | The store, for pickup orders, with the pickup code |
| On the way | Delivered | The courier, operations, or a store that delivers itself |
| On the way | Cancelled | Operations, or the courier after a customer no-show |
| Delivered | Completed | The system, or operations |

The customer can cancel while the order is pending or confirmed, and a parcel until it is picked up.

## Timers

| Timer | Default |
|---|---|
| Online payment must arrive within | 30 minutes |
| Fawry payment code expires after | 30 minutes |
| Store must accept within | 120 seconds, then operations are alerted |
| Unaccepted order cancelled automatically | 15 minutes |
| Courier offer lasts | 180 seconds |
| Scheduled order reaches the store | 30 minutes before its time |
| Courier waits for a no-show customer | 10 minutes |
| Order completed after delivery | 120 minutes |
| Pickup order not collected: alert | 60 minutes |

Every timer is a setting with a safe range, and some can be set per zone.

## Order numbers

Each order gets a readable code made of a prefix you choose, a running number and, optionally, the date. Customers, stores and staff use it to talk about the order.

## Money at delivery

When an order reaches "Delivered", the ledger books in one step:

- the customer's payment,
- the store's share (goods, packaging and store VAT, less the store's discount and the commission),
- the commission, the delivery fee and the service fee for the platform,
- the courier's pay and any tip,
- the gateway fee for online payments.

Every way of reaching "Delivered" books the money exactly once. See the chapter "Commissions and payouts".

## Cancellations and refunds

- **Before delivery**: an online payment is refunded automatically to the card or the wallet. No sale is booked.
- **Late payment**: if a payment arrives after the order expired, it is booked and then refunded automatically.
- **Second charge** on the same order: recorded, booked and refunded, and operations are alerted.
- **After delivery**: the customer asks for a refund within the window (default 48 hours) with a reason. Staff approve or reject, choose the amount, and choose who bears it: the platform or the store.
- Refunds go to the card, as cash, or to the in-app wallet.
- Card refunds are saved before the gateway is called. If the gateway does not answer, the refund waits for staff to confirm it, so money is never sent twice.

## Special orders

| Order | How it differs |
|---|---|
| Pharmacy | Prescription photo; the pharmacist reviews before payment |
| Parcel | No store: priced by distance, weight and speed; goes straight to dispatch once paid |
| Pickup | The customer collects it from the store with a code |
| Scheduled | Placed for a later time; reaches the store 30 minutes before |
| Store delivery | The store's own courier delivers it; the store assigns the courier |
| Phone or walk-in (optional) | Entered by the store or by customer care |
| Gift and repeat (optional) | Sent to another person, or repeated on a schedule |

## Status

| Part | Status |
|---|---|
| Order steps, timers, booking at delivery, cancellations, refunds, special orders | In the demo build |
| Card refunds through the gateway | First release (v1), with your payment account |
