# Hosting and System Requirements

ProMarket runs on one Linux server with Docker, on your own server (we do not host it), with automatic HTTPS, daily backups and safe deploys. This chapter lists what you need and how the system is installed and run.

## Purpose

A marketplace must stay up at dinner time. The setup is simple enough to run on one server, with backups, health checks and a quick way back to the previous version.

## What you need

| Need | Notes |
|---|---|
| Server | One Linux server with Docker. 2 CPU and 4 GB RAM to start. Ubuntu 24.04 is tested. |
| Database | PostgreSQL 16, running in Docker on the same server |
| Domain | Three host names: the website, the panels and the API. HTTPS certificates are made and renewed automatically. |
| SMS provider | Required for sign-in codes |
| Payment gateway | Optional: a Paymob or Kashier account. Without one: cash and wallet only. |
| Push | Optional: a Firebase project (the free tier is enough to start) |
| Maps | Free OpenStreetMap services by default; self-host the routing and address servers, or add a Google Maps key, for heavy use |
| File storage | The server disk, with a nightly backup |
| App stores | A Google Play developer account and an Apple developer account |

## What runs on the server

| Service | What it is |
|---|---|
| Website | The public customer website |
| Panels | The admin panel and the store panel |
| API | The backend for all apps and panels |
| Database | PostgreSQL, not open to the internet |
| Web server | Reverse proxy with automatic HTTPS |

## Installing

1. Set your addresses and your brand.
2. Prepare the server secrets (database password, API settings, SMS, payments, push, the owner account). They stay out of the code and out of git.
3. Run the deploy script. It prepares the server (Docker, swap, firewall, daily backup), copies the release, builds and starts everything, and applies the database changes.
4. On the first install it creates the four business sections and the owner account. No sample data is ever loaded in production.

## Updating and rolling back

- Each deploy is kept as its own release folder.
- The database changes apply on start and are safe to run again.
- To roll back, point the server at the previous release and start it.

## Backups

- A nightly backup of the database and the uploaded files, kept 14 days by default. Copy backups off the server too.
- A monthly restore test restores the newest backup into a throwaway database, checks the row counts and that every journal balances, then removes it.

## Health and monitoring

- A liveness check (the process is up) and a readiness check (the database answers) for uptime monitors.
- A system health page in the admin panel.
- The ledger integrity check; alert if it fails.
- Logs of the API, the ERP link and errors.

## Safe settings

- The API refuses to start in production with a missing or weak setting: a short secret key, a fake payment gateway, or SMS that only prints codes.
- The scheduled jobs run on one server only; extra API copies can switch them off.
- The containers run as a non-root user.

## The Android installer files

A script builds the Android apps against your API and publishes them on your website's app download page.

## Your servers only

ProMarket runs only on servers you own or rent. We install it there and hand it over, with the full source code, so your data and your system stay with you. We do not offer hosting for ProMarket.

## Status

| Part | Status |
|---|---|
| Docker setup, deploy script, automatic HTTPS, releases and rollback, nightly backup, restore test, health checks, safe settings | In the demo build |
| Installation on your own server | First release (v1) |
