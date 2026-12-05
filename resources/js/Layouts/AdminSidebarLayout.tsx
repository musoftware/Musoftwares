import React, { PropsWithChildren, ReactNode, useEffect, useState } from 'react';
import { Head, Link, usePage } from '@inertiajs/react';
import { Languages, Menu } from 'lucide-react';
import SafeLink from '@/Components/SafeLink';
import ThemeToggle from '@/Components/ThemeToggle';
import ApplicationLogo from '@/Components/ApplicationLogo';
import { NavPanel, NavRail, SectionTabs, useAdminNav, type AdminNavState } from '@/Components/Admin/AdminNav';
import { Avatar, AvatarFallback } from '@/Components/ui/avatar';
import { DropdownMenu, DropdownMenuContent, DropdownMenuItem, DropdownMenuSeparator, DropdownMenuTrigger } from '@/Components/ui/dropdown-menu';
import { Sheet, SheetContent, SheetTitle } from '@/Components/ui/sheet';
import { TooltipProvider } from '@/Components/ui/tooltip';
import { useInertiaNotifications } from '@/hooks/useInertiaNotifications';
import { __ } from '@/lib/i18n';
import FloatingWhatsAppButton from '@/Components/FloatingWhatsAppButton';

interface AdminSidebarLayoutProps extends PropsWithChildren {
    title?: string;
    header?: ReactNode;
    user?: any;
    actions?: ReactNode;
}

function Brand() {
    return (
        <a href="/" className="flex h-16 shrink-0 items-center gap-2 border-b border-slate-200 px-5 dark:border-white/10">
            <ApplicationLogo className="h-6 w-6 fill-current text-slate-900 dark:text-white" />
            <span className="text-lg font-semibold tracking-tight">{__('general.admin_panel')}</span>
        </a>
    );
}

/** The rail and the list side by side: the menu on wide screens and inside the drawer on phones. */
function NavColumns({ nav }: { nav: AdminNavState }) {
    return (
        <div className="flex min-h-0 flex-1">
            <NavRail nav={nav} />
            <NavPanel nav={nav} />
        </div>
    );
}

function UserMenu({ user }: { user: any }) {
    const { locale } = usePage<any>().props;
    const otherLocale = locale === 'ar' ? 'en' : 'ar';
    const name: string = user?.name || '';
    const itemClass = 'cursor-pointer rounded-lg text-sm mb-1 dark:text-zinc-200 dark:hover:text-white';

    return (
        <DropdownMenu>
            <DropdownMenuTrigger className="relative shrink-0 outline-none" aria-label={name}>
                <Avatar className="h-9 w-9 cursor-pointer border border-slate-200 transition-opacity duration-150 hover:opacity-80 dark:border-white/10">
                    <AvatarFallback className="bg-slate-900 text-xs font-medium text-white dark:bg-white dark:text-slate-900">{name ? name.substring(0, 2).toUpperCase() : 'U'}</AvatarFallback>
                </Avatar>
            </DropdownMenuTrigger>
            <DropdownMenuContent align="end" className="isolate z-50 w-56 rounded-xl border border-slate-200 bg-white p-2 shadow-xl dark:border-white/10 dark:bg-zinc-900">
                <div className="mb-2 border-b border-slate-50 px-2 py-2 dark:border-white/5">
                    <p className="truncate text-sm font-medium text-slate-900 dark:text-white">{name}</p>
                    <p className="truncate text-xs text-slate-500 dark:text-zinc-400">{user?.email || ''}</p>
                </div>
                <DropdownMenuItem className={itemClass} asChild>
                    <SafeLink href={route().has('dashboard') ? route('dashboard') : '#'}>{__('general.dashboard')}</SafeLink>
                </DropdownMenuItem>
                <DropdownMenuItem className={itemClass} asChild>
                    <Link href={route().has('profile.edit') ? route('profile.edit') : '#'}>{__('general.profile')}</Link>
                </DropdownMenuItem>
                {/* plain link: a full page load switches language and direction; SetLocale saves the choice */}
                <DropdownMenuItem className={itemClass} asChild>
                    <a href={`${typeof window !== 'undefined' ? window.location.pathname : '/admin'}?lang=${otherLocale}`} lang={otherLocale} className="flex items-center gap-2">
                        <Languages className="h-4 w-4 text-slate-500 dark:text-zinc-400" />
                        {__('client_home.nav.language')}
                    </a>
                </DropdownMenuItem>
                <DropdownMenuSeparator className="dark:bg-white/10" />
                <DropdownMenuItem className="cursor-pointer rounded-lg text-sm text-slate-900 focus:bg-red-50 focus:text-slate-900 dark:text-zinc-200 dark:focus:bg-red-950/30 dark:focus:text-red-400" asChild>
                    <Link href={route().has('logout') ? route('logout') : '#'} method="post" as="button" className="w-full text-start">{__('general.log_out')}</Link>
                </DropdownMenuItem>
            </DropdownMenuContent>
        </DropdownMenu>
    );
}

/** On phones the whole menu sits in a drawer: the tabs on top, then the rail and the list. It closes when a page opens. */
function PhoneMenu({ nav }: { nav: AdminNavState }) {
    const [open, setOpen] = useState(false);
    useEffect(() => setOpen(false), [nav.path]);

    return (
        <>
            <button type="button" onClick={() => setOpen(true)} className="flex h-11 w-11 shrink-0 items-center justify-center rounded-lg text-slate-700 hover:bg-slate-100 lg:hidden dark:text-slate-200 dark:hover:bg-white/10" aria-label={__('admin.nav_open_menu')}>
                <Menu className="h-5 w-5" />
            </button>
            <Sheet open={open} onOpenChange={setOpen}>
                <SheetContent side="left" className="flex w-[min(22rem,92vw)] flex-col gap-0 bg-white p-0 sm:max-w-none dark:bg-[#0f172a]">
                    <SheetTitle className="sr-only">{__('general.admin_panel')}</SheetTitle>
                    <Brand />
                    <SectionTabs nav={nav} className="shrink-0 border-b border-slate-200 px-2 dark:border-white/10" />
                    <NavColumns nav={nav} />
                </SheetContent>
            </Sheet>
        </>
    );
}

export default function AdminSidebarLayout({ title, header, user, children, actions }: AdminSidebarLayoutProps) {
    useInertiaNotifications();
    const { auth } = usePage<any>().props;
    const nav = useAdminNav();

    return (
        <TooltipProvider>
            <div className="flex min-h-screen w-full overflow-x-clip bg-slate-50 text-slate-900 transition-colors duration-200 dark:bg-[#090d16] dark:text-slate-100">
                {title && <Head title={title} />}
                <aside className="sticky top-0 hidden h-screen w-[22rem] shrink-0 flex-col border-e border-slate-200 bg-white lg:flex dark:border-white/10 dark:bg-[#0f172a]">
                    <Brand />
                    <NavColumns nav={nav} />
                </aside>
                <main className="flex min-w-0 flex-1 flex-col">
                    <header className="sticky top-0 z-10 border-b border-slate-200 bg-white shadow-sm transition-colors dark:border-white/10 dark:bg-[#0f172a]" style={{ paddingTop: 'env(safe-area-inset-top, 0px)' }}>
                        <div className="flex min-h-16 items-center gap-3 px-4">
                            <PhoneMenu nav={nav} />
                            <div className="min-w-0 flex-1">
                                {typeof header === 'string' ? <h1 className="truncate text-lg font-semibold text-slate-800 dark:text-slate-100">{header}</h1> : header}
                            </div>
                            {actions && <div className="hidden items-center gap-2 sm:flex">{actions}</div>}
                            <ThemeToggle className="h-9 w-9" />
                            <UserMenu user={user || auth?.user} />
                        </div>
                        <SectionTabs nav={nav} className="hidden border-t border-slate-100 px-2 lg:flex dark:border-white/5" />
                    </header>
                    <div className="flex-1 p-4 sm:p-6 lg:p-8">
                        <div className="mx-auto w-full max-w-7xl">{children}</div>
                    </div>
                </main>
                <FloatingWhatsAppButton />
            </div>
        </TooltipProvider>
    );
}
