# CRM and WhatsApp

The CRM module tracks leads, sales opportunities and follow-up activities, with WhatsApp as the main way to talk to customers, and lets every document (quotation, invoice, statement, reminder) be sent on WhatsApp from where it is.

## Purpose

In Egypt and the Gulf, most customer talk happens on WhatsApp. ProERP puts the WhatsApp chat at the center of the lead screen, links every message to the customer record, and keeps the follow-up visible to the sales manager. Nothing depends on one salesperson's personal phone.

## Features

### Leads

- Name, phone (international form), governorate.
- WhatsApp consent with date.
- **Source**: WhatsApp, Facebook, Instagram, call, walk-in, website, referral.
- Campaign, items of interest, assigned salesperson.
- Duplicate check by phone number.
- One click turns a qualified lead into a customer and an opportunity.

### Opportunities

- Customer, expected amount, probability percent, expected close date.
- **Stages** (default): new, qualified, quotation sent, negotiation, won or lost. Your admin can change the stages.
- Lost reason, chosen from a list, for the lost-deals report.
- Shown as a kanban board. Dragging a card runs the same rules as the "Move to" menu.
- Quotations made from the opportunity stay linked to it.

### Activities

- Types: call, WhatsApp, visit, meeting, task.
- Due date and time, assignee, result, linked record.
- Overdue activities are shown in red on the salesperson's list and the manager's dashboard.
- Calendar view.

### WhatsApp

- Uses the official WhatsApp Business platform. Each company connects its own WhatsApp Business account.
- **The WhatsApp chat is the main panel of the lead and the customer screen.** Incoming and outgoing messages are saved with the record.
- **Send documents**: quotations, invoices, statements, receipts, payslips and reports can be sent from their screen as PDF.
- Outside the 24-hour chat window, messages use **approved message templates** (for example "your invoice is ready", "payment reminder"), as WhatsApp requires. Inside the window, free text is allowed.
- Message status: sent, delivered, read, failed.
- Automatic messages from rules or Qayd scripts (for example an installment reminder 3 days before the due date; see the Qayd chapter).
- Messages are sent only to people who gave consent. The consent date and source are kept.
- Medical text is never sent on WhatsApp from the clinic template.
- Account and message costs from the WhatsApp platform: as agreed in your contract.

### Customer inbox (pack)

Some templates turn on the **customer inbox** pack:

- One shared inbox for WhatsApp and website chat, with assignment to team members.
- Smart suggested answers.
- Campaigns to customers who gave consent.

### Other channels

- SMS through a connected SMS provider.
- Email for documents and reports.

## Main workflow

1. A message arrives on WhatsApp from a new number. ProERP creates a lead with source "WhatsApp".
2. The sales manager assigns it, or a rule assigns it by governorate.
3. The salesperson chats from the lead screen and logs the next activity.
4. When the lead is serious, it becomes a customer and an opportunity.
5. The salesperson sends a quotation on WhatsApp from the opportunity.
6. The opportunity moves through stages. Won: the quotation becomes a sales order. Lost: a reason is chosen.
7. After the sale, invoices and payment reminders go on WhatsApp by template.

## Documents and their states

| Record | States |
|---|---|
| Lead | New, contacted, qualified, junk |
| Opportunity | New, qualified, quotation sent, negotiation, won, lost |
| Activity | Planned, done, cancelled; overdue is calculated |
| Message | Sent, delivered, read, failed |

## Key reports

| Report | Use |
|---|---|
| Sales pipeline by stage and salesperson | Expected revenue |
| Leads by source and campaign | Which channel works |
| Conversion rate | Leads to customers to won deals |
| Lost reasons | Why deals are lost |
| Overdue activities | Follow-up discipline |
| Message delivery | Failed messages |

## Settings

- Opportunity stages and lost reasons.
- Lead sources and campaigns.
- Assignment rules.
- WhatsApp account link and approved templates (Arabic and English).
- Which documents can be sent and by which roles.

## Limits

- Marketing automation (multi-step campaigns) and lead scoring are not part of the core.
- Direct electronic marketing may need a separate licence under Egyptian data protection law. ProERP warns the admin; your company is responsible for the licence.
- Messages that WhatsApp rejects (for example a template not approved) are shown as failed with the reason, never lost silently.

## Status

| Part | Status |
|---|---|
| Leads, opportunities, activities, kanban and calendar | First release (v1) |
| WhatsApp link, sending documents, approved templates, message status | First release (v1) |
| Customer inbox pack with smart answers and campaigns | With the templates that use it |
