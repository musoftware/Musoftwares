import React from 'react';
import ClientPage, { TextAction } from '@/Components/Client/ClientPage';
import WithdrawPanel from '@/Components/Financial/WithdrawPanel';
import { __ } from '@/lib/i18n';

export default function Withdrawals(props) {
    return (
        <ClientPage
            title={__('client_money.withdraw.title')}
            hint={__('client_money.withdraw.hint')}
            action={<TextAction href={route('financial.payout-methods.index')}>{__('client_money.withdraw.methods')}</TextAction>}
        >
            <WithdrawPanel {...props} />
        </ClientPage>
    );
}
