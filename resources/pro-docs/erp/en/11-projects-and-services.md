# Projects and Services

The projects and service modules track projects, tasks and timesheets with project billing, and run service contracts, customer devices, tickets and field visits by technicians, including work from the phone.

## Purpose

Service and project companies sell time, skill and visits, not boxes. ProERP tracks the hours and costs of every project, bills the customer in the way you agreed (fixed price, milestones, or time and material), and makes sure every service contract produces its visits and invoices on time.

## Projects

### Features

- Project card: customer, billing type, budget amount, budget hours, project manager, cost center.
- **Billing types**: fixed price, by milestone, time and material, non-billable (internal).
- **Tasks** with assignee, due date, estimated hours, milestone and stage. Tasks show as a list, a kanban board or a calendar.
- **Timesheets**: employee, task, date, hours, billable or not, cost rate and bill rate.
- Every expense, purchase and journal line can carry the project, so project profit is complete.
- Project billing: create invoices from approved billable timesheets or from milestones in one step. Each timesheet line remembers the invoice line that billed it, so nothing is billed twice.
- Budget against actual for hours and money.

### Main workflow

1. Create the project and choose the billing type.
2. Break the work into tasks and milestones.
3. Team members log time on tasks, from the desk or the phone.
4. The manager approves timesheets.
5. At month end or at each milestone, create the customer invoice.
6. Watch the project profit report: revenue against labour and other costs.

### Project states

Planned, active, on hold, done, cancelled.

## Service contracts and field service

### Features

- **Service contract**: customer, covered devices, start and end, billing cycle, amount, visits per period, coverage, response time (hours), auto-renew.
- **Customer devices**: item, serial number, install date, warranty end, location, service interval.
- **Tickets**: customer requests and complaints with priority and assignment.
- **Field jobs**: technician, scheduled time, arrival time with GPS, parts used from the technician's van stock, labour minutes, photos, customer signature, customer rating.
- Recurring invoices from contracts, by billing cycle.
- Scheduled visits from contracts, by service interval.
- Contract expiry alerts and renewal.
- Technicians work from the **ProERP Mobile** app, offline when needed.

### Main workflow

1. Sign a service contract and record the customer's devices.
2. ProERP plans the periodic visits and the recurring invoices.
3. A customer call opens a ticket. A dispatcher assigns a technician.
4. The technician sees the job on the phone, marks "on the way", arrives (GPS recorded), does the work, takes photos, uses parts from the van stock and gets the customer's signature.
5. Parts leave the van warehouse. Labour and parts outside the contract are billed.
6. The customer rates the visit.
7. Before the end date, the contract shows as expiring and can be renewed.

### States

| Document | States |
|---|---|
| Service contract | Active, expiring, expired, renewed |
| Field job | Scheduled, on the way, in progress, done, cannot complete |

## Related packs

Some business templates add their own service records through packs (see the templates chapter):

- **Job orders**: job card for a car or device, with intake (complaint, km reading, photos), estimate, customer approval, deposit, labour and parts lines, and a status board. Used by the car workshop and maintenance templates.
- **Field visits**: customer sites and devices with service intervals and visit routes by area. Used by the field service template.
- **Bookings**: appointments with resources and WhatsApp confirmation. Used by clinics, therapy centers and salons.

## Key reports

| Report | Use |
|---|---|
| Project profit | Revenue against cost per project |
| Hours by employee, project, task | Utilisation |
| Unbilled timesheets | Revenue not invoiced yet |
| Budget against actual | Hours and money |
| Contracts expiring | Renewals |
| Visits done against planned | Service level |
| Response time against contract | Service level |
| Technician performance and ratings | |
| Parts used per job and technician | |

## Settings

- Billing types and default rates per employee or role.
- Timesheet approval rules.
- Contract billing cycles and visit intervals.
- Response times per contract.
- Van warehouses per technician.

## Limits

- No advanced resource leveling or Gantt-based scheduling in the first release.
- The Field service business template follows the module and may come in a later release.

## Status

| Part | Status |
|---|---|
| Projects, tasks, timesheets, project billing | First release (v1) |
| Service contracts, customer devices, tickets, field jobs, recurring invoices | First release (v1) |
| Technician app (photos, signature, van stock) | First release (v1), in ProERP Mobile |
| Job orders and bookings packs | With their templates (see the templates chapter) |
