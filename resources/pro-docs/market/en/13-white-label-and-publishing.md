# White Label and Publishing Your Own Apps

ProMarket carries your brand, not ours. This chapter explains the one brand file, what it changes, how your apps get their own ids and icons, how they are signed and published under your own developer accounts, and what the admin can still change later without code.

## Purpose

Your customers, stores and couriers should only ever see your name. And your apps should belong to you on Google Play and the App Store.

## One brand file

Everything a user sees as "the brand" comes from one file and one logo mark:

| Field | What it sets |
|---|---|
| Name and short name (Arabic and English) | The name on the website, the panels, the apps, emails and SMS texts |
| Tagline | The website's default tagline |
| Domain and addresses | Your website, panels and API addresses |
| Support | The support phone, WhatsApp and email shown to customers |
| Default city and map point | Used before any zone exists |
| Currency and time zone | EGP and Cairo time by default |
| Colours | Your brand colour and its shades, for light and dark themes |
| App names | The launcher name of each app |
| App ids | The store id of each app, for example com.yourcompany.market.customer |
| Icon colours | The launcher icon background and mark colour of each app |
| Admin panel name, SMS sender name | The panel title and the sender name registered with your SMS provider |

The logo mark is one vector picture. A script makes the logo, the app icons, the launcher icons and the adaptive icons from it.

One step copies the brand file into the backend, the website, the panels and the five apps. An automatic check fails if any copy is out of date, so nothing is left with the old name.

## What the admin changes later, without code

- The city name in Arabic and English and the default map point.
- The site's tagline, hero title and subtitle, and the home page search engine title and description.
- Logo and favicon for the website, footer text.
- Home sections and their order, banners, app badges and the seasonal theme.
- Legal pages, notification texts and email templates.

## Your apps on the stores

| Step | Who |
|---|---|
| Your Google Play and Apple developer accounts | You open them in your company's name |
| App ids in the brand file | We set them with you before the first upload. They can never change after it. |
| Signing keys for Android | Made for your apps; you keep a safe copy. A lost key means a new store listing. |
| iOS signing | With your Apple team |
| Push setup | A Firebase project in your name, one Android and one iOS app per store id |
| Store listings | Name, short description, icon and screenshots from the running apps with your stores |
| Privacy policy and account deletion links | Your website's pages, already built |
| Review questions | For example, why the courier app uses background location: for live order tracking during a delivery |

The release builds always talk to your API over HTTPS.

## Android files without a store

The Android apps can also be built and published as installer files on your website's app download page, for couriers and stores who install them directly.

## What stays the same

- The design system, the layouts and the screens stay; your colours and name replace ours.
- The package names inside the code stay as they are. Users never see them.

## Status

| Part | Status |
|---|---|
| Brand file, logo mark, icon generator, copy check, admin brand settings | In the demo build |
| Your brand, app ids, signing, push and store listings | First release (v1) |
| Publishing on Google Play and the App Store | First release (v1), under your own developer accounts |
