import React from 'react';
import { Link, usePage } from '@inertiajs/react';
import { LayoutDashboard, Package, ShoppingBag, Wallet } from 'lucide-react';
import { cn } from '@/lib/utils';
import { __ } from '@/lib/i18n';

/** The seller dashboard's four tabs: Home, Products, Orders, Withdraw. */
export function SellerNav() {
    const { url } = usePage();
    const tabs = [
        { key: 'home', href: '/seller/dashboard', icon: LayoutDashboard },
        { key: 'products', href: '/seller/products', icon: Package },
        { key: 'orders', href: '/seller/orders', icon: ShoppingBag },
        { key: 'withdraw', href: '/seller/withdraw', icon: Wallet },
    ];

    return (
        <nav className="grid grid-cols-4 gap-1 rounded-2xl bg-black/5 p-1" aria-label={__('marketplace.seller_nav_label')}>
            {tabs.map((tab) => {
                const isActive = url.startsWith(tab.href);
                return (
                    <Link
                        key={tab.key}
                        href={tab.href}
                        aria-current={isActive ? 'page' : undefined}
                        className={cn(
                            'flex min-h-12 flex-col items-center justify-center gap-0.5 rounded-xl px-1 text-xs font-semibold sm:flex-row sm:gap-2 sm:text-sm',
                            isActive ? 'bg-white text-slate-900 shadow-sm' : 'text-slate-600 hover:text-slate-900',
                        )}
                    >
                        <tab.icon className="h-4 w-4" aria-hidden="true" />
                        {__(`marketplace.seller.nav.${tab.key}`)}
                    </Link>
                );
            })}
        </nav>
    );
}

/** The frame every seller page shares: title, the add-service button and the tabs. */
export function SellerPage({ children }: { children: React.ReactNode }) {
    return (
        <div className="mx-auto max-w-5xl space-y-6 px-4 py-8 sm:px-6">
            <div className="flex flex-wrap items-center justify-between gap-3">
                <h1 className="text-2xl font-bold text-slate-900 sm:text-3xl">{__('marketplace.seller.title')}</h1>
                <Link href="/marketplace/services/create" className="inline-flex min-h-11 items-center gap-2 rounded-full bg-slate-900 px-5 text-sm font-semibold text-white hover:bg-black">
                    {__('marketplace.seller.add_service')}
                </Link>
            </div>
            <SellerNav />
            {children}
        </div>
    );
}
