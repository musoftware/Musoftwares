# Tax, E-Invoice and E-Receipt

ProERP calculates tax on every document and links to the e-invoicing system of each supported country: the Egyptian Tax Authority (ETA) e-invoice and e-receipt in Egypt, ZATCA e-invoicing in Saudi Arabia, and the coming UAE e-invoicing in the United Arab Emirates.

## Countries in this chapter

| Country | Tax and e-invoicing | Status |
|---|---|---|
| Egypt | VAT 14%, table tax, withholding, stamp tax; ETA e-invoice and e-receipt | First release (v1) |
| Saudi Arabia | VAT 15%; ZATCA e-invoicing phase 2 with the QR code | Later release |
| United Arab Emirates | VAT 5%; UAE e-invoicing through an accredited provider | Later release |

Each country lives in its own **country pack**. A company uses the pack of the country where it is registered. A group with companies in several countries can run each company with its own pack in one ProERP.

Most of this chapter describes Egypt. Saudi Arabia and the UAE have their own sections at the end.

## Purpose

Tax rules change often. ProERP treats them as data: every tax code, rate and limit is stored with the date it starts and ends. When a rule changes, we ship new data in an update. Your documents keep the rate that was valid on their date.

The e-invoice (for business customers) and the e-receipt (for consumers at the POS) are built into ProERP. You do not need a separate program or a middleman.

## Tax engine

### Tax codes

- One tax code table that matches the ETA tax types and subtypes one to one (T1 to T20, with their subtypes).
- Each code has: rate or fixed amount, whether it is included in the price, whether it is a taxable fee, the output and input accounts, and start and end dates.
- **Tax groups** put several codes in order on one line (for example table tax first, then VAT).
- Each item has its sales tax codes and purchase tax codes. Each customer and supplier can change them where the law allows.

### VAT

- Standard rate 14%.
- 5% for production machinery.
- 0% for exports, with conditions.
- Construction services at 14%.
- Exempt goods and services list.
- Exempt and zero-rated lines still carry the VAT type with rate 0 and the right subtype, as the ETA expects.
- Document discounts are spread over the lines before tax, so VAT and the e-invoice match.
- Warning report when turnover nears the VAT registration threshold (500,000 EGP).
- **VAT return worksheet** in the tax authority layout: monthly, or quarterly for small businesses under the simplified regime (Law 6/2025).

### Table tax and fees

- Table (schedule) tax is calculated before VAT.
- Fees are split into taxable fees (enter the VAT base) and non-taxable fees (outside the VAT base), following the ETA tax types.
- Your accountant reviews the tax setup during installation.

### Withholding tax

- Withholding categories with their rates, for example:

| Category | Rate |
|---|---|
| Contracting | 1% |
| Supplies | 1% |
| Purchases | 1% |
| Services | 3% |
| Commission and brokerage | 5% |

- Applied above 300 EGP per transaction, on the amount before VAT.
- Each supplier has a withholding category, and an "exempt until" date with a reason (for example simplified-regime taxpayers under Law 6/2025).
- Withholding lines are stored per document, supplier, quarter and category.
- **Form 41 list**: quarterly list per supplier with tax number, name, amount, withheld tax and discount type.
- Optional expected withholding (T4) on sales invoices, which reduces the amount due from the customer.

### Other taxes

- Stamp tax codes (taxable and non-taxable).
- Bank credit stamp tax as an expense.
- Comprehensive health insurance contribution on revenue (0.25%) as an accrual rule.
- Turnover report against the simplified-regime limit (20 million EGP per year).
- Corporate tax is not calculated. ProERP reminds you of the return date.

## E-invoice (business customers)

### Setup

- Your ETA credentials per company: Client ID and Client Secret (stored encrypted). Test environment and live environment kept apart.
- Company tax registration number, branch codes ("0" for the main branch), structured branch address and activity code.
- Item codes: GS1 codes, or EGS codes requested from the ETA through a screen in ProERP that tracks approval.
- Unit types and other ETA code tables loaded and refreshed by a scheduled job.
- **ProERP Sign Agent**: a small Windows program on the PC that holds your USB signing token. It signs the invoices. Your token PIN is typed on that PC only and never leaves it.

### Main workflow

1. You post a sales invoice, credit note or debit note.
2. ProERP checks the data before sending: your tax number, branch code and address, activity code, customer type and tax number or national ID, item codes, unit types and tax types. Any missing data shows as a plain Arabic message before anything goes to the ETA.
3. ProERP builds the e-invoice with the same line math the ETA uses, so totals never differ.
4. The Sign Agent signs the document with your token.
5. ProERP sends it to the ETA in batches and follows the result.
6. The ETA status shows on the invoice and in lists.
7. Rejected (invalid) documents appear on a "rejected documents" screen with the reason in Arabic. You fix the data and send a corrected document.

### Timing alerts

- ProERP sends e-invoices on the day they are issued.
- The dashboard shows an alert when a document is still unsigned or unsent after 2 hours, and a high alert after the end of the business day.
- If the Sign Agent PC is off, the dashboard shows "sign agent offline" with the number of waiting documents.

### Cancel and reject

- You can cancel an accepted invoice inside the cancel window set by the ETA. After the window, you issue a credit note that refers to the original invoice.
- Credit notes refer to the original invoice numbers on the ETA, have the same issuer and receiver, and cannot exceed the original totals.
- Invoices received by your company from suppliers are listed, and you can reject one inside the ETA window.

### E-invoice states

| State | Meaning |
|---|---|
| Not sent | Posted, not queued yet |
| Queued | Waiting to be signed and sent |
| Awaiting signature | Waiting for the Sign Agent |
| Submitted | Sent, waiting for the ETA result |
| Valid | Accepted by the ETA |
| Invalid | Rejected by the ETA checks; needs a fix |
| Cancelled | Cancelled by you inside the window |
| Rejected | Rejected by the receiver |

### Printout

The invoice printout shows the ETA document number, a status line ("accepted by the tax authority" or "not sent yet") and a QR code or link to the document on the ETA portal.

## E-receipt (POS, consumers)

### Setup

- Each POS device is registered in ProERP and on the ETA portal (serial number, operating system version, model).
- Device credentials are stored encrypted on the server.
- Your company needs the consumer (B2C) registration on the ETA portal.
- Every sold item needs its ETA item code and unit type, and every branch needs a branch code and structured address.

### Main workflow

1. The cashier sells, even with no internet.
2. The POS builds the e-receipt on the device and links it to the device's previous receipt, as the ETA requires.
3. The printed receipt has a QR code that leads to the receipt on the ETA portal. It prints offline.
4. Receipts wait in a local queue on the device. A counter shows "N receipts not sent".
5. When the internet is back, receipts go to the server and then to the ETA, in the right order per device.
6. The cashier sees a warning when a receipt has waited 12 hours; the manager gets an alert at 20 hours, so receipts reach the ETA within 24 hours.

### Receipt rules

- Buyer name and ID are required when the buyer is a business, or when a consumer receipt reaches 150,000 EGP. The POS asks for them at that amount.
- Returns refer to the original receipt (up to 540 days). A return without a reference needs a special permission.
- Receipt types: general, retail, coffee shops and restaurants, general services, professional services, and their returns.
- The paper alone is not the e-receipt. Until the ETA accepts it, the system shows it as "queued".

## Saudi Arabia (country pack)

Status: later release.

### VAT

- Standard VAT rate 15%, stored as dated data like every other rate.
- Zero-rated and exempt supplies as tax codes with their reason codes.
- VAT return worksheet for the Saudi return.
- Amounts in Saudi riyal (SAR), with other currencies converted at the document rate.

### ZATCA e-invoicing (Fatoora), phase 2

- Invoices, credit notes and debit notes are built in the required electronic format (UBL 2.1 XML).
- Each invoice carries its cryptographic stamp, a hash linked to the previous invoice, and a unique id, as ZATCA requires.
- **Standard tax invoices** (business customers) are sent to ZATCA for clearance before they are given to the buyer.
- **Simplified tax invoices** (consumers, including POS receipts) carry the QR code and are reported to ZATCA after issue, within the time ZATCA sets.
- The **QR code** is printed on every simplified invoice, with the seller name, VAT number, date and time, total and VAT amount, and the other fields phase 2 requires.
- Each issuing unit (branch system or POS device) is onboarded with ZATCA and keeps its own certificate.
- ZATCA moves taxpayers into phase 2 in waves. Your company connects per the authority's schedule for its wave.
- Statuses and rejected invoices are shown with the reason, like the Egyptian e-invoice screens.

### Hijri dates

- Printouts and screens can show the Hijri date next to the normal date.

## United Arab Emirates (country pack)

Status: later release.

### VAT

- Standard VAT rate 5%, stored as dated data.
- Zero-rated and exempt supplies as tax codes.
- Tax invoice layout with the supplier's tax registration number (TRN).
- VAT return worksheet for the UAE return.
- Amounts in UAE dirham (AED).

### UAE e-invoicing

- The UAE is moving to e-invoicing in which invoices are exchanged through an **accredited service provider** on a Peppol-based network.
- ProERP will build invoices in the required electronic format and send them through the accredited provider you choose.
- The start dates for each group of businesses follow the authority's schedule and are not confirmed in this guide. The link will be ready before the date that applies to your company, as agreed in your contract.

## Key reports

| Report | Use |
|---|---|
| ETA status reconciliation | ProERP documents against ETA status (valid, invalid, rejected, not sent) by date and branch |
| Rejected documents | Every invalid document with the reason and a fix path |
| VAT return worksheet | Monthly or quarterly |
| Form 41 list | Quarterly withholding per supplier |
| Turnover against thresholds | VAT registration and simplified regime |
| E-receipt queue | Receipts waiting per device and their age |

## Settings

- Tax codes, groups and dates (updated by us with each law change during support).
- ETA credentials per company and environment.
- Branch codes, addresses and activity codes.
- POS devices and their ETA data.
- Sign Agent pairing.
- Withholding categories per supplier.

## Limits

- Signing uses a USB token through the Sign Agent. Signing with a hardware security module (HSM) comes in a later release.
- Sending through a third-party intermediary is not part of the first release.
- Direct link to the ETA payroll system waits for a public ETA specification. In the first release, ProERP exports the monthly payroll tax file in the ETA Excel layout (see the payroll chapter).
- ProERP gives warnings, not legal advice. Your accountant should review your tax setup.

## Status

| Part | Status |
|---|---|
| VAT 14% from a dated rate table on sales and supplier invoices | In the demo build |
| Full tax engine (table tax, fees, withholding, stamp), VAT return worksheet, Form 41 list | First release (v1) |
| E-invoice with Sign Agent, statuses, cancel, reject, item code requests | First release (v1) |
| E-receipt from the offline POS | First release (v1) |
| HSM signing, intermediary model, direct ETA payroll link | Later release |
| Saudi country pack: VAT 15%, ZATCA phase 2 e-invoicing with QR code | Later release |
| UAE country pack: VAT 5%, UAE e-invoicing through an accredited provider | Later release |
