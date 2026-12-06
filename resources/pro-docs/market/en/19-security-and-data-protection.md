# Security and Data Protection

ProMarket protects money, accounts and personal data: separate sign-in per app, permissions checked on the server, a ledger the database itself refuses to change, private files behind short-lived links, masked phone numbers, and account deletion that the app stores require.

## Purpose

A marketplace holds customers' addresses and phone numbers, stores' money and couriers' documents. Each must be seen only by the people who need it, and money records must never be changed in secret.

## Accounts and sign-in

- Sign-in codes are limited: by default 3 codes per phone in 10 minutes, and a limit per client per minute.
- Staff sign in with a password; two-factor login with an authenticator app is available **(optional)**.
- Each app has its own tokens; a token from one app is refused by the others.
- Signing out ends the session on the server. "Sign out of all devices" ends every session.
- A bot check on the website's sign-in, sign-up, contact and checkout code **(optional, needs account)**.

## Permissions

- Every staff and store permission is checked on the server, not only hidden in the screen.
- Permissions can only be taken away, so a mistake can only reduce access.
- See the chapter "Roles and permissions".

## Money

- The ledger is append-only twice over: the application never edits entries, and a database rule rejects any change or delete.
- Every journal must balance, and each line is a positive whole number.
- Payment notices from the gateways are checked by their signature, and duplicates are ignored.
- Card refunds are saved before the gateway is called, so a refund is never sent twice.

## Personal data

- Customers' phone numbers are masked for couriers. The call button reveals the number only for that call.
- The delivery code is shown only to the customer who ordered, never to the courier's app.
- Prescriptions and courier documents are private files, served only through links that expire after 5 minutes, and only to the people allowed to see them.
- Account deletion in every app and on the website: personal data (name, phone, email, addresses, favourites, courier ID and bank details) is removed at once and every session is ended. Orders, payments and ledger entries stay, linked to an anonymous user, as accounting records. Deletion waits while an order is active, the wallet holds money, or a courier's cash is not settled.
- A consent log **(optional)** and a cookie notice on the website **(optional)**.

## Server

- HTTPS everywhere, with automatic certificates. Release apps only talk to the API over HTTPS.
- Secrets live in server files that are never in git, never in logs and never in the apps.
- The database is not open to the internet.
- Containers run as a non-root user.
- Nightly backups and a monthly restore test.
- The API refuses to start with weak production settings.

## Logs

- Audit log of important changes, with before and after values.
- Security log of sign-ins and failed sign-ins.

## Your duties

ProMarket gives you the tools. Following the law is still the duty of your company: your privacy policy, your terms with stores and couriers, your notices to customers, and any licences the law asks of a delivery business. Please check the details with your legal adviser.

## Status

| Part | Status |
|---|---|
| Sign-in limits, two-factor login, per-app tokens, server-side permissions, append-only ledger, signed payment notices, masked phones, private files, account deletion, HTTPS, secrets, backups, logs | In the demo build |
| Bot check, consent log, cookie notice | In the demo build (optional) |
