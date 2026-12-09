import MarketplaceLayout from '@/Layouts/MarketplaceLayout';
import { Head, Link, router } from '@inertiajs/react';
import Pagination from '@/Components/Pagination';
import { SellerPage } from '@/Components/Marketplace/Seller/SellerNav';
import { cn, formatMoney } from '@/lib/utils';
import { __ } from '@/lib/i18n';
import { useConfirm } from '@/hooks/useConfirm';

interface Product {
    id: number;
    title: string;
    status: string;
    cover_image: string | null;
    url: string;
    generate_serials: boolean;
    landing_page_exists: boolean;
    category?: { name: string } | null;
    packages: { price: number; currency?: { currency: string } | null }[];
}

const STATUS_STYLE: Record<string, string> = {
    active: 'bg-emerald-50 text-emerald-800',
    suspended: 'bg-rose-50 text-rose-800',
    rejected: 'bg-rose-50 text-rose-800',
};

function statusLabel(status: string): string {
    const key = `marketplace.seller.status.${status}`;
    const label = __(key);
    return label === key ? status : label;
}

const link = 'inline-flex min-h-11 items-center text-sm font-semibold';

export default function SellerProducts({ products }: { products: { data: Product[]; links: any[] } }) {
    const { confirm, confirmDialog } = useConfirm();

    const remove = async (product: Product) => {
        const accepted = await confirm({
            title: __('marketplace.delete_service_title'),
            description: __('marketplace.delete_service_desc', { title: product.title }),
            confirmLabel: __('general.delete'),
            variant: 'danger',
        });
        if (accepted) router.delete(route('marketplace.services.destroy', product.id));
    };

    return (
        <MarketplaceLayout>
            <Head title={__('marketplace.seller.nav.products')} />
            {confirmDialog}
            <SellerPage>
                {products.data.length === 0 ? (
                    <Link href="/marketplace/services/create" className="block rounded-2xl border-2 border-dashed border-slate-300 bg-white p-6 text-center font-semibold text-slate-700 hover:border-slate-400">
                        {__('marketplace.seller.first_service')}
                    </Link>
                ) : (
                    <ul className="divide-y divide-slate-100 overflow-hidden rounded-2xl bg-white shadow-sm">
                        {products.data.map((product) => {
                            const cheapest = [...product.packages].sort((a, b) => a.price - b.price)[0];
                            return (
                                <li key={product.id} className="flex flex-wrap items-center gap-4 p-4">
                                    <span className="h-14 w-20 shrink-0 overflow-hidden rounded-xl bg-slate-100">
                                        {product.cover_image && <img src={product.cover_image} alt="" className="h-full w-full object-cover" />}
                                    </span>
                                    <span className="min-w-0 flex-1 basis-40">
                                        <span className="block truncate font-semibold text-slate-900">{product.title}</span>
                                        <span className="mt-1 flex flex-wrap items-center gap-2 text-xs text-slate-500">
                                            <span className={cn('rounded-full px-2 py-0.5 font-semibold', STATUS_STYLE[product.status] ?? 'bg-amber-50 text-amber-800')}>{statusLabel(product.status)}</span>
                                            {cheapest && <span dir="ltr">{formatMoney(cheapest.price, cheapest.currency?.currency)}</span>}
                                        </span>
                                    </span>
                                    <span className="flex flex-wrap items-center gap-x-4">
                                        <Link href={`/marketplace/services/${product.id}/edit`} className={`${link} text-[#0071e3]`}>{__('marketplace.seller.edit')}</Link>
                                        <a href={product.url} className={`${link} text-slate-700`}>{__('marketplace.seller.view')}</a>
                                        {product.generate_serials && <Link href="/seller/serials" className={`${link} text-slate-700`}>{__('marketplace.seller.keys')}</Link>}
                                        {product.landing_page_exists && <Link href={route('marketplace.landing-pages.edit', product.id)} className={`${link} text-slate-700`}>{__('marketplace.seller.landing_page')}</Link>}
                                        <button type="button" onClick={() => remove(product)} className={`${link} text-rose-600`}>{__('marketplace.seller.delete')}</button>
                                    </span>
                                </li>
                            );
                        })}
                    </ul>
                )}
                {products.links?.length > 3 && <Pagination links={products.links} />}
            </SellerPage>
        </MarketplaceLayout>
    );
}
