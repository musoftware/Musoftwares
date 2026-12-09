import React from 'react';
import { cn, formatMoney } from '@/lib/utils';
import { __ } from '@/lib/i18n';

export interface SellerOrderRow {
    id: number;
    title: string;
    buyer: string | null;
    amount: number;
    currency: string | null;
    step: string;
    step_label: string;
    needs_action: boolean;
    url: string;
}

const STEP_STYLE: Record<string, string> = {
    paid: 'bg-amber-50 text-amber-800',
    working: 'bg-sky-50 text-sky-800',
    delivered: 'bg-indigo-50 text-indigo-800',
    completed: 'bg-emerald-50 text-emerald-800',
    cancelled: 'bg-slate-100 text-slate-600',
};

/** One row per order; each opens the order page (a Blade page, so a plain link). */
export function OrderList({ orders }: { orders: SellerOrderRow[] }) {
    if (orders.length === 0) {
        return <p className="rounded-2xl bg-white p-6 text-center text-sm text-slate-500 shadow-sm">{__('marketplace.seller.no_orders')}</p>;
    }

    return (
        <ul className="divide-y divide-slate-100 overflow-hidden rounded-2xl bg-white shadow-sm">
            {orders.map((order) => (
                <li key={order.id}>
                    <a href={order.url} className="flex flex-wrap items-center gap-x-4 gap-y-2 p-4 hover:bg-slate-50">
                        <span className="min-w-0 flex-1 basis-48">
                            <span className="block truncate font-semibold text-slate-900">#{order.id} · {order.title}</span>
                            {order.buyer && <span className="block text-xs text-slate-500">{__('marketplace.seller.buyer', { name: order.buyer })}</span>}
                        </span>
                        <span className={cn('rounded-full px-2.5 py-0.5 text-xs font-semibold', STEP_STYLE[order.step] ?? STEP_STYLE.working)}>
                            {order.step_label}
                        </span>
                        <span className="text-sm font-semibold text-slate-900" dir="ltr">{formatMoney(order.amount, order.currency)}</span>
                    </a>
                </li>
            ))}
        </ul>
    );
}
