# ProERP Overview

ProERP is a full ERP for companies in Egypt and the Arab world: one system for accounts, stock, sales, purchasing, POS, HR and payroll, Arabic first and ready for Egyptian tax rules, bought with one payment.

## What ProERP is

ProERP runs your whole company on one system. Every department works on the same data, so a sale updates the stock, the customer balance and the accounts at the same moment. Nobody types the same thing twice.

ProERP has four parts:

| Part | What it gives you |
|---|---|
| Modules | Accounting, tax, sales, purchasing, stock, POS, HR and payroll, manufacturing, projects, service, CRM and more. You turn on what your work needs. |
| Business templates | A ready setup for your kind of business (shop, distributor, restaurant, pharmacy, clinic, contractor and others). The template sets the screens, accounts, roles, reports and print layouts for you. |
| Customization | Add fields, screens, approval steps, print layouts and reports without code. For deeper changes there is Qayd, a simple scripting language you can write with Arabic or English words. |
| API | A full REST API, instant notices (webhooks) to your other programs, and full documentation. The API is part of every licence. |

## Who it is for

| Company | Fit |
|---|---|
| Companies with about 10 to 300 staff that outgrew a simple program or spreadsheets | Main target |
| Companies with several branches, warehouses or departments | Main target |
| Distributors, shops and supermarkets, pharmacies, clinics, restaurants, contractors, factories | Main target, through business templates |
| Companies under pressure to issue the Egyptian e-invoice and e-receipt | Main target |
| A small shop that only needs invoices | Not a fit. Our Simple systems serve it better. |
| Large groups that need very heavy group audit tools | Not a fit for the first release |

## Why companies choose it

- **One payment.** The system is yours for your company. There is no monthly fee per user.
- **Arabic first.** Every screen, report, printout and error message is built and tested in Arabic, right to left.
- **Egyptian tax ready.** E-invoice and e-receipt, VAT, withholding tax, payroll tax and social insurance are part of the design, not add-ons.
- **Changes survive updates.** Your own fields, scripts, layouts and reports are stored apart from our code. An update never wipes them.
- **Your data stays yours.** You can export all your data at any time. The system never locks your data.
- **On your server or hosted in Egypt.** You choose.
- **API included.** Connect your online store, payment gateways, couriers or any program.

## Countries

ProERP keeps each country's legal rules in a **country pack**: tax codes, e-invoicing, payroll rules, holidays and code tables, all stored as dated data.

| Country | What the country pack covers | Status |
|---|---|---|
| Egypt | ETA e-invoice and e-receipt, VAT 14%, withholding, payroll tax, social insurance, Labour Law 14/2025 | First release (v1) |
| Saudi Arabia | ZATCA e-invoicing (phase 2) with the QR code, VAT 15%, GOSI, end-of-service gratuity, WPS salary files | Later release |
| United Arab Emirates | VAT 5%, the coming UAE e-invoicing through an accredited provider, end-of-service gratuity, WPS salary files | Later release |

Currencies EGP, SAR and AED (and others) are part of the first release, with a Hijri date display option. See the tax chapter and the payroll chapter for details per country.

## Simple systems and ProERP (PRO)

Musoftwares sells two kinds of systems.

| | Simple systems | ProERP (PRO) |
|---|---|---|
| Scope | One job: a cashier, a debt book, a gym, a clinic | The whole company with all its departments |
| Accounting | Light or none | Full double-entry accounting with an Egyptian chart of accounts |
| Egyptian e-invoice and e-receipt | Depends on the system | Built in |
| Branches and users | Few | Many branches and users (the number is written in your contract) |
| Customization | Fixed | Fields, screens, approval steps, Qayd language, API |
| Setup | You set it up yourself | We set it up, move your data and train your team |
| Price | 3,000 to 20,000 EGP | 300,000 EGP |

A simple rule: if you only need invoices, choose a Simple system. If you have departments, branches or tax pressure, choose PRO.

If you already use a Simple system from Musoftwares, we can move your data into ProERP with the template for the same kind of business.

## Price

ProERP costs **300,000 EGP one time per legal company** (about 5,500 USD).

What the price includes is listed in full in the chapter "Support, updates and buying steps". In short:

- The licence to use ProERP for your company, with no fee per user.
- The modules your business needs, with its business template.
- Company setup: chart of accounts, taxes, e-invoice keys, print layouts with your logo, roles and dashboards.
- Moving your data from Excel or your old system: customers, suppliers, items, accounts and opening balances.
- Training for your team by role.
- Close support for the first two weeks after go-live.
- Installation on your own server, or hosting with us on a server in Egypt.

Some points are set in your contract and not fixed in this document: the number of users and branches, the length of free support, the yearly maintenance fee, the price of extra templates, hosting fees and source code terms. Each of these is marked "as agreed in your contract" where it appears.

## How buying works

1. **Deposit and live demo.** You pay a deposit of **10,000 EGP** online by card. It books a live demo on work like yours, where we listen to your needs in detail. If you buy, the 10,000 EGP comes off the 300,000 EGP price. If you do not buy, the deposit is not refunded, because it pays for preparing and giving the demo.
2. **Written plan.** We write the scope: your template, the modules, the changes you need, the data to move and the dates.
3. **Contract and payment.** The payment schedule is as agreed in your contract.
4. **Setup and data.** We set up the company and move your customers, suppliers, items and balances.
5. **Training and go-live.** We train each team on its own screens and stay close for the first two weeks.

The full steps are in the chapter "Support, updates and buying steps".

## Build status and the labels in this guide

ProERP is built in stages. This guide describes the whole product as planned for the first general release (v1) and marks each part clearly. Three labels are used:

| Label | Meaning |
|---|---|
| **In the demo build** | Built and shown in the current demo build (December 2026). |
| **First release (v1)** | Part of the first general release. |
| **Later release** | Planned after the first release. Not part of v1. |

What the demo build shows now (December 2026): companies and branches, users and roles, customers and suppliers, items, the Egyptian chart of accounts, journals, fiscal years and periods, journal entries with reversal, VAT on dated rates, warehouses with moving average cost, sales invoices and supplier invoices that post stock and accounts, receipt and payment vouchers, trial balance, general ledger, income statement, balance sheet, customer and supplier balances, stock balance and item movement, an owner dashboard, invoice printing, custom fields with Qayd formulas and rules, an audit log, global search and the REST API with API keys.

The live demo shows the parts that are ready at the time of your demo. Your written plan states which parts you receive and when.

## Product principles

1. **Arabic first.** Every screen and printout is tested in Arabic.
2. **The law is data.** Every tax rate, bracket and limit is stored with its start date. When the law changes, we update the data, not the code.
3. **Posted means final.** A posted document cannot be edited or deleted. You correct it with a reversal, a return or a credit note.
4. **Your changes survive updates.**
5. **Templates, not forty settings.** A template turns on what your business needs and hides the rest.
6. **Short flows by default.** For example, an invoice can move the stock directly. Longer flows (quotation, order, delivery, invoice) are one setting away.
7. **No test features in your system.** Sample data lives only in demo or trial companies, never in your delivered system.
8. **Your data is never held hostage.**

## How this guide is organized

| Chapters | Content |
|---|---|
| 01-02 | This overview and the modules at a glance |
| 03-12 | One chapter per module group |
| 13 | Business templates |
| 14 | Customization without code and the Qayd language |
| 15 | Reports, dashboards and printing |
| 16 | Roles, permissions and audit |
| 17 | API and integrations |
| 18 | Installation, hosting and system requirements |
| 19 | Security and data protection |
| 20 | Support, updates and buying steps |
| 21-22 | Glossary and common questions |
