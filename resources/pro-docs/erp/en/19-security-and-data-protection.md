# Security and Data Protection

ProERP protects your data with encrypted connections, encryption of sensitive fields, strict permissions, a tamper-evident audit log, tested backups and full export at any time, and it gives you the tools you need to follow Egypt's Personal Data Protection Law 151/2020.

## Security standard

- ProERP is built and tested against the OWASP Application Security Verification Standard (ASVS), level 2. This is a public checklist for business applications that handle sensitive data.
- Every release passes automatic security checks on the code and its libraries.
- An outside penetration test is planned before general sale, and then on a regular schedule.
- A public security page explains how to report a security problem to us.

## Encryption

| Where | How |
|---|---|
| Between devices and the server | HTTPS with TLS 1.2 or newer, also on a local network |
| Sensitive fields in the database | AES-256-GCM field encryption (for example national ID numbers, bank account numbers, salaries, medical notes, API secrets) |
| Encryption keys | Kept outside the database, so a copied database alone cannot be read |
| Passwords | One-way hashing with Argon2id; never stored as text |
| Backups | Encrypted |
| Shared links (invoice or payslip links) | Signed, and expire after 7 days |

## Access control

- Three layers of permissions: actions, record rules and sensitive fields (see the roles and permissions chapter).
- Hidden fields are removed from screens, reports, exports, search, prints, the API and scripts.
- Two-step login is required for admin, accountant and HR roles.
- Access to health data and salary data is logged, so you can see who opened which record.
- Every important action is in an append-only audit log with a hash chain.

## Personal data protection (Egypt Law 151/2020)

Egypt's Personal Data Protection Law 151/2020 sets rules for anyone who collects or processes personal data of people in Egypt. Your customers, employees and patients are such people.

### Who is responsible

| Party | Role |
|---|---|
| Your company | **Controller**: you decide why and how personal data is used |
| Musoftwares, when we host ProERP | **Processor**: we process data only on your instructions |
| Musoftwares, when ProERP runs on your server | We do not hold your data. Support access is only with your permission and is logged. |

When we host ProERP, we sign a **data processing agreement** with you. It covers security, confidentiality, staff access, breach notice to you, and return or deletion of data at the end of the contract.

### Tools inside ProERP

| Tool | What it does |
|---|---|
| Hosting in Egypt | Hosted data stays in an Egyptian data center; on-premises data stays on your server |
| Consent records | Records what each person agreed to, when, and through which channel (for example WhatsApp marketing). Withdrawal is recorded the same way. |
| Data subject requests | A screen to handle a person's request to see, correct or delete their data, with a due date and a record of the answer |
| Data export for a person | Exports everything stored about one person in a readable file |
| Deletion or anonymization | Removes or hides a person's personal data while keeping the accounting documents that the law requires you to keep |
| Retention rules | Scheduled jobs delete or anonymize personal data after the period you set per data type |
| Record of processing | A list of what personal data you hold, why, where and for how long |
| Data protection officer | A field for your data protection officer's name and contact, shown where needed |
| Breach log | Records any data breach: what happened, what data, how many people, actions taken, and notice dates |
| Access logs | Who viewed health and salary records |
| Biometric consent | Fingerprint and face attendance need the employee's recorded consent |

### Breach notice

If personal data is breached, the law requires notice to the Personal Data Protection Center within 72 hours, and notice to the affected people within 3 working days. The breach log helps you meet these times and keeps the evidence. When we host your system, we tell you at once so you can notify on time.

### Important note

ProERP gives you the tools. Following the law is still the duty of your company as controller: your policies, your notices to customers and staff, and your licences where the law asks for them. The law sets fines for violations. Please check the details with your legal adviser, since the executive regulations and their dates are set by the authorities.

## Backups and recovery

| Item | Rule |
|---|---|
| Frequency | Nightly full encrypted backup, plus continuous change logs |
| Kept | 14 daily, 8 weekly and 12 monthly copies |
| Restore test | Monthly automatic restore into a test database, checked by row counts and a balanced trial balance |
| Hosted target | Lose at most 15 minutes of data; back in service within 4 hours |
| On-premises target | Lose at most one day of data; back in service within one working day |

## Your data is yours

- **Full export at any time**: all your data as Excel, CSV and JSON files, plus a full database backup file. No request to us is needed.
- The licence never locks your data, even if maintenance ends or the licence check fails.
- At the end of a hosting contract, we hand you a full backup and then delete your data, as agreed in the data processing agreement.

## Status

| Part | Status |
|---|---|
| HTTPS, password hashing, audit log with hash chain, sensitive field permissions, full export of master data and documents | In the demo build |
| Field encryption with keys outside the database, two-step login, signed expiring links, access logs on health and salary data | First release (v1) |
| Consent records, data subject requests, retention jobs, record of processing, breach log, DPO field, biometric consent | First release (v1) |
| Backup agent and monthly restore test | First release (v1) |
| Outside penetration test | Planned before general sale |
| Saudi and UAE data protection settings | In a later release, with the country packs |
