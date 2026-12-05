import { LayoutDashboard, Users, Building2, DollarSign, Settings, Briefcase, CreditCard, Link2, ListTodo, BarChart3, Wand2, Mail, BookOpen, ClipboardCheck, Laptop, ShoppingBag, LifeBuoy, MessageSquare, Clock, Ticket, Smartphone, Gift, House, Server, type LucideIcon } from 'lucide-react';

export type SubItem = { title: string; url: string; fullReload?: boolean; badgeCountKey?: string; alsoActiveOn?: string[] };

/** One entry of the rail: a page, or a group of pages shown in the side list. */
export type MenuItem = {
  /** Translation key for the menu label. */
  title: string;
  url: string;
  icon: LucideIcon;
  badgeCountKey?: string;
  subItems?: SubItem[];
};

/** One part of the admin's work: a tab at the top. */
export type Section = { key: string; label: string; icon: LucideIcon; items: MenuItem[] };

export type MenuLink = { title: string; url: string; icon: LucideIcon; badgeCountKey?: string; fullReload?: boolean };

export const sections: Section[] = [
  {
    key: 'home',
    label: 'admin.sidebar_section_home',
    icon: House,
    items: [
      { title: 'admin.sidebar_dashboard', url: '/admin/dashboard', icon: LayoutDashboard },
      { title: 'admin.sidebar_setup', url: '/admin/setup', icon: ClipboardCheck },
    ],
  },
  {
    key: 'ai',
    label: 'admin.sidebar_section_ai',
    icon: Wand2,
    items: [
      { title: 'admin.sidebar_builder', url: '/admin/builder', icon: Wand2 },
      { title: 'admin.sidebar_system_trials', url: '/admin/builder/system-trials', icon: Laptop },
      { title: 'admin.sidebar_system_subscriptions', url: '/admin/builder/subscriptions', icon: Server },
      { title: 'admin.sidebar_assistant_chats', url: '/admin/assistant-chats', icon: MessageSquare },
      { title: 'admin.sidebar_prompt_gallery', url: '/admin/prompts', icon: BookOpen },
    ],
  },
  {
    key: 'support',
    label: 'admin.sidebar_section_support',
    icon: LifeBuoy,
    items: [
      { title: 'admin.sidebar_tickets', url: '/admin/tickets', icon: LifeBuoy, badgeCountKey: 'open_tickets' },
      { title: 'admin.sidebar_guest_tickets', url: '/admin/guest-tickets', icon: Ticket },
      { title: 'admin.sidebar_busy_times', url: '/admin/busy-times', icon: Clock },
    ],
  },
  {
    key: 'work',
    label: 'admin.sidebar_section_work',
    icon: Briefcase,
    items: [
      {
        title: 'admin.sidebar_tasks',
        url: '/admin/tasks',
        icon: ListTodo,
        subItems: [
          { title: 'admin.sidebar_pending_tasks', url: '/admin/tasks/pending', badgeCountKey: 'pending_tasks' },
          { title: 'admin.sidebar_tasks_list', url: '/admin/tasks/as_list' },
          { title: 'admin.sidebar_board_explorer', url: '/admin/tasks/board-explorer' },
          { title: 'admin.sidebar_task_calendar', url: '/admin/tasks/calendar' },
          { title: 'admin.sidebar_client_tasks', url: '/admin/tasks/client-tasks' },
          { title: 'admin.sidebar_employee_todos', url: '/admin/employee-todos' },
        ],
      },
      {
        title: 'admin.sidebar_projects_contracts',
        url: '/admin/work',
        icon: Briefcase,
        subItems: [
          { title: 'admin.sidebar_projects', url: '/admin/projects' },
          { title: 'admin.sidebar_contracts', url: '/admin/contracts' },
          { title: 'admin.sidebar_contract_price_list', url: '/admin/contract-price-items' },
          { title: 'admin.sidebar_project_cost_estimator', url: '/estimator' },
          { title: 'admin.sidebar_hours_calendar', url: '/admin/hours-calendar' },
          { title: 'admin.sidebar_website_services', url: '/admin/website-services' },
          { title: 'admin.sidebar_micro_services', url: '/admin/micro-services' },
        ],
      },
    ],
  },
  {
    key: 'money',
    label: 'admin.sidebar_section_money',
    icon: DollarSign,
    items: [
      {
        title: 'admin.sidebar_invoices',
        url: '/admin/invoices',
        icon: DollarSign,
        subItems: [
          { title: 'admin.sidebar_clients_dues_board', url: '/admin/invoices/dues' },
          { title: 'admin.sidebar_unpaid_invoices', url: '/admin/invoices/unpaid' },
          { title: 'admin.sidebar_suspended_invoices', url: '/admin/invoices/suspended' },
          { title: 'admin.sidebar_archived_invoices', url: '/admin/invoices/archive' },
          { title: 'admin.sidebar_all_invoices', url: '/admin/invoices' },
        ],
      },
      {
        title: 'admin.sidebar_finance_business',
        url: '/admin/finance',
        icon: BarChart3,
        subItems: [
          { title: 'admin.sidebar_finance_overview', url: '/admin/finance' },
          { title: 'admin.sidebar_costs', url: '/admin/business/costs' },
          { title: 'admin.sidebar_income', url: '/admin/business/income' },
          { title: 'admin.sidebar_recurring', url: '/admin/business/recurring/costs', alsoActiveOn: ['/admin/business/recurring'] },
          { title: 'admin.sidebar_reports', url: '/admin/business/reports', alsoActiveOn: ['/admin/business/balance-report'] },
          { title: 'admin.sidebar_transactions', url: '/admin/transactions' },
          { title: 'admin.sidebar_payment_links', url: '/admin/payment-links' },
          { title: 'client_systems.index_title', url: '/admin/client-systems' },
          { title: 'admin.sidebar_currencies', url: '/admin/currencies', alsoActiveOn: ['/admin/currency-exchanges'] },
        ],
      },
      {
        title: 'admin.sidebar_seller_payout',
        url: '/admin/seller',
        icon: CreditCard,
        subItems: [
          { title: 'admin.sidebar_payouts', url: '/admin/payouts' },
          { title: 'admin.sidebar_payment_methods', url: '/admin/payment-methods' },
          { title: 'admin.sidebar_withdraw_requests', url: '/admin/withdraw-requests' },
          { title: 'admin.sidebar_earning_analyze', url: '/admin/users/earning-analyze' },
          { title: 'admin.sidebar_private_cowork', url: '/admin/users/co-work' },
          { title: 'admin.sidebar_vouchers', url: '/admin/vouchers' },
          { title: 'admin.sidebar_coupons', url: '/admin/coupons' },
        ],
      },
    ],
  },
  {
    key: 'sales',
    label: 'admin.sidebar_section_sales',
    icon: ShoppingBag,
    items: [
      {
        // selling and licensing the desktop programs, in one place
        title: 'admin.sidebar_programs',
        url: '/admin/software-products',
        icon: Laptop,
        subItems: [
          { title: 'admin.sidebar_software_products', url: '/admin/software-products' },
          { title: 'admin.sidebar_marketing', url: '/admin/marketing' },
          { title: 'admin.sidebar_serial_softwares', url: '/admin/serial-softwares' },
          { title: 'admin.sidebar_serial_devices', url: '/admin/serial-devices' },
          { title: 'admin.sidebar_user_assignments', url: '/admin/serial-user-devices' },
          { title: 'admin.sidebar_quick_activate', url: '/admin/serial-devices-quick-activate' },
        ],
      },
      { title: 'admin.sidebar_apk_gallery', url: '/admin/apk-gallery', icon: Smartphone },
      { title: 'admin.sidebar_daily_gift_lines', url: '/admin/daily-gift-lines', icon: Gift },
      {
        title: 'admin.sidebar_shop',
        url: '/admin/shop',
        icon: ShoppingBag,
        subItems: [
          { title: 'admin.sidebar_shop_orders', url: '/admin/shop/orders' },
          { title: 'admin.sidebar_shop_products', url: '/admin/shop/products' },
          { title: 'admin.sidebar_shop_categories', url: '/admin/shop/categories' },
        ],
      },
      {
        title: 'admin.sidebar_marketplace',
        url: '/admin/marketplace',
        icon: Building2,
        subItems: [
          { title: 'admin.sidebar_orders', url: '/admin/marketplace/orders' },
          { title: 'admin.sidebar_quotations', url: '/admin/marketplace/quotations' },
          { title: 'admin.sidebar_all_services', url: '/admin/marketplace/all-services' },
          { title: 'admin.sidebar_pending_services', url: '/admin/marketplace/pending-services' },
          { title: 'admin.sidebar_categories', url: '/admin/marketplace/categories' },
          { title: 'admin.sidebar_service_playbooks', url: '/admin/marketplace/service-playbooks' },
          { title: 'admin.sidebar_landing_pages', url: '/admin/marketplace/service-landing-pages' },
          { title: 'admin.sidebar_digital_books', url: '/admin/digital-products' },
          { title: 'admin.sidebar_upload_book_pdf', url: '/admin/digital-products/create' },
          { title: 'admin.sidebar_book_categories', url: '/admin/digital-products/categories' },
        ],
      },
    ],
  },
  {
    key: 'people',
    label: 'admin.sidebar_section_people',
    icon: Users,
    items: [
      {
        title: 'admin.sidebar_user_content',
        url: '/admin/users-content',
        icon: Users,
        subItems: [
          { title: 'admin.sidebar_users', url: '/admin/users' },
          { title: 'admin.sidebar_kyc_verification', url: '/admin/kyc' },
          { title: 'admin.sidebar_plans', url: '/admin/plans' },
          { title: 'admin.sidebar_points_control', url: '/admin/points_controller' },
          { title: 'admin.sidebar_point_packages', url: '/admin/point-packages' },
          { title: 'admin.sidebar_commissions', url: '/admin/commissions' },
          { title: 'admin.sidebar_blog_articles', url: '/admin/blog-articles' },
        ],
      },
      {
        title: 'admin.sidebar_section_messages',
        url: '/admin/messages',
        icon: Mail,
        subItems: [
          { title: 'admin.sidebar_bulk_notify', url: '/admin/notifications/broadcast' },
          { title: 'admin.sidebar_winback_campaigns', url: '/admin/winback' },
          { title: 'admin.sidebar_email_templates', url: '/admin/email-templates' },
          { title: 'admin.sidebar_outgoing_emails', url: '/admin/outgoing-emails' },
        ],
      },
    ],
  },
  {
    key: 'system',
    label: 'admin.sidebar_section_system',
    icon: Settings,
    items: [
      { title: 'admin.sidebar_short_links', url: '/admin/shortlinks', icon: Link2 },
      {
        title: 'admin.sidebar_system_settings',
        url: '/admin/system',
        icon: Settings,
        subItems: [
          { title: 'admin.sidebar_settings', url: '/admin/settings' },
          { title: 'admin.sidebar_security_rate_limits', url: '/admin/settings/security' },
          { title: 'admin.sidebar_partner_gateway_b2b_api', url: '/admin/partner-gateway' },
          { title: 'privacy_compliance.admin_dsr_page_title', url: '/admin/privacy-requests' },
          { title: 'admin.sidebar_charity', url: '/admin/charity-counter' },
          { title: 'admin.sidebar_migrations', url: '/admin/system/migrations' },
        ],
      },
    ],
  },
];

/** What a role that is not an admin may see: whole menu entries by their address, and single pages inside the others. */
type Access = { entries: string[]; pages: string[] };

const ROLE_ACCESS: Record<string, Access> = {
  accountant: { entries: ['/admin/invoices', '/admin/finance', '/admin/seller'], pages: ['/admin/hours-calendar'] },
  support_agent: { entries: ['/admin/tickets', '/admin/guest-tickets'], pages: [] },
  moderator: { entries: ['/admin/tickets'], pages: [] },
};

/** The limited role of this account, or null for a full admin who sees everything. */
export function limitedRole(roles: string[]): string | null {
  if (roles.includes('admin') || roles.includes('super_admin')) return null;
  return Object.keys(ROLE_ACCESS).find((name) => roles.includes(name)) ?? null;
}

/** The entry as this role sees it: whole, cut down to the pages it may open, or not at all. */
function entryFor(item: MenuItem, access: Access): MenuItem | null {
  if (access.entries.includes(item.url)) return item;
  const pages = item.subItems?.filter((sub) => access.pages.includes(sub.url)) ?? [];
  return pages.length > 0 ? { ...item, subItems: pages } : null;
}

export function sectionsFor(role: string | null): Section[] {
  const access = role ? ROLE_ACCESS[role] : null;
  if (!access) return role ? [] : sections;
  return sections
    .map((section) => ({ ...section, items: section.items.map((item) => entryFor(item, access)).filter((item): item is MenuItem => item !== null) }))
    .filter((section) => section.items.length > 0);
}

/** Every page of the menu by its address. A menu entry whose own address is also one of its pages names that page. */
export function menuLinks(visible: Section[]): Record<string, MenuLink> {
  const links: Record<string, MenuLink> = {};
  visible.flatMap((section) => section.items).forEach((item) => {
    item.subItems?.forEach((sub) => { links[sub.url] ??= { title: sub.title, url: sub.url, icon: item.icon, badgeCountKey: sub.badgeCountKey, fullReload: sub.fullReload }; });
    if (!item.subItems || !links[item.url]) links[item.url] = { title: item.title, url: item.url, icon: item.icon, badgeCountKey: item.badgeCountKey };
  });
  return links;
}

export const isUnder = (path: string, base: string) => path === base || path.startsWith(base + '/');

/** The addresses that light up a page or an entry: its own and any it also covers. */
const addressesOf = (target: MenuItem | SubItem): string[] => [target.url, ...('alsoActiveOn' in target ? target.alsoActiveOn ?? [] : [])];

/** How closely an entry matches the open page: the length of its longest matching address, or 0. */
export function matchLength(path: string, item: MenuItem): number {
  const targets: (MenuItem | SubItem)[] = [item, ...(item.subItems ?? [])];
  const hits = targets.flatMap(addressesOf).filter((base) => isUnder(path, base));
  return Math.max(0, ...hits.map((base) => base.length));
}

export const isSubActive = (path: string, sub: SubItem) => addressesOf(sub).some((base) => isUnder(path, base));

/** The section and entry that hold the open page, by the closest address. */
export function locate(path: string, visible: Section[]): { section: Section | null; item: MenuItem | null } {
  let best = { section: null as Section | null, item: null as MenuItem | null, length: 0 };
  visible.forEach((section) => section.items.forEach((item) => {
    const length = matchLength(path, item);
    if (length > best.length) best = { section, item, length };
  }));
  return { section: best.section, item: best.item };
}
