# API and Integrations

Every ProMarket app, panel and the website use one GraphQL API with a typed schema. This chapter explains the API, how apps sign in, the file endpoints, and the outside services ProMarket connects to.

## Purpose

One contract for every client means a new screen, a new app or a link to another program works on the same rules and the same permissions as everything else.

## The API

- One GraphQL endpoint for every app and panel.
- The schema is written to a file on every start, so developers always have the current contract.
- The schema types come from the database model, so they stay in step with the data. Sensitive fields are hidden from the API.
- Money is always a whole number of piasters (5050 means 50.50 EGP).
- Times are kept with the Cairo time zone, including summer time.
- Errors come back with a clear code, for example when an order step is not allowed or an offer has expired.

## Signing in

- Send `Authorization: Bearer <token>` with each request.
- Each app signs in as its own kind: customer, store, courier or admin. A token for one kind never works for another.
- Tokens can be ended from the server (sign out, or sign out of all devices).
- Permissions are checked on the server for every action.

## File and download endpoints

Next to GraphQL, a few plain HTTP endpoints serve files:

| Endpoint | Use |
|---|---|
| Statement PDF | A store's settlement statement |
| Store exports | Products, statement and orders as Excel |
| Product import | Excel import of products, for a store or by the admin |
| Admin exports | Orders, the ledger and most lists as Excel |
| Payment notices | Signed notices from Paymob and Kashier |
| Payment return | The page the customer returns to after paying |
| Health | Liveness and readiness checks for monitoring |

Private files (prescriptions, courier documents) are only served through short-lived signed links.

## Outside services

| Service | Use | Status |
|---|---|---|
| Paymob | Card, mobile wallet, Fawry, refunds | **(needs account)** |
| Kashier | Card, valU installments | **(needs account)** |
| SMS: MSG91 or any HTTP SMS gateway | Sign-in codes and chosen events | **(needs account)** |
| Firebase Cloud Messaging | Push notifications | **(needs account)** |
| Any email server (SMTP) | Receipts, statements, welcome emails | **(needs account)** |
| OpenStreetMap routing and address search | Distances, road routes and addresses; free by default, can be self-hosted | Built in |
| Google Maps key | Optional, for real traffic | **(optional)** |
| Google and Apple sign-in | Customer sign-in | **(optional, needs account)** |
| Cloudflare Turnstile or Google reCAPTCHA | Bot check on the website | **(optional, needs account)** |
| Google Analytics, Tag Manager, Meta Pixel | Website analytics | **(optional)** |
| AI product assistant | Fills product text from a photo | **(optional, needs a paid AI key)** |
| ProERP | Full accounting | **(optional)**, see the chapter "The ProERP link" |
| Egyptian Tax Authority e-receipts | Sending store receipts | Later release, see below |

## Egyptian e-receipts

The receipt queue, return receipts, retries, store tax numbers and the admin page are built. Sending the receipts to the Egyptian Tax Authority is not built yet: it needs a paid, accredited integrator, and the code has a marked place for it. Until then the switch stays off.

## Not included today

- Outgoing webhooks that tell your other programs when an order is placed or delivered.
- Public API keys for outside partners. Today the API is used by ProMarket's own apps and panels and by developers who sign in like an app.
- Live push of data to the apps over a socket. The apps refresh order status every few seconds instead.
- Storing uploads on S3-compatible storage. Today uploads are on the server disk, behind a storage interface ready for it.

## Status

| Part | Status |
|---|---|
| GraphQL API, schema file, per-app sign-in, file endpoints, health checks | In the demo build |
| Paymob, Kashier, SMS, push, email, Google and Apple sign-in, bot check, analytics | First release (v1), with your accounts |
| Egyptian e-receipts sent to the tax authority | Later release (needs a paid integrator) |
| Outgoing webhooks, public partner API keys, S3-compatible storage | Later release |
