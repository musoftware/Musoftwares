# Reports, Dashboards and Printing

ProERP ships ready financial, operations and HR reports with drill-down to the documents behind every number, a report builder, role dashboards, scheduled reports by email or WhatsApp, and Arabic-correct printing for A4 documents, thermal receipts, labels and cheques.

## Reports

### Principles

- **Every number opens its documents.** Click a total and see the invoices or entries behind it.
- **Permissions apply everywhere.** A cashier who cannot see cost cannot see it in a report, an export or the API either. Reports are where systems often leak data; ProERP tests every permission rule on reports.
- **Fast on large data.** Standard reports for one year aim to finish within 5 seconds. Longer reports run in the background and notify you when ready.

### Standard reports

| Finance | Operations | HR |
|---|---|---|
| Trial balance (opening, movement, closing, tree level) | Sales by item, customer, salesperson, branch, day | Attendance and lateness |
| General ledger and account statement | Gross profit | Leave balances |
| Income statement (monthly columns, against last year, against budget) | Stock balance and value | Payroll summary |
| Balance sheet | Item movement card | Insurance and tax liabilities |
| Cash flow (indirect) | Slow and dead stock | |
| Changes in equity | Reorder suggestions | |
| Customer and supplier statements and ageing | Purchases by supplier | |
| VAT return worksheet | POS shift close | |
| Form 41 withholding list | Near expiry | |
| ETA status reconciliation | | |
| Bank reconciliation | | |
| Profit and loss per cost center | | |
| Fixed asset register | | |
| Cheque portfolio by due date | | |

Each module chapter lists its own reports in more detail.

### Report builder

- Choose a data source and up to two levels of linked records (for example invoice lines with their item and the item group).
- Choose columns, filters, grouping and totals.
- Add **formula columns** in Qayd (for example margin percent).
- Show the result as a table, a pivot or a chart.
- Save it for yourself, for a role, or as a default.

### Pivots

- Grouping is done on the server, so pivots stay fast.
- Up to 10,000 cells on screen.
- Export the pivot as values.

### Charts

- Line, bar, stacked bar, and a number with its change.
- Pie charts only for 2 to 5 parts. No 3D charts.
- One color-blind-safe palette, with words next to colors.
- The time axis runs left to right in both languages.

### Saved views and schedules

- Any list or report can be saved with its filters.
- **Schedules**: daily, weekly (Saturday by default) or monthly, in the Cairo time zone.
- Delivery by email (PDF or Excel), by WhatsApp (a summary with a signed link, using an approved message template), or in the app.
- A schedule runs with the permissions of its owner and stops if that user is disabled.
- Links in messages are signed, expire after 7 days, and need login for sensitive reports.

### Export

- Excel with real numbers and dates (not text), right-to-left sheet, frozen header and totals.
- CSV in UTF-8 with the marker that makes Excel read Arabic correctly.
- PDF.
- Every export is recorded in the audit log. Exports over 50,000 rows need a special permission.

### SQL reports

- For a special role only.
- Only on published read-only views, with a read-only database user, row limits and a 30-second limit.

## Dashboards

- Each role sees its own dashboard: the owner, the accountant, the branch manager, the cashier.
- Widgets: a number with its change, a chart, a short list, links.
- One main number per widget, so the page reads in seconds.
- Example owner dashboard: sales today against last week, cash per cash box, low stock, top items, debts due.
- Alerts on the dashboard: e-invoices unsent after 2 hours, sign agent offline, e-receipts waiting, failed jobs, backup age.

## Printing

### How printing works

- Print layouts are HTML pages with Qayd formulas, turned into PDF by a built-in browser engine. This engine shapes Arabic letters correctly, so Arabic never breaks on paper.
- PDFs of posted documents are kept, so a reprint is identical.
- Reprints are logged.

### Ready layouts

- 4 to 6 ready layouts per document type.
- Settings: logo, accent color, columns shown, header and footer text in Arabic and English, paper size (A4, A5, letter, 80 mm, 58 mm), margins, bank details, terms, signature and stamp image, Arabic and English side by side.
- Admins can edit the layout code with live preview and version history.
- A free drag-and-drop page designer is not part of the first release.

### Amount in words

Invoices, receipts, cheques and payslips print the amount in words in Arabic ("فقط ألف وخمسمائة جنيه مصري لا غير") or English.

### Tax authority marks

- E-receipt: QR code that opens the receipt on the tax authority portal, printable offline.
- E-invoice: the ETA document number, a status line ("accepted by the tax authority" or "not sent yet") and a link or QR to the document on the portal.

### Thermal receipts (58 mm and 80 mm)

- The whole receipt is printed as an image at the printer's dot width, so Arabic is always correct on any thermal printer.
- Faster native text printing only on printers we have certified.
- Two print paths, both included: browser print, or the local agent for silent printing and the cash drawer.

### Other printouts

- Barcode and shelf labels (Code 128, EAN-13, QR) for common label printers.
- Cheques on Egyptian bank layouts.
- Delivery notes, count sheets.
- Payslips, with an optional password.

## Screens and ease of use

These rules apply to every screen, including reports:

- **Arabic first, right to left.** Every screen, report, PDF and receipt is tested in Arabic.
- **Keyboard first** for accountants: Ctrl+K opens a command palette for screens, records, actions and reports; Enter moves to the next field; Ctrl+S saves; Ctrl+Enter saves and posts; Alt+P prints. Press "?" to see all shortcuts.
- **Phones**: every feature works at 360 pixels wide. Tables become stacked lines, never removed.
- **Accessibility**: built to the WCAG 2.2 AA standard: large touch targets, visible focus, clear contrast, status never shown by color alone.
- Lists: choose columns, filters, grouping, totals over the full result, quick filters ("Mine", "Unpaid", "This month"), saved filters, export.
- Per user: language, Arabic-Indic or Western digits, date format, Saturday as first day of the week, optional Hijri date.

## Status

| Part | Status |
|---|---|
| Trial balance, general ledger, income statement, balance sheet, customer and supplier balances, stock balance, item movement, owner dashboard, invoice print | In the demo build |
| All other standard reports, report builder, pivots, charts, schedules, Excel and PDF export, role dashboards | First release (v1) |
| PDF engine, ready layouts with settings, layout editor, thermal raster printing, labels, cheques | First release (v1) |
| Drag-and-drop page designer | Not planned for the first release |
