# The Courier App

The courier app is where couriers register, go online, take delivery offers, follow the road route, prove each delivery with photos and a code, and track their cash and earnings. It runs on Android and iOS.

## Purpose

The right courier should get each order fast, deliver it to the right person, and hand in the cash on time. The app makes each step clear and records proof of it.

## Features

### Joining and approval

- The courier registers with personal details, vehicle and documents, then waits for approval in the admin panel.
- A courier whose driving licence has expired gets no new offers until the new one is entered (on by default).
- Self-registration can be turned off, so that only the admin adds couriers.

### Going online and taking offers

- Go online or offline with one tap.
- Offers arrive with a countdown (default 180 seconds), the store, the drop-off area and a route preview.
- Accept or decline. Declining can be turned off, so an offer can only be accepted or left to expire.
- The system offers each order to the nearest free courier within the search radius (default 7 km). If the courier declines or the time runs out, the next one gets it. A courier who missed an order is skipped for a few minutes (default 5).
- Several orders at once **(optional)**, up to a set number (default 2).
- A busy-area heat map **(optional)**.

### On the way

- In-app navigation with the road route to the store and to the customer.
- Photo at pickup (on by default).
- At the door: the customer's 4-digit code and a photo (both on by default). Wrong codes lock after a few tries.
- The customer's phone number is masked. The call button reveals the number only for that call.
- "Can't reach the customer" and no-show flows: the courier waits a set time (default 10 minutes), then the order is returned to the store.
- Return flows for parcels.
- Repeated reminders when an assigned order is not picked up.

### Cash and earnings

- Cash in hand, with a cash limit per courier (default 2,000 EGP). A courier at the limit gets no cash orders until the cash is deposited.
- Cash deposits recorded by the platform's staff.
- Earnings per order, history, tips, bank details and withdrawal requests (default minimum 100 EGP).
- Courier pay per order by one of three formulas the owner picks: a fixed amount, distance (base pay plus a price per km), or a percent of the delivery fee, with a minimum and a maximum.
- Paying collected cash online **(optional, needs account)**.
- Weekly automatic payout **(optional)**.
- Pay for a failed trip after pickup **(optional)**.
- Shifts and incentives, courier referral **(optional)**.
- A time limit for depositing cash, with offers paused when it is overdue **(optional)**.

### Background location

- The app shares location while the courier is online and on a delivery, also in the background (Android foreground service).
- A guide shows the courier how to stop the phone's battery saver from killing the app.

## Main workflow

1. The courier signs in and goes online.
2. An offer arrives with a countdown. The courier accepts.
3. The courier goes to the store, takes the pickup photo and marks the order picked up.
4. The customer sees the courier on the map. The courier follows the road route.
5. At the door, the courier enters the customer's code, takes the photo and collects cash if needed.
6. The order is delivered. The courier's pay is added to the earnings.
7. At the end of the shift, the courier deposits the cash.

## Store couriers

A store that delivers itself can have its own couriers **(optional per store)**. They use the same app, see only that store's orders, and are assigned by the store. Their delivery fee belongs to the store, and the platform can take a commission on it (default 10%).

## Status

| Part | Status |
|---|---|
| Registration and approval, offers, navigation, proof of delivery, masked phones, cash limit, earnings, withdrawals, background location | In the demo build |
| Batching, heat map, shifts, incentives, referral, automatic payout, failed-trip pay, cash deposit time limit | In the demo build (optional) |
| Paying collected cash online | First release (v1), optional, with your payment account |
