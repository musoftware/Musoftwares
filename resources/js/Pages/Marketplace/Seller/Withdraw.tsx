import MarketplaceLayout from '@/Layouts/MarketplaceLayout';
import { Head, usePage } from '@inertiajs/react';
import { SellerPage } from '@/Components/Marketplace/Seller/SellerNav';
import WithdrawPanel from '@/Components/Financial/WithdrawPanel';
import { formatMoney } from '@/lib/utils';
import { __ } from '@/lib/i18n';

interface Props {
    wallet: { earned_balance: number; currency: string };
    payoutMethods: any[];
    withdrawals: { data: any[]; links: any[] };
    held: number;
}

/** The seller's Withdraw tab: the same withdraw card as the wallet, plus the money still held on open orders. */
export default function SellerWithdraw({ wallet, payoutMethods, withdrawals, held }: Props) {
    const { auth } = usePage().props as any;

    return (
        <MarketplaceLayout>
            <Head title={__('marketplace.seller.nav.withdraw')} />
            <SellerPage>
                {held > 0 && (
                    <p className="rounded-2xl bg-sky-50 p-4 text-sm text-sky-900">
                        {__('marketplace.seller.held_note', { amount: formatMoney(held, wallet?.currency) })}
                    </p>
                )}
                <div className="space-y-6">
                    <WithdrawPanel auth={auth} wallet={wallet} payoutMethods={payoutMethods} withdrawals={withdrawals} />
                </div>
            </SellerPage>
        </MarketplaceLayout>
    );
}
