# Business Templates

A business template is a ready setup for one kind of business: it turns on the modules and packs that business needs, adds its fields, accounts, roles, reports, dashboards and print layouts, and hides everything else.

## What a template does

Instead of setting forty options, you pick your kind of business. The template sets up:

- Modules and packs to turn on.
- Extra fields on customers, items and documents (for example "prescription required" on pharmacy items).
- Small extra records where no pack fits.
- Chart of accounts additions.
- Tax defaults and number series.
- Roles and permissions for that business (for example cashier, pharmacist, storekeeper, branch manager).
- Approval steps and automatic actions (reminders, WhatsApp messages).
- Reports, dashboards and print layouts (A4, A5, 80 mm and 58 mm receipts).
- Menu order, with unused items hidden.
- Qayd rules and formulas for that business.
- An Arabic setup checklist.

Templates are data, not code. They are built from the rules tested for years in the systems we already sell for each kind of business.

## The setup wizard

1. **Business type**: 16 cards with Arabic names and a one-line explanation. You can pick more than one.
2. **Modes** inside the template (for example real estate: developer, broker, landlord; education: school, nursery, center).
3. **Size questions** that turn on options: number of branches, delivery, online store, in-house pharmacy, van sales.
4. **Company data**: tax card, e-invoice keys (can be done later).
5. **Branches, warehouses, users and roles**: invite users by phone or email.
6. **Imports**: customers, suppliers, items and opening balances from Excel templates, with a dry run and errors in Arabic. Arabic or English column headers are accepted. Bad rows are listed; good rows are never held back.
7. **First real document**, guided, and printed.
8. **Setup checklist** stays on the admin home page until every step is done ("4 of 9 done").

Sample data is never installed in your real company. It exists only in demo or trial companies and is removed in one click.

## The 16 templates

All templates include: accounting with the country chart, VAT and e-invoicing, customers and suppliers, cash and banks, users and roles, documents, reports, settings and basic HR. Base roles: owner, accountant, viewer.

| No. | Template | What it turns on | Status |
|---|---|---|---|
| T1 | Retail shop and supermarket | Sales, purchasing, stock, POS; optional batches and expiry, serial numbers, online orders | First release (v1) |
| T2 | Wholesale and distribution | Full sales flow, purchasing, many warehouses, cheques, van sales, commissions, CRM; optional fleet | First release (v1) |
| T3 | Restaurant and cafe | POS in restaurant mode, stock with recipes, purchasing; optional QR ordering, delivery, customer inbox | First release (v1) |
| T4 | Pharmacy | POS, batches and expiry (required), stock, purchasing, light CRM | First release (v1) |
| T5 | Clinic, medical center, dental, lab | Patients, bookings, invoicing, consumables stock; optional pharmacy, lab and dental parts | First release (v1) |
| T6 | Therapy and rehabilitation center | Bookings, light patient file, session packages, pay per session | Later release |
| T7 | Car workshop and spare parts | Job orders, stock, purchasing, POS for the parts counter; optional bookings | Later release |
| T8 | Manufacturing workshop and factory | Manufacturing, stock (raw, in progress, finished, scrap), purchasing, sales, daily wages or piece rate | Later release |
| T9 | Contracting and construction | Contracts and progress invoices, purchasing to site stores, site warehouses, daily wages, equipment from fleet | First release (v1) |
| T10 | Real estate: developer, broker, property manager | Property units, CRM, invoicing, cheques; optional contracts, customer inbox | Later release |
| T11 | Schools, nurseries, training centers | Students, recurring fees, payroll; optional buses (fleet), online courses | Later release |
| T12 | Gyms, sports clubs, salons | Memberships, bookings, POS, loyalty | Later release |
| T13 | Law office | Legal cases, invoicing, documents with versions, time tracking, client portal | Later release |
| T14 | Services, agencies, professional firms (travel as a mode) | CRM, quotations, projects and timesheets, recurring invoicing, customer inbox | Later release |
| T15 | Maintenance and field service | Field visits, job orders, van stock per technician, service contracts, technician app | Later release |
| T16 | Farms: poultry, livestock, crops | Farm batches, stock (feed, medicine, seeds), purchasing, sales by weight or head, daily wages | Later release |

### What the first six templates carry

| Template | Main rules included |
|---|---|
| Retail | Sell by barcode or scale label; payment settles the oldest invoice first; a return clears debt first; last cost or average cost; reorder from minimum level; shift count difference |
| Wholesale | Tier price lists; credit limit and credit days; cheque register with bounces; sales rep targets and commissions; collection on the oldest invoice |
| Restaurant | Table rounds; kitchen display by station; modifiers; split bill; void log with manager PIN; end-of-day report |
| Pharmacy | Search by trade name or generic name; first-expiry-first-out; box and strip units; prescription confirmation; the online store never sells prescription-only items |
| Clinic | Bookings with WhatsApp confirmation; waiting queue; A5 prescription; dental chart; lab results with high and low flags; access log on every patient file; field-level encryption |
| Contracting | Bill of quantities from Excel; measurements; cumulative progress invoices with retention, advance recovery and taxes; subcontractor certificates; petty cash |

## Using more than one template

- A company can run several templates at once (for example pharmacy and clinic, or retail and restaurant).
- A template can be tied to a branch (branch 1 pharmacy, branch 2 clinic). Menus and POS follow the branch; accounting stays one company.
- When two templates disagree on a setting, the stricter value wins (for example the pharmacy blocks negative stock even if retail allows it). The setup screen shows this.
- Roles with the same name merge their permissions. Menus merge.

## Turning a template off or switching

- **Turn off**: its menus, reports, dashboards and print layouts are hidden; its fields are hidden in forms but kept; its approval steps stop for new documents; open documents finish normally. Turning it on again restores everything.
- **Switch**: turn on the new template and turn off the old one, with a screen that maps old fields to new fields.
- Every change is recorded in the audit log.

## Template updates keep your changes

Every record a template creates is tracked. When we release a new template version:

| Case | What happens |
|---|---|
| You did not change the record | The new version is applied |
| You changed it and we did not | Your version is kept |
| Both changed it | Your version is kept; the update report shows our new suggestion with a one-click apply |
| We removed the record | It is turned off, never deleted; data stays |
| An account already has entries | Never deleted or renumbered |
| You edited a print layout | Yours is kept; ours is added as "version 2" |
| You changed a Qayd script | You see a side-by-side comparison and choose |

Before any update, ProERP checks every script and runs the template tests on a copy of your data.

## Moving from a Simple system

Buyers of our Simple systems can move to ProERP with the template for the same kind of business. We have an importer for each Simple system. Any upgrade discount is as agreed.

## Commercial terms

- Your licence includes the template your business needs, with all its modes. The number of templates in your licence and the price of extra templates are as agreed in your contract.
- Only Musoftwares (and partners we certify) publish templates. Buyer-made templates for resale are not part of the first release.
- Templates marked "later release" come after the first release. If your business needs one of them, your written plan states what is delivered and when.
