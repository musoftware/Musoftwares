# The Apps and Panels

ProMarket is five phone apps, two web panels, one public website and one API, all on the same data. This chapter shows each part, who uses it and how they fit together.

## The parts at a glance

| Part | Runs on | Users | Sign-in |
|---|---|---|---|
| Customer app | Android and iOS | Customers | Phone and SMS code, or password; Google and Apple sign-in (optional, needs account) |
| Public website | Any browser | Customers, visitors, search engines | Same customer account as the app |
| Store app | Android and iOS | Store owners and their staff | Phone with SMS code or password |
| Store panel | Any browser | Store owners and their staff | Same store account as the app |
| Courier app | Android and iOS | Platform couriers and stores' own couriers | Phone with SMS code or password, after approval |
| Ride driver app (optional) | Android and iOS | Ride drivers | Phone with SMS code or password, after approval |
| All-in-one app | Android and iOS | Anyone who wants one install | Each side signs in on its own |
| Admin panel | Any browser | You and your staff | Password, with two-factor login (optional) |
| API | Your server | All of the above, and your developers | A token per app |

Each app signs in on its own. A token made for the store app never works in the customer app or the admin panel.

## How an order moves between the parts

1. The customer orders in the app or on the website.
2. The store app rings until someone in the store accepts or rejects the order.
3. The store prepares the order and marks it ready.
4. The system offers the delivery to the nearest free courier with a countdown. If the courier declines or the time runs out, it offers it to the next one.
5. The courier picks it up, takes a photo, follows the road route and hands it over with the customer's 4-digit code.
6. The customer follows every step on a live map.
7. The admin panel shows every order live, with the ones that need attention on top.
8. At delivery, the ledger books the sale, the commission, the fees and the courier pay.

The full steps are in the chapter "Orders from start to finish".

## Languages and themes

- Every app, both panels and the website work in Arabic (right to left, the default) and English.
- The customer app and the website have light, dark, or follow-the-phone themes.
- Texts that the owner sets (home page, notifications, legal pages, emails) have an Arabic and an English version.

## The ride driver app (optional)

Passenger rides are built and off by default.

- Ride classes: Economy and Scooter by default, each with a base fare, a price per km, a price per minute and a minimum fare. The owner edits or adds classes.
- The passenger requests a ride in the customer app. Offers go to nearby drivers.
- A start code (optional) makes sure the right passenger is in the car.
- Cancel fee after a free cancel time, waiting time for no-shows, and a commission on each ride.

## The all-in-one app

One install that holds the shopper, store, courier and driver sides. The customer app opens first, and the other sides open from the account screen, each with its own sign-in. It is useful for small teams and for testing, while most buyers publish the separate apps.

## The website

- Arabic and English, built for search engines: pages per city, zone, business type, store, menu and product, with structured data, a sitemap and language links.
- Search, cart and checkout with the same payment methods as the app.
- Customer account: orders, chat, invoices, addresses, favourites, wallet, rewards, complaints, refunds and account deletion.
- "Join as a store" and "Join as a courier" forms that feed the onboarding queues in the admin panel.
- An app download page for the published Android files, plus store links once you set them.
- Legal pages, contact form, newsletter, light and dark theme, and a cookie notice (optional).

## Status

| Part | Status |
|---|---|
| Customer, store and courier apps, the store panel, the admin panel, the website and the API | In the demo build |
| Ride driver app and passenger rides | In the demo build (optional, off by default) |
| All-in-one app | In the demo build |
| Your brand on every app and your own store listings | First release (v1) |
