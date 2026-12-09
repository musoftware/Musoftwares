import MarketplaceLayout from '@/Layouts/MarketplaceLayout';
import { Head, Link } from '@inertiajs/react';
import Pagination from '@/Components/Pagination';
import { SellerPage } from '@/Components/Marketplace/Seller/SellerNav';
import { OrderList, SellerOrderRow } from '@/Components/Marketplace/Seller/OrderList';
import { cn } from '@/lib/utils';
import { __ } from '@/lib/i18n';

interface Props {
    orders: { data: SellerOrderRow[]; links: any[] };
    toDoOnly: boolean;
}

export default function SellerOrders({ orders, toDoOnly }: Props) {
    const filter = (href: string, label: string, active: boolean) => (
        <Link href={href} aria-current={active ? 'page' : undefined} className={cn('inline-flex min-h-11 items-center rounded-full px-4 text-sm font-semibold', active ? 'bg-slate-900 text-white' : 'bg-white text-slate-700 shadow-sm hover:bg-slate-50')}>
            {label}
        </Link>
    );

    return (
        <MarketplaceLayout>
            <Head title={__('marketplace.seller.nav.orders')} />
            <SellerPage>
                <div className="flex flex-wrap gap-2">
                    {filter('/seller/orders?show=todo', __('marketplace.seller.filter_todo'), toDoOnly)}
                    {filter('/seller/orders', __('marketplace.seller.filter_all'), !toDoOnly)}
                </div>
                <OrderList orders={orders.data} />
                {orders.links?.length > 3 && <Pagination links={orders.links} />}
            </SellerPage>
        </MarketplaceLayout>
    );
}
