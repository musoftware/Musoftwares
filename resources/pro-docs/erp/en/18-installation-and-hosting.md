# Installation, Hosting and System Requirements

ProERP runs either on your own server inside your company or hosted by Musoftwares on a server in Egypt, from the same build, with one database per company group, automatic backups, safe upgrades and an offline licence that never stops your work.

## Two ways to run ProERP

| | On your own server (on-premises) | Hosted by Musoftwares in Egypt |
|---|---|---|
| Where | A server in your office or your data center | A server in an Egyptian data center |
| Who runs the server | Your IT team, with our remote support | Musoftwares |
| Internet needed for daily work | No, works on your local network; internet is needed for the tax authority, WhatsApp, gateways and updates | Yes |
| Your data | Your database on your server | One separate database and application for your company |
| Secure connection (HTTPS) | Yes, also on the local network | Yes |
| Outside notices (tax authority callbacks, payment gateways, couriers) | Need a public address or a relay; otherwise ProERP checks for results itself | Direct |
| Backups | Our backup agent to a local disk plus an external disk or your cloud storage | Managed by us, kept in several copies |
| Hosting fee | None to us | As agreed in your contract |

Both use the same software. You can move from one to the other later with a backup and restore.

Hosting in Egypt or on your own server keeps personal data inside Egypt, which matters under Egypt's Personal Data Protection Law 151/2020 (see the security chapter).

## What is installed

| Part | Where it runs | Purpose |
|---|---|---|
| ProERP server | Your server or our hosting | The application, API and background jobs |
| Database (MySQL 8.4 LTS) | Same server or a separate database server | All your data |
| Files folder | Same server, or object storage when hosted | Attachments, PDFs |
| ProERP Sign Agent | A Windows PC with the USB signing token | Signs e-invoices (Egypt) |
| ProERP local agent | A Windows or Linux PC on the shop network | Silent receipt printing, cash drawer, label printers, older fingerprint devices |
| Browsers | Every user's PC, tablet or phone | Daily work; no installation needed |
| ProERP Mobile | Android and iPhone | Approvals, attendance, van sales, field jobs, stock counts, self-service |

## System requirements

### Server (on-premises)

| Item | Requirement |
|---|---|
| Operating system | Linux (Ubuntu LTS recommended). Installed with Docker Compose or as native services. |
| Database | MySQL 8.4 LTS (installed with ProERP if you do not have one) |
| Runtime | Node.js 22 LTS (included in the installation) |
| Disk | SSD only |
| Network | A fixed local address; a public address if you want direct tax authority callbacks and mobile access from outside |
| Time | Server clock synced with internet time (required by the tax authority) |
| Backups | A second disk or external storage for backup copies |

### Server sizing

These are starting points. We confirm the final size after we review your number of users, branches, documents per day and history to import.

| Company size | Typical use | Processor | Memory | Disk (SSD) |
|---|---|---|---|---|
| Small | Up to about 15 active users, one or two branches | 4 cores | 16 GB | 200 GB |
| Medium | About 50 active users, several branches and POS devices | 8 cores | 32 GB | 500 GB |
| Large | More than 50 active users or very high document volume | Sized by a load test | Sized by a load test | Sized by a load test |

ProERP is tested on a 4-core, 16 GB server with 2 million invoices and 10 million ledger lines. On that data, the targets are:

| Operation | Target (95% of requests) |
|---|---|
| Open a list page | Under 0.5 seconds |
| Save an invoice | Under 0.7 seconds |
| Standard report for one year | Under 5 seconds, otherwise it runs in the background and notifies you |
| Global search | Under 0.2 seconds |

### User devices

| Device | Requirement |
|---|---|
| PC or laptop | A recent Chrome, Edge or Firefox; screen of 1280 pixels or wider recommended for accountants |
| Tablet and phone | A recent browser; every feature works from 360 pixels wide |
| POS device | A PC or tablet with a recent browser, a barcode scanner, and a thermal printer (58 mm or 80 mm); a cash drawer if needed |
| Sign Agent PC (Egypt e-invoice) | Windows, with the USB signing token from an approved provider, switched on during working hours |
| ProERP Mobile | A recent Android or iPhone |
| Fingerprint devices | ZKTeco devices that can push to a server, or older ones through the local agent; other devices by file import |
| Printers | Thermal receipt printers, label printers and A4 printers are checked before go-live |

## Installation steps

1. **Pre-check**: we review your server (or prepare hosting), network, printers and devices.
2. **Install**: ProERP server, database, backups and secure connection.
3. **Company setup**: the setup wizard with your template (see the templates chapter).
4. **Tax authority**: your ETA credentials, branch codes and Sign Agent pairing.
5. **Devices**: POS devices, printers, local agent, fingerprint devices.
6. **Data**: test import, review, final import.
7. **Go-live**: first real documents, then close support for two weeks.

## Backups

| Item | Rule |
|---|---|
| Frequency | Nightly full backup of the database and files, plus continuous change logs |
| Encryption | Backups are encrypted |
| Kept | 14 daily, 8 weekly and 12 monthly copies |
| Restore test | Every month, a backup is restored automatically into a test database and checked (row counts and a balanced trial balance) |
| Admin screen | Shows "last good backup" and "last tested restore"; turns red when too old |
| Target, hosted | Lose at most 15 minutes of data; back in service within 4 hours |
| Target, on-premises | Lose at most one day of data; back in service within one working day |

## Upgrades

ProERP upgrades follow fixed safety steps:

1. **Pre-check**: disk, database version, and that **every one of your scripts, print layouts and reports works with the new version**.
2. **Backup**: a forced backup that cannot be skipped.
3. **Maintenance mode**: a read-only banner for users.
4. **Upgrade** module by module.
5. **Re-apply your template and your own changes**, with a report of anything that needs your choice.
6. **Health checks**. On failure, the backup is restored automatically.

For on-premises buyers we offer an **upgrade rehearsal**: we restore your backup on our server, upgrade it, run your key reports, then schedule the real upgrade.

Release rhythm: fixes every two weeks when needed, a minor version every quarter, a major version at most once a year.

## Licence

- The licence is a file signed by Musoftwares with your company name, tax number, user limit, templates and modules, and maintenance end date.
- It is checked offline. No internet connection to us is needed.
- If the licence check fails, only a banner shows to the admin. **The system never stops your work and never locks your data.** Export is always open.

## Health and diagnostics

- `/api/health` for your monitoring tools.
- An admin diagnostics page: database, disk, background jobs, failed jobs, sign agent, tax authority queue age, backup age, licence state.
- Every failed job, connector error or tax authority rejection shows on a screen and raises a notice. Nothing fails silently.

## Status

| Part | Status |
|---|---|
| Server with database setup, schema migration, health check | In the demo build |
| Installer (Docker Compose and native), upgrade tool with forced backup and automatic restore, backup agent and monthly restore test, signed licence file, diagnostics page, hosted operations tool | First release (v1) |
| Sign Agent and local agent | First release (v1) |
| ProERP Mobile | First release (v1) |
