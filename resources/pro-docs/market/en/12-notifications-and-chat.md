# Notifications and Chat

ProMarket tells each person what they need to know at the right time, by push, SMS or email, and lets customers, stores, couriers and support talk inside the apps. This chapter lists the channels, the main events, the reminders and the chat rules.

## Purpose

Nobody should have to refresh a screen to know what happened to an order. And nobody should get messages they do not need.

## Channels

| Channel | Used for | Needs |
|---|---|---|
| Push | Order steps, offers, reminders, broadcasts | A Firebase project **(needs account)** |
| SMS | Sign-in codes, and any event you choose | An SMS provider (MSG91 or any HTTP SMS gateway) **(needs account)** |
| Email | Order receipts, paid statements, welcome, any event you choose | Any email server (SMTP) **(needs account)** |
| In-app inbox | A copy of each notification in the app | Nothing |

Each event can go by push, SMS or email. By default, events go by push only. The admin can edit the Arabic and English text of each notification, and switch any event off.

## Main events

| For | Events |
|---|---|
| Customer | Order placed, accepted, preparing, ready, courier assigned, courier near, courier arrived, on the way, delivered, cancelled, rejected, items changed, payment failed, prescription approved or rejected, refund approved or rejected, wallet topped up, new chat message |
| Store | New order, reminder for an order not accepted, reminder for a late order, assign a courier (store delivery), cancel rate warning, withdrawal update, subscription expiring, store activated |
| Courier | New offer, offer reminder, order ready, assigned, unassigned, cancelled, return to store, tip received, cash received, withdrawal update, incentive earned |
| Operations | Order not accepted, no courier found, late against target, refund request, refund issue, transfer to confirm, store withdrawal, courier documents, courier cash overdue, store suspended for cancellations, pickup no-show, payment notice failed, account deletion request, contact message, daily summary |

## Reminders

Orders that nobody handles keep ringing:

- The store and courier apps ring every few seconds while open (default every 10 seconds).
- A push is sent every few minutes, also with the app closed (default every 2 minutes, up to 10 times per order and step).
- Reminders cover: a store order not accepted, a store order past its preparation time, a waiting courier offer, a ready order not picked up, and a store-delivered order with no courier chosen.

## Store alarm

A new order in the store app rings on the alarm sound, so a low notification volume does not hide it, and it vibrates until someone accepts or rejects it. See the chapter "The store app and store panel".

## Chat

- Customer and store, customer and courier, store and courier, and support chat.
- Each chat type can be switched off.
- Order chats close a set time after the order (default 24 hours).
- An automatic first reply for support **(optional)**.
- Saved reply templates for staff **(optional)**.

## Complaints

- Customers file complaints on an order.
- Each complaint has a response target (default 24 hours).
- Staff can give compensation to the wallet within the limit of their role.

## Status

| Part | Status |
|---|---|
| Events, texts per language, channel choice per event, reminders, store alarm, in-app inbox, chat, complaints | In the demo build |
| Push, SMS and email sending | First release (v1), with your accounts |
