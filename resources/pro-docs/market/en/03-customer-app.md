# The Customer App

The customer app is where your customers browse stores, order, pay, follow the courier on a map, chat and rate, in Arabic or English, on Android and iOS. The website offers the same ordering in a browser.

## Purpose

The customer should find a store, order and pay in a few taps, and always know where the order is. Everything the customer sees carries your brand.

## Features

### Signing in and the account

- Sign in with phone and SMS code, or with a password. New customers register in the app with phone, code and name.
- Browse without signing in (on by default). Sign-in is asked for at checkout.
- Google and Apple sign-in **(optional, needs account)**.
- Guest checkout **(optional)**.
- Saved addresses on a map, favourites, a notifications inbox.
- Delete account from inside the app, as Google Play and the App Store require. Personal data is removed at once; orders and payments stay as anonymous accounting records.
- Sign out of this device, or of all devices.

### Home and browsing

- The home screen shows the four business types, banners, flash sales, nearby stores, reorder, campaigns and sponsored stores. The admin picks the sections and their order.
- Categories, brands, search for stores and products, and filters.
- Store page with products, offers, a map and a follow button. Followers hear about new offers (at most once a day per store).
- Product page with sizes and add-ons.
- Store videos and stories, comments on videos, price compare between nearby stores **(optional)**.

### Cart and checkout

- One cart per store, kept when the customer moves to another store.
- Checkout with the address on a map, a coupon, notes, a choice for missing grocery items, and a tip (also possible after delivery).
- Scheduled orders and pickup orders, when the store switches them on.
- The total shows the goods, the delivery fee, the service fee, any packaging fee, discounts and the tip before the customer confirms.

### Paying

- Cash on delivery.
- Card, mobile wallet and Fawry through Paymob or Kashier **(needs account)**.
- In-app wallet balance, alone or with another method.
- InstaPay transfer with a receipt upload **(optional)**.
- Installments with valU through Kashier **(optional, needs account)**.

The app never trusts the payment page's redirect. It checks the order status with the server. See the chapter "Payments and wallet".

### Tracking and contact

- Live order tracking with every step: placed, accepted, preparing, ready, on the way, delivered.
- The courier's position on a map with the road route, refreshed while the order is on the way.
- Notices when the courier is near and when the courier arrives.
- Chat with the store and with the courier during the order, and support chat.
- A shareable tracking link **(optional)**.

### After the order

- Rate the store, the products and the courier.
- Complaints, and refund requests within 48 hours (the window is a setting).
- Repeat orders and gift orders **(optional)**.

### Pharmacy orders

- The customer uploads a prescription photo.
- The pharmacist reviews it. If approved, the customer pays online or the order goes on as cash on delivery. If rejected, the order ends and nothing is charged.
- Prescriptions are private files, shown only to the pharmacy's staff and the owner or admin through short-lived links.

### Sending a parcel

- Pick a parcel category, enter the weight and the pickup and drop-off points.
- Choose standard, express or same-day. The price comes from a base fee, a price per km and a price per kg, times the speed factor. The default limits are 30 kg and 200 cm per side.

### Rewards (all optional)

- Loyalty points, refer a friend, cashback, membership plans, first-order discount, wallet top-up with a bonus.

## Main workflow

1. The customer opens the app and allows location, or picks a saved address.
2. The app shows the stores that deliver to that point.
3. The customer adds products to the cart, applies a coupon and picks a payment method.
4. The customer confirms. For online payment, the payment page opens and the app waits for the server to confirm.
5. The customer follows the order on the live map and chats if needed.
6. At the door, the customer gives the courier the 4-digit code.
7. The customer rates the order and can tip.

## Settings that shape the customer app

| Setting | Default |
|---|---|
| Browse without signing in | On |
| Guest checkout | Off |
| Scheduled orders, pickup orders, delivery code, prescriptions | On |
| Refund requests window | 48 hours |
| Home sections and their order | Set by the admin |
| Splash offer picture on opening | Off |
| Cash-on-delivery limits for new customers | Off |

## Limits

- Order tracking refreshes every few seconds. It is not a live socket connection.
- Online payment needs a Paymob or Kashier account. Without one, customers pay cash or from the wallet.
- Sign-in codes need an SMS provider in production.

## Status

| Part | Status |
|---|---|
| Sign-in, browsing, cart, checkout, cash and wallet payment, tracking, chat, ratings, refunds, pharmacy, parcels | In the demo build |
| Card, mobile wallet and Fawry payment, SMS codes, push notifications | First release (v1), with your accounts |
| Google and Apple sign-in, valU installments | First release (v1), optional, with your accounts |
