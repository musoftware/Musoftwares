import MarketplaceLayout from '@/Layouts/MarketplaceLayout';
import { Head, Link, usePage } from '@inertiajs/react';
import { formatMoney } from '@/lib/utils';
import { SellerPage } from '@/Components/Marketplace/Seller/SellerNav';
import { OrderList, SellerOrderRow } from '@/Components/Marketplace/Seller/OrderList';
import { __ } from '@/lib/i18n';

interface Props {
    stats: { total_sales: number; active_products: number; pending_payouts: number; to_do: number };
    recent_orders: SellerOrderRow[];
}

function Stat({ label, value, href }: { label: string; value: React.ReactNode; href?: string }) {
    const body = (
        <>
            <span className="block text-sm text-slate-500">{label}</span>
            <span className="mt-1 block text-2xl font-bold text-slate-900" dir="ltr">{value}</span>
        </>
    );
    const style = 'block rounded-2xl bg-white p-4 shadow-sm';

    return href ? <Link href={href} className={`${style} hover:shadow-md`}>{body}</Link> : <div className={style}>{body}</div>;
}

export default function SellerDashboard({ stats, recent_orders }: Props) {
    const currency = (usePage().props as any).auth?.user?.currency;

    return (
        <MarketplaceLayout>
            <Head title={__('marketplace.seller.title')} />
            <SellerPage>
                {stats.active_products === 0 && (
                    <Link href="/marketplace/services/create" className="block rounded-2xl border-2 border-dashed border-slate-300 bg-white p-6 text-center font-semibold text-slate-700 hover:border-slate-400">
                        {__('marketplace.seller.first_service')}
                    </Link>
                )}
                <div className="grid grid-cols-2 gap-3 lg:grid-cols-4">
                    <Stat label={__('marketplace.seller.to_do')} value={stats.to_do} href="/seller/orders?show=todo" />
                    <Stat label={__('marketplace.seller.sales')} value={formatMoney(stats.total_sales, currency)} />
                    <Stat label={__('marketplace.seller.held')} value={formatMoney(stats.pending_payouts, currency)} href="/seller/withdraw" />
                    <Stat label={__('marketplace.seller.active_products')} value={stats.active_products} href="/seller/products" />
                </div>
                <section className="space-y-3">
                    <div className="flex items-center justify-between gap-3">
                        <h2 className="text-lg font-bold text-slate-900">{__('marketplace.seller.recent_orders')}</h2>
                        <Link href="/seller/orders" className="inline-flex min-h-11 items-center text-sm font-semibold text-[#0071e3]">{__('marketplace.seller.all_orders')}</Link>
                    </div>
                    <OrderList orders={recent_orders} />
                </section>
            </SellerPage>
        </MarketplaceLayout>
    );
}
