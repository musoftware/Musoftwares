# ProMarket Overview

ProMarket is a full delivery marketplace that your company runs under its own brand: a customer app, a store app, a courier app, an admin panel, a store panel and a public website, for restaurants, groceries, pharmacies and parcels, bought with one payment.

## What ProMarket is

ProMarket lets one company, the platform owner, run a local delivery marketplace. Customers order from many stores in one app or on the website. Stores receive the orders, prepare them and hand them to a courier. Couriers deliver and collect cash where needed. The owner runs everything from a web admin panel and earns a commission, delivery fees and service fees.

Every side works on the same data and the same rules, so an order placed in the customer app reaches the store at once, the courier gets an offer as soon as the order is ready, and the money is booked in the ledger the moment the order is delivered.

ProMarket has six parts:

| Part | Who uses it | What it gives |
|---|---|---|
| Customer app (Android, iOS) | Your customers | Browse, order, pay, track, chat, rate, ask for refunds |
| Public website (Arabic and English) | Your customers and search engines | The same ordering as the app, plus pages for every store and product that search engines can find |
| Store app and store panel | Store owners and their staff | Live order board, products, stock, offers, balance and withdrawals |
| Courier app | Your couriers, and stores' own couriers | Delivery offers, navigation, proof of delivery, cash and earnings |
| Admin panel | You and your staff | Orders, dispatch, stores, couriers, catalogue, marketing, finance, reports and settings |
| API | Your developers | One GraphQL API that every app and panel uses |

There is also a ride driver app (passenger rides, off by default) and an all-in-one app that holds the shopper, store, courier and driver sides in one install. See the chapter "The apps and panels".

## Four kinds of business

ProMarket has four business sections. Each one has its own commission, service fee, delivery fees and rules.

| Section | Examples | What is special |
|---|---|---|
| Food | Restaurants, cafes | Sizes and add-ons, preparation time, kitchen ticket printing (optional) |
| Grocery | Supermarkets, bakeries, butchers | Stock, a choice for missing items, shared master catalogue (optional) |
| Pharmacy | Pharmacies | Prescription photo; the pharmacist reviews before the customer pays |
| Parcel | Send anything across the city | Category, weight, standard, express or same-day pricing |

## Who it is for

| Company | Fit |
|---|---|
| A company that wants to launch a local delivery app under its own name in one city or several | Main target |
| A chain of restaurants, supermarkets or pharmacies that wants its own delivery app instead of paying another platform | Main target |
| A courier company that wants to add ordering from local stores | Main target |
| An investor or agency that wants a ready marketplace to run for a city | Main target |
| A single shop that only needs a small online store | Not a fit. Our Simple systems serve it better. |

## Why companies choose it

- **One payment.** ProMarket is yours after one payment, with no licence fee and no lock.
- **Your brand everywhere.** Your name, logo and colours on the website, the panels and every app. The apps are published under your own developer accounts.
- **Arabic first.** Every app, panel and the website work in Arabic, right to left, and in English, one tap away.
- **Money you can trust.** A double-entry ledger that can never be edited, money kept in whole piasters, and an integrity check in the admin panel.
- **Built for Egypt.** Cash on delivery with courier cash limits, card, mobile wallets and Fawry through Egyptian gateways, EGP and Cairo time by default.
- **Switches, not code.** Most features are switches in the admin settings. You turn on what your market needs.
- **Optional full accounting.** Link it to ProERP when your accountant wants full books. See the chapter "The ProERP link".

## Simple systems and ProMarket (PRO)

| | Simple systems | ProMarket (PRO) |
|---|---|---|
| Scope | One job for one shop | A whole marketplace with many stores, couriers and customers |
| Apps | One program or a small app | Customer, store and courier apps, a website and two web panels |
| Brand | Musoftwares or the shop | Your own brand and your own store listings |
| Setup | You set it up yourself | We brand it, set it up and train your team |
| Price | 3,000 to 20,000 EGP | 300,000 EGP |

## Price

ProMarket costs **300,000 EGP, one payment**. The full list of what the price includes is in the chapter "Buying, support and updates". In short:

- The system for your company, under your own brand and name, with no licence fee and no lock.
- The customer, store and courier apps with your name and logo, published under your own developer accounts.
- The website and the panels on your domain.
- Setup of zones, delivery fees, commissions and the business types you start with.
- Training for your team.
- Close support for the first two weeks after go-live.
- The full source code of the server, the panels, the website and every app.
- Installation on your own servers. We do not host ProMarket.

Some points are set in your contract and not fixed in this guide, for example the free support period after the first two weeks and the yearly maintenance fee. Each one is marked "as agreed in your contract" where it appears.

## How buying works

1. **Deposit and live demo.** You pay a deposit of **10,000 EGP** online by card. It books a live demo where we place an order and follow it from the customer app to the store, the courier and the door. If you buy, the 10,000 EGP comes off the 300,000 EGP price. If you do not buy, the deposit is not refunded, because it pays for preparing and giving the demo.
2. **Written plan.** We write your brand details, your first zones, the business types, payment methods and dates.
3. **Contract and payment.** The payment schedule is as agreed in your contract.
4. **Brand and setup.** We put your brand on every app, set up the server, zones and fees, and prepare the store listings.
5. **Training and go-live.** We train your team, help you add the first stores and couriers, and stay close for two weeks.

## Build status and the labels in this guide

Each feature in this guide carries one of three labels:

| Label | Meaning |
|---|---|
| **In the demo build** | Built and working in the current build (December 2026). You can see it in the live demo. |
| **First release (v1)** | Built, and set up for you when we deliver your copy, because it needs your own brand or your own outside account (payment gateway, SMS provider, push, app store accounts). |
| **Later release** | Not finished yet. Planned after the first release. Not part of what you receive at go-live. |

Features that are built but off until you switch them on in the admin settings are marked **(optional)**. Features that need an outside account are marked **(needs account)**.

## Product principles

1. **Arabic first.** Every screen is built and tested in Arabic, right to left.
2. **Money is never edited.** A ledger entry is final. A mistake is fixed with a new entry.
3. **Revenue at delivery.** The sale, commission, fees and courier pay are booked once, when the order is delivered.
4. **One source of truth for the order.** The order can only move along the allowed steps. Anything else is refused.
5. **Switches, not code.** Owner choices live in the admin settings, are checked before they are saved, and apply to new orders only.
6. **No sample data in your system.** A real install starts empty: only the business sections and the owner account.
7. **Your data stays yours.** Excel exports of most lists and full database backups.

## How this guide is organized

| Chapters | Content |
|---|---|
| 01-02 | This overview and the apps and panels |
| 03-06 | Customer app, store app, courier app, admin panel |
| 07-12 | Orders, zones and delivery fees, payments and wallet, commissions and payouts, promotions, notifications and chat |
| 13 | White label and publishing your own apps |
| 14 | The ProERP link |
| 15 | Reports and exports |
| 16 | Roles and permissions |
| 17 | API and integrations |
| 18 | Hosting and system requirements |
| 19 | Security and data protection |
| 20 | Buying, support and updates |
| 21-22 | Glossary and common questions |
