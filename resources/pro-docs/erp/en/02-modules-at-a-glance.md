# Modules at a Glance

This chapter lists every ProERP module, what it does, whether it is part of the core or turned on when you need it, and its build status.

## How modules work

- ProERP is built from modules. Each module adds screens, documents, reports and settings for one area of work.
- **Core modules** are always on, because every company needs them (accounts, customers and suppliers, items, stock, sales, purchasing, cash and bank).
- **Optional modules** are turned on by your business template or by your admin (POS, HR, payroll, manufacturing, projects and others).
- Turning a module off hides its menus and stops its jobs. Your data stays. Turning it on again brings everything back.
- Some modules depend on others. For example, payroll needs HR, attendance and leave; POS needs sales and stock. ProERP turns on what is needed and tells you.
- A service company with no stock can use sales without stock. The link between sales and stock turns on only when both are on.

## Module list

| Module | What it does | Core or optional | Status |
|---|---|---|---|
| Company setup | Companies, branches, users, roles, currencies, settings | Core | In the demo build |
| Customers and suppliers | One record per person or company, as customer, supplier or both; contacts, addresses, payment terms, credit limits | Core | In the demo build (basic fields); full fields in v1 |
| Items | Items, groups, units, barcodes, price lists, kits, e-invoice item codes | Core | In the demo build (basic fields); full fields in v1 |
| Accounting | Chart of accounts, journals, journal entries, fiscal periods, cost centers, receivables and payables, currencies | Core | In the demo build (chart, journals, entries, periods, main reports); the rest in v1 |
| Egyptian tax | VAT, table tax, withholding, stamp tax, VAT return worksheet, Form 41 list | Core | VAT ready now; the rest in v1 |
| E-invoice and e-receipt | Link to the Egyptian Tax Authority (ETA): sending, signing with a USB token, statuses, item codes | Core | First release (v1) |
| Cash and bank | Cash boxes, bank accounts, receipt and payment vouchers, transfers, cash counts, bank reconciliation, payment gateway clearing | Core | Vouchers ready now; the rest in v1 |
| Cheques | Cheques received and issued with their full life: deposit, collection, bounce, endorsement | Core | First release (v1) |
| Stock | Warehouses, stock moves, balances, cost, transfers, counts, adjustments, reorder | Core | Warehouses, moves, balance and average cost ready now; the rest in v1 |
| Sales | Quotations, orders, delivery notes, invoices, returns, credit and debit notes, discounts, credit limits | Core | Sales invoice ready now; the rest in v1 |
| Purchasing | Purchase requests, requests for quotation, purchase orders, goods receipts, supplier invoices, returns, landed costs | Core | Supplier invoice ready now; the rest in v1 |
| Reports | Standard reports, report builder, pivots, dashboards, schedules, exports | Core | Main financial and stock reports ready now; builder in v1 |
| Fixed assets | Asset register, depreciation in two books (accounting and tax) | Optional, on by default | First release (v1) |
| Budgets | Budgets per account and cost center with control | Optional | First release (v1) |
| POS | Point of sale that works offline, shifts, cash moves, e-receipts, restaurant mode | Optional | First release (v1) |
| CRM | Leads, opportunities, activities, WhatsApp inbox | Optional | First release (v1) |
| HR | Employees, departments, positions, contracts, documents | Optional, on by default | First release (v1) |
| Attendance | Shifts, rosters, fingerprint devices, mobile check-in, daily attendance | Optional | First release (v1) |
| Leave | Leave types by Egyptian law, requests, leave balance ledger, holidays | Optional | First release (v1) |
| Payroll (Egypt) | Pay items, social insurance, salary tax, payroll runs, payslips, bank files, tax authority and insurance exports | Optional | First release (v1) |
| Manufacturing | Bills of materials, work orders, simple material planning, by-products, scrap, production cost | Optional | First release (v1) |
| Projects | Projects, tasks, timesheets, project billing | Optional | First release (v1) |
| Service | Service contracts, customer devices, tickets, field jobs | Optional | First release (v1) |
| Van sales | Routes, trips, visits, van stock settlement, offline on the phone | Optional | First release (v1) |
| Commissions | Commission rules and monthly statements for sales staff | Optional | First release (v1) |
| Online store and couriers | Orders from online stores, shipments and cash on delivery | Optional | Couriers in v1; store links mostly in a later release |
| Connectors | Payment gateways, WhatsApp, SMS, couriers, bank statements, fingerprint devices | Core framework, each connector optional | First release (v1) |
| Customization | Custom fields, custom screens, approval steps, print layouts, number series, Qayd scripts | Core | Custom fields with Qayd formulas and rules ready now; the rest in v1 |
| API administration | API keys, personal tokens, webhooks, delivery log | Core | API keys ready now; the rest in v1 |
| Import and export | Excel and CSV import with checks, export of any list | Core | First release (v1) |

## Packs for special kinds of business

Some kinds of business need their own records, for example patient files or property units. These come as **packs**: parts of ProERP that we build and test, and that business templates turn on. You do not buy packs one by one. Your template turns on the packs it needs.

| Pack | Adds | Used by templates |
|---|---|---|
| Batches and expiry | Batch numbers, expiry dates, first-expiry-first-out picking, near-expiry list | Pharmacy, supermarket |
| Serial numbers | Serial per unit, warranty | Mobile and electronics shops |
| Bookings | Resources (doctor, room, chair), time slots, double-booking guard, WhatsApp confirmation | Clinic, therapy, salon, workshop |
| Memberships | Plans by months, days or sessions, freeze days, check-in | Gyms and clubs |
| Recurring fees | Fee plans, monthly fees, sibling discounts | Schools, nurseries, centers |
| Job orders | Job card for a car or device, estimate, approval, deposit, status board | Car workshop, maintenance |
| Field visits | Customer sites and devices with service intervals, visit routes | Field service |
| Contracts and progress invoices | Bill of quantities, variation orders, measurements, progress invoices with retention, subcontracts, petty cash | Contracting |
| Property | Projects, buildings, units, sale contracts with installments, rent contracts | Real estate |
| Legal cases | Cases, hearings, powers of attorney, fee agreements, deadlines | Law office |
| Daily wages | Daily attendance, advances, weekly wage slip, cost per site | Contracting, farms, workshops |
| Fleet | Vehicles, drivers, trips, fuel, licence expiry | Distribution, contracting |
| Farm batches | Flocks, herds and plantings, daily logs, vaccine plans, batch results | Farms |
| Patients | Patient file, visits, prescriptions, lab results, dental chart, access log | Clinic |
| Students | Students, guardians, classes, attendance, exams, report cards | Education |
| Customer inbox | WhatsApp and website inbox, smart answers, campaigns with consent | Services and others |

Packs follow their templates. Packs for the first six templates are part of v1. Packs for the other templates come in later releases. See the chapter "Business templates".

## Mobile access

| Channel | Who uses it | Status |
|---|---|---|
| Web on any screen size | Everyone. Every feature works on a phone screen of 360 pixels. | In the demo build, grows with each module |
| POS in the browser, offline | Cashiers | First release (v1) |
| ProERP Mobile app | Managers (approvals), sales reps (van sales), technicians (field jobs), storekeepers (stock counts), every employee (check-in, leave, payslips) | First release (v1) |
| An app under your own brand name | Your company | As agreed in your contract |

## Markets

ProERP supports Egypt, Saudi Arabia and the United Arab Emirates through country packs. Each country pack holds that country's tax codes, e-invoicing link, payroll rules and holidays as dated data.

| Country pack | Status |
|---|---|
| Egypt | First release (v1) |
| Saudi Arabia (ZATCA e-invoicing, VAT 15%, GOSI, gratuity, WPS) | Later release |
| United Arab Emirates (VAT 5%, UAE e-invoicing, gratuity, WPS) | Later release |

Currencies (EGP, SAR, AED and others) and the Hijri date display option are part of the first release.
