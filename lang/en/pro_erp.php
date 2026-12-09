<?php

return [
    'name' => 'ProERP',
    'page_title' => 'ProERP: a full ERP for your company for EGP 300,000 | Musoftwares',
    'meta_description' => 'ProERP is a full ERP for your company: accounts, stock, sales, purchasing, POS, HR and payroll, ready for the Egyptian e-invoice and e-receipt, with a template for each kind of business. One payment of EGP 300,000.',
    'kicker' => 'The first PRO system from Musoftwares',
    'headline' => 'Your whole company on one system you own',
    'lead' => 'Accounts, stock, sales, purchasing, POS, HR and payroll in one place. Arabic first, ready for Egyptian tax rules, and shaped to the way you work.',
    'price' => 'EGP 300,000',
    'price_note' => 'One payment per company, no fee per user.',
    'demo_action' => 'Book a live demo',
    'whatsapp_action' => 'Ask on WhatsApp',
    'whatsapp_text' => 'Hello, I would like to know more about ProERP',
    'deposit_name' => 'ProERP deposit',
    'deposit_title' => 'Book a live demo with a deposit of :amount',
    'deposit_text' => 'The deposit books a live demo on work like yours, where we hear your needs in detail. If you go ahead, the deposit comes off the EGP 300,000. If you do not, the deposit is not refunded, because it pays for preparing and giving the demo.',
    'deposit_action' => 'Pay the deposit and book',
    'deposit_note' => 'Paid online by card. After payment we contact you on WhatsApp to set the demo time.',
    'trial_title' => 'Try it for 24 hours',
    'trial_text' => 'A trial copy with a ready company and sample data, where you try invoices, stock and reports yourself. We are preparing it now. Until it opens, book a live demo and we answer every question.',
    'trial_soon' => 'The trial opens soon',
    'first_companies' => 'We are taking requests from the first companies now.',

    'modules_title' => 'Every part of your company',
    'modules_text' => 'The system is built from modules. You turn on what your work needs; the rest stays hidden until you need it.',
    'modules' => [
        ['slug' => 'accounting', 'later' => 'fixed assets, cheques and cost centers', 'doc' => 'accounting-and-finance', 'icon' => 'ri-book-2-line', 'title' => 'Accounting', 'text' => 'Journal entries, a ready Egyptian chart of accounts, cost centers, banks, cash and cheques, fixed assets, period close, balance sheet and income statement.'],
        ['slug' => 'sales', 'later' => 'sales orders, price lists and debt aging', 'doc' => 'sales-and-customers', 'icon' => 'ri-store-2-line', 'title' => 'Sales', 'text' => 'Quotations, sales orders, invoices and returns, price lists and discounts, customer balances and aging.'],
        ['slug' => 'purchasing', 'later' => 'purchase requests and orders, landed costs', 'doc' => 'purchasing-and-suppliers', 'icon' => 'ri-shopping-cart-2-line', 'title' => 'Purchasing', 'text' => 'Purchase requests, orders and supplier invoices, landed costs on items, supplier balances.'],
        ['slug' => 'stock', 'later' => 'transfers, counts, batches, expiry dates and serial numbers', 'doc' => 'stock-and-warehouses', 'icon' => 'ri-archive-stack-line', 'title' => 'Stock', 'text' => 'Many warehouses and branches, transfers and counts, batches, expiry dates and serial numbers, weighted average cost.'],
        ['slug' => 'pos', 'later' => true, 'doc' => 'pos', 'icon' => 'ri-computer-line', 'title' => 'POS', 'text' => 'A point of sale that keeps working when the internet drops, and sends receipts to the tax authority when it is back.'],
        ['slug' => 'hr', 'later' => 'leave, attendance and fingerprint devices', 'doc' => 'hr-attendance-payroll', 'icon' => 'ri-team-line', 'title' => 'HR and payroll', 'text' => 'Employee files, contracts, leave, attendance from fingerprint devices, and payroll with social insurance and salary tax.'],
        ['slug' => 'manufacturing', 'later' => true, 'doc' => 'manufacturing', 'icon' => 'ri-tools-line', 'title' => 'Manufacturing', 'text' => 'Bills of materials, work orders, production cost and material issue.'],
    ],

    'templates_title' => 'A ready template for your kind of business',
    'templates_text' => 'Instead of setting dozens of options, you pick your kind of business and the system sets itself up: screens, accounts, reports and invoice layouts. The templates come from years of experience with the systems we sell.',
    'templates' => ['Shops and supermarkets', 'Wholesale and distribution', 'Restaurants and cafes', 'Pharmacies', 'Clinics and medical centers', 'Contracting', 'Factories', 'Real estate', 'Service centers', 'Schools and nurseries'],

    'custom_title' => 'Shaped to your work',
    'custom_text' => 'Add fields, screens, approval steps, print layouts and reports without code. When you need more, the system has its own simple scripting language, Qayd, which you can write in Arabic or English.',
    'custom_points' => [
        'Your changes are stored on their own, so updates never wipe them.',
        'Formulas and rules are tried on real records before they go live.',
        'Every script runs with the user\'s permissions and cannot go past them.',
    ],
    'code_caption' => 'A Qayd formula: line total with tax',
    'code' => 'round(qty * price * 1.14, 2)',

    'tax_title' => 'Ready for Egyptian tax rules',
    'tax_points' => [
        ['title' => 'E-invoice', 'text' => 'Invoices are sent to the tax authority and signed with your token, and you see the state of each one.'],
        ['title' => 'E-receipt', 'text' => 'POS receipts with a QR code, sent on time even when the internet drops for a while.'],
        ['title' => 'VAT and withholding', 'text' => 'Tax rates are stored with their dates, so when the law changes we update the rate without touching the code.'],
        ['title' => 'Payroll by the law', 'text' => 'The new labour law, social insurance, salary tax and the minimum wage.'],
    ],

    'api_title' => 'API and full documentation',
    'api_text' => 'Everything in the system has an API, so you can connect it to your online store, payment gateways or any program you use. It comes with full documentation in Arabic and English for every screen, every API and the Qayd language.',
    'api_points' => ['An API for every screen, made by itself for the fields you add', 'Instant notices to your programs when an invoice is made or paid', 'Links to Egyptian payment gateways, WhatsApp and fingerprint devices'],

    'includes_title' => 'What EGP 300,000 includes',
    'includes' => [
        'The system is yours for your company, with no fee per user',
        'Every module your business needs, with its template',
        'Company setup, chart of accounts, taxes and invoice layouts with your logo',
        'Moving your data from Excel or your old system',
        'Training for your team by role',
        'Close support for the first two weeks after go-live',
        'On your own server, or with us on a server in Egypt',
        'You can export all your data at any time',
    ],

    'steps_title' => 'How we work',
    'steps' => [
        ['title' => 'Deposit and live demo', 'text' => 'You pay a deposit of EGP 10,000 that comes off the price, and we set a time to show you the system on work like yours and hear what you need.'],
        ['title' => 'Plan', 'text' => 'We write down the scope, the template, the changes and the dates.'],
        ['title' => 'Setup and data', 'text' => 'We set up the company and move customers, items and balances.'],
        ['title' => 'Training and go-live', 'text' => 'We train the team and run it with you until work flows.'],
    ],

    'faq_title' => 'Common questions',
    'faq' => [
        ['q' => 'What is the difference between a Simple system and PRO?', 'a' => 'A Simple system does one job, like a cashier or a debt book. It has a fair price and you try it on your own. PRO is for the whole company with all its departments and branches, and we set it up, move your data and train your team.'],
        ['q' => 'Why is there a deposit before the demo?', 'a' => 'A live demo is prepared on work like yours and takes our team\'s time, so the deposit makes sure that time goes to a serious company. If you buy, the EGP 10,000 comes off the price.'],
        ['q' => 'Do I pay every month?', 'a' => 'No. It is one payment and the system keeps working. If you want updates and support after the support period, there is an optional yearly plan.'],
        ['q' => 'Does it work without internet?', 'a' => 'The POS keeps working when the internet drops and sends when it is back. If the system is on a server in your company, it works on your local network.'],
        ['q' => 'Can I move my data from my old system?', 'a' => 'Yes. We move customers, suppliers, items, the chart of accounts and opening balances from Excel or your old system.'],
        ['q' => 'I have a Simple system from Musoftwares. Can I move up to PRO?', 'a' => 'Yes. We move your data from it into the template for the same kind of business.'],
        ['q' => 'Who can change the system?', 'a' => 'Anyone with the right permission can add fields and reports without code. Bigger changes in Qayd are made by us or by your own developer, with full documentation.'],
    ],
];
