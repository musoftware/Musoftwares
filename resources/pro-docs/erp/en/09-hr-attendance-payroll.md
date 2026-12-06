# HR, Attendance and Payroll

The HR modules keep employee files and contracts, collect attendance from fingerprint devices and phones, manage leave balances, and run payroll with social insurance, tax, loans, payslips and bank files, following Egyptian Labour Law 14/2025 in the first release and Saudi and UAE rules through their country packs in a later release.

Most of this chapter describes Egypt. The section "Saudi Arabia and UAE payroll" near the end lists what the Gulf country packs add.

## Purpose

Payroll in Egypt has many rules that change every year: insurable wage limits, tax brackets, the minimum wage and the new labour law. ProERP stores every rate, bracket and limit as dated data with its source, so a law change is a data update. Every number on a payslip can be traced back to the rate and the attendance behind it.

## HR

### Employee file

- Code, full Arabic name (four parts) and English name.
- National ID, checked for 14 digits and read for birth date, governorate and gender; stored encrypted.
- Passport number, birth date, gender, nationality, marital status, children, military status, mobile.
- Hire date and status (active, suspended, left).
- Social insurance number and health scheme (current health insurance or Universal Health Insurance).
- Disability flag and card number (for the legal 5% rule).
- Bank details and pay method: bank, payroll card, cash or wallet.
- **Documents** with issue and expiry dates; alerts 60, 30 and 7 days before expiry (work permits, residence).

### Organization

- Departments (a tree), positions with headcount, grades with salary ranges.
- **Employment record by date**: position, manager, contract, shift group, pay group, cost center, work pattern (on-site, remote, part-time, flexible, job share). Salary and changes are always read by date, so history is never lost.

### Contracts (Labour Law 14/2025)

- Contract types: indefinite, fixed term, part-time, remote, flexible, job sharing.
- Probation up to 3 months, and only once per employer. ProERP checks this.
- Notice period 3 months.
- Weekly hours, job title, place of work, start and end dates, renewals.
- Contract printed in Arabic. A second language is allowed for foreign workers; Arabic wins.

### Leaving work

- **Resignation workflow**: the employer decides within 10 days (no answer means accepted); the worker may withdraw within 10 days; the labour authority ratification is recorded.
- Notice does not run during leave.
- **Final settlement** document: reason, last day, leave cash-out, notice pay, compensation (entered by you; the system does not decide legal compensation), loan deduction.
- Reminder for the social insurance leaving notice.

## Attendance

### Sources of punches

| Source | How |
|---|---|
| Fingerprint and face devices (ZKTeco) | Devices push punches to ProERP over the network, or the local agent pulls them from older devices |
| ProERP Mobile app | Check-in and check-out with GPS inside a geofence around the branch (100 meters by default), optional selfie, flag when a fake location app is detected |
| Manual entry | By an allowed user, logged |
| Import | CSV or Excel from any other device |

- Location is taken only at check-in and check-out, never tracked in the background.
- Biometric data (fingerprint, selfie) needs a written consent record, and a non-biometric option is always offered.
- Offline phone punches keep the device time and are marked "offline punch" for review.

### Shifts and rosters

- Shift: start, end, break minutes, crossing midnight, grace minutes in and out, minimum hours for a full day, night hours (22:00 to 06:00), flexible shifts with core hours.
- Rosters per employee or group, by pattern and dates.

### Daily attendance

- ProERP computes each day from the raw punches: first in, last out, worked minutes, late minutes, early leave minutes, day overtime, night overtime, and status (present, absent, leave, holiday, rest day).
- Days are always recomputed from raw punches, so changing a shift fixes past days correctly.
- Days can be locked after review.
- **Late rules table**: from-to minutes, occurrence number, deduction.
- **Overtime counts only if approved.**

### Working time checks (Labour Law 14/2025)

- 8 hours a day or 48 hours a week, not counting breaks.
- Breaks at least 1 hour in total; no more than 5 hours in a row.
- One paid weekly rest day after 6 working days.
- Overtime rates: +35% for day hours and +70% for night hours (settings).
- **Pregnancy**: one hour less per day from the sixth month; no overtime during pregnancy and for 6 months after birth (hard block); two nursing breaks of 30 minutes for 2 years.
- Night work for women: a "night work allowed" flag per shift with a warning.
- ProERP flags violations on the attendance screen.

## Leave

- Leave types with: paid percent, which balance it uses, maximum per request and per year, maximum times in service, minimum service, gender, document needed, whether weekends count, accrual method and carry-over rule.
- **Leave ledger** per employee: accrual, taken, adjustment, cash-out, expiry. The balance is always the sum of the ledger.
- Leave requests with approval (submitted, approved, rejected), from the desk or the phone.
- Official holidays calendar; holidays inside a leave are not counted.

Egyptian leave values are loaded ready, for example:

| Leave | Rule loaded |
|---|---|
| Annual | 15 days in the first year, 21 days after, 30 days after 10 years or at age 50, 45 days for people with disability; at least 6 days in a row each year |
| Casual | 7 days a year, at most 2 per request, taken from annual leave |
| Maternity | 120 days paid, up to 3 times |
| Paternity | 1 day, up to 3 times |
| Childcare | Unpaid, up to 2 years, up to 3 times, in firms with 50 or more staff |
| Hajj | 30 days, once, after 5 years of service |
| Exams | Paid exam days with notice |
| Sick leave | Rates and periods as settings, reviewed by your HR advisor |

Rules where official sources differ (such as carry-over years and pay for working on official holidays) are settings with a safe default, and we note them for your labour lawyer.

## Payroll (Egypt)

### Pay items

- Earnings, deductions and employer costs.
- Each item: taxable or not, insurable or not, fixed or variable, how it is calculated (fixed amount, percent of another item, Qayd formula, from attendance, from an import), its account, shown on the payslip or not, and rounding.
- Employee pay items with start and end dates.
- **Loans and advances**: principal, installment, start month, skip months, guarantor, approval.

### Calculation order

1. Earnings.
2. Proration for days worked.
3. Insurable wage, clamped between the minimum and maximum insurable wage.
4. Social insurance: employee share and employer share.
5. Taxable income.
6. Salary tax, cumulative year to date by default (annualized method as an option).
7. Martyrs' fund contribution.
8. Loans, advances, penalties and court orders.
9. Net pay. ProERP checks that net pay is not below zero and that pay is not below the minimum wage.

### Egyptian rules loaded as dated data

| Rule | Value loaded |
|---|---|
| Social insurance (Law 148/2019) | Employee 11%, employer 18.75%, stored per insurance branch so risky work and Universal Health Insurance governorates can be set |
| Insurable wage limits 2026 | Minimum 2,700 EGP, maximum 16,700 EGP per month |
| Universal Health Insurance governorates | Medical shares: employee 1%, employer 4% |
| Salary tax personal exemption | 20,000 EGP per year |
| Salary tax brackets | Stored as a dated tax table and updated by us when the law or its reading changes |
| Deductions before tax | Employee insurance share; private insurance and pension premiums within the legal limit (the lower of 15% of net income or 10,000 EGP a year) |
| Martyrs' fund | 0.05% of gross monthly salary, after tax, for employees under the labour law except casual and daily workers |
| Minimum wage, private sector | 7,000 EGP from 1 March 2025; 8,500 EGP from 1 January 2027 |
| Annual raise | Reminder report for the legal minimum yearly raise |

Your company chooses whether insurable wage is fixed from January or follows the actual monthly wage, as a setting.

### Payroll run

1. Create a run for a pay group and month, with attendance cut-off dates.
2. Calculate. Each line keeps an explanation: which rate row, which base, which tax band.
3. Review the variance against last month.
4. Approve (two approval levels).
5. Pay: bank file, cash sheet or wallet file.
6. Post the payroll journal: expense by cost center, insurance payable, tax payable, fund payable, loans receivable, net pay payable.
7. Close the run.

Retro pay (a raise given late) is added through the next run.

### Outputs

- **Payslip PDF** in Arabic, with amount in words and a masked national ID; optional password.
- **Bank file engine**: per-bank layouts (fixed width, CSV or Excel; header and footer; date and amount formats; Arabic encodings), built from real bank samples.
- Cash sheet with a signature column.
- Wallet payment file.
- **ETA monthly payroll tax file** in the official Excel layout (the unified payroll tax system is required for all employers). Corrections go to the yearly settlement, not as negative values.
- **Social insurance forms and lists** as printable PDF and Excel files. There is no direct link, because the insurance authority has no public API.
- Training fund list.
- Workforce statement for the Ministry of Labour (every January).

## Saudi Arabia and UAE payroll

Status: later release, through the Saudi and UAE country packs. The HR, attendance, leave and payroll run screens are the same. The country pack changes the rules, the forms and the files.

| Point | Saudi Arabia | United Arab Emirates |
|---|---|---|
| Currency | SAR | AED |
| Social insurance | GOSI contributions for Saudi and non-Saudi employees, with rates stored as dated data | Pension contributions for UAE nationals, with rates stored as dated data |
| End-of-service gratuity | Calculated by the Saudi labour law formula: half a month's wage for each of the first five years, then a full month for each later year; reduced amounts on resignation by years of service | Calculated by the UAE labour law formula: 21 days of basic wage for each of the first five years, then 30 days for each later year, within the legal maximum |
| Gratuity provision | Monthly accrual entry so the liability is always in the balance sheet | Same |
| Salary payment | WPS salary file in the required layout | WPS salary file (SIF) in the required layout |
| Leave and working time | Country leave types and working hours loaded as settings | Same |
| Dates | Hijri date display option on screens, payslips and contracts | Gregorian by default; Hijri display option |
| Documents | Iqama and work permit expiry alerts | Emirates ID, visa and labour card expiry alerts |

Exact rates, limits and file layouts follow the official rules when each country pack is released. They are stored as dated data, so a change is an update, not new code.

## Documents and their states

| Document | States |
|---|---|
| Leave request | Submitted, approved, rejected |
| Overtime request | Submitted, approved |
| Loan | Pending, active, closed |
| Payroll run | Draft, calculated, approved, paid, closed |
| Final settlement | Draft, posted |
| Commission statement (from sales) | Calculated, approved, paid |

## Key reports

| Report | Use |
|---|---|
| Attendance and lateness | Per employee, department, branch |
| Leave balances | From the leave ledger |
| Payroll summary | Per run, department, cost center |
| Insurance and tax liabilities | What to pay and when |
| Documents expiring | Work permits, residence |
| Headcount and turnover | |
| Workforce statement | Yearly, Ministry of Labour |

## Settings

- Shifts, rosters, grace minutes, late rules, geofences.
- Leave types and holiday calendar.
- Pay items and formulas.
- Pay groups and cut-off dates.
- Tax method (cumulative or annualized).
- Insurable wage method.
- Bank file layouts.
- Approval levels for leave, overtime, loans and payroll.

## Limits

- ProERP does not decide legal compensation in disputes. It is an input field.
- Direct link with the ETA payroll system: later release, when the ETA publishes a specification.
- Direct link with the social insurance authority: later, when an official API exists.
- Saudi and UAE payroll (GOSI, gratuity, WPS files): later release, through the country packs.
- Some legal points are not fully settled in official texts. They are settings with safe defaults, and the product gives warnings, not legal advice.

## Status

| Part | Status |
|---|---|
| HR, attendance (devices, phone, import), leave, payroll Egypt, payslips, bank files, ETA and insurance exports, final settlement | First release (v1) |
| Employee self-service on the phone (check-in, leave requests, payslips) | First release (v1), in ProERP Mobile |
| Direct ETA payroll link, direct insurance link | Later release |
| Saudi payroll (GOSI, gratuity, WPS) and UAE payroll (gratuity, WPS) | Later release |
