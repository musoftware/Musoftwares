import React from 'react';
import { Head, Link, router } from '@inertiajs/react';
import AdminSidebarLayout from '@/Layouts/AdminSidebarLayout';
import { t } from '@/Components/Admin/SoftwareStore/t';
import ShopPager, { Paginated } from '@/Components/Admin/Shop/ShopPager';

interface Subscription {
    uuid: string;
    system: string;
    business: string;
    status: string;
    plan: string;
    billing: string | null;
    monthly: number | null;
    currency: string | null;
    client_system_url: string | null;
    address: string;
    url: string | null;
    login: string | null;
    failure: string | null;
    user: { name: string; email: string | null; phone: string | null; url: string } | null;
    created_at: string | null;
    started_at: string | null;
}

const STATUS: Record<string, [string, string, string]> = {
    waiting_payment: ['Waiting for the first payment', 'مستني أول دفعة', 'text-amber-700'],
    setting_up: ['Being set up', 'بيتجهز', 'text-amber-700'],
    live: ['Live', 'شغال', 'text-emerald-700'],
    ended: ['Ended', 'اتوقف', 'text-slate-500'],
    failed: ['Failed', 'فشل', 'text-red-700'],
};

const BILLING: Record<string, [string, string, string]> = {
    active: ['Paid', 'مدفوع', 'text-emerald-700'],
    due: ['Bill due', 'عليه فاتورة', 'text-amber-700'],
    locked: ['Locked (unpaid)', 'مقفول (مش مدفوع)', 'text-red-700'],
};

const PLAN: Record<string, [string, string]> = {
    basic: ['Basic', 'الأساسية'],
    pro: ['Pro', 'المتقدمة'],
    business: ['Business', 'الشركات'],
};

/** The plan's name in the admin's language; an unknown key shows as it is. */
const planName = (key: string) => (PLAN[key] ? t(PLAN[key][0], PLAN[key][1]) : key);

const ENDABLE = ['waiting_payment', 'setting_up', 'live', 'failed'];

/** "1 Dec, 14:05" in the admin's own clock. */
const when = (value: string | null) => (value ? new Date(value).toLocaleString('en-GB', { day: 'numeric', month: 'short', hour: '2-digit', minute: '2-digit' }) : '');

function Actions({ item }: { item: Subscription }) {
    const post = (action: 'end' | 'retry', question: string) => {
        if (!confirm(question)) return;
        router.post(`/admin/builder/subscriptions/${item.uuid}/${action}`, {}, { preserveScroll: true });
    };

    return (
        <>
            {item.status === 'failed' && (
                <button type="button" onClick={() => post('retry', t('Ask the server to set it up again?', 'تخلي السيرفر يجهزه تاني؟'))}
                    className="min-h-11 rounded-lg border px-4 py-2 font-semibold">{t('Try again', 'جرب تاني')}</button>
            )}
            {ENDABLE.includes(item.status) && (
                <button type="button" onClick={() => post('end', t('End this subscription? No more bills, and the server removes the copy.', 'توقف الاشتراك ده؟ مش هتنزل فواتير، والسيرفر هيشيل النسخة.'))}
                    className="min-h-11 rounded-lg border px-4 py-2 font-semibold">{t('End', 'وقّفه')}</button>
            )}
        </>
    );
}

function Row({ item }: { item: Subscription }) {
    const [label, labelAr, tone] = STATUS[item.status] ?? [item.status, item.status, ''];
    const billing = item.billing ? BILLING[item.billing] : null;

    return (
        <li className="flex flex-col gap-3 p-4 sm:flex-row sm:items-start sm:justify-between">
            <div className="min-w-0 space-y-1">
                <p className="font-semibold"><span dir="ltr">{item.system}</span> · <span dir="auto">{item.business}</span></p>
                <p className="text-sm" dir="auto">
                    {item.user
                        ? <Link href={item.user.url} className="font-semibold text-slate-800 underline">{item.user.name}</Link>
                        : t('Deleted account', 'حساب اتمسح')}
                    {item.user?.email && <span className="ms-2 text-slate-600" dir="ltr">{item.user.email}</span>}
                    {item.user?.phone && <span className="ms-2 text-slate-600" dir="ltr">{item.user.phone}</span>}
                </p>
                <p className="break-all text-sm" dir="ltr">
                    {item.url
                        ? <a href={item.url} target="_blank" rel="noopener noreferrer" className="text-blue-700 underline">{item.url}</a>
                        : item.address}
                    {item.login && <span className="text-slate-600"> · {item.login}</span>}
                </p>
                <p className="text-xs text-slate-500" dir="ltr">
                    {[when(item.created_at), planName(item.plan), item.monthly !== null && `${item.monthly} ${item.currency ?? ''} / ${t('month', 'شهر')}`].filter(Boolean).join(' · ')}
                </p>
                {item.failure && <p className="break-words text-sm text-red-700" dir="ltr">{item.failure}</p>}
            </div>
            <div className="flex shrink-0 flex-wrap items-center gap-3 text-sm">
                <span className={`font-semibold ${tone}`}>{t(label, labelAr)}</span>
                {billing && item.client_system_url && (
                    <Link href={item.client_system_url} className={`font-semibold underline ${billing[2]}`}>{t(billing[0], billing[1])}</Link>
                )}
                <Actions item={item} />
            </div>
        </li>
    );
}

interface Props {
    subscriptions: Paginated<Subscription>;
    hostOnline: boolean;
    counts: { live: number; waiting: number; failed: number };
}

/** Customers renting a ready system by the month; each copy runs on the hosting server and bills as a client system. */
export default function SystemSubscriptions({ subscriptions, hostOnline, counts }: Props) {
    return (
        <AdminSidebarLayout>
            <Head title={t('System subscriptions', 'اشتراكات الأنظمة')} />
            <div className="mx-auto max-w-5xl space-y-4 p-4">
                <h1 className="text-2xl font-bold">{t('System subscriptions', 'اشتراكات الأنظمة')}</h1>
                <p className={`rounded-xl border p-3 text-sm ${hostOnline ? 'border-emerald-200 bg-emerald-50 text-emerald-900' : 'border-amber-200 bg-amber-50 text-amber-900'}`}>
                    {hostOnline
                        ? t('The hosting server is online. The Subscribe button shows on the system pages.', 'سيرفر الاستضافة شغال. زرار اشترك ظاهر في صفحات الأنظمة.')
                        : t('The hosting server has not called in the last few minutes, so the Subscribe button is hidden.', 'سيرفر الاستضافة مكلمناش من كام دقيقة، فزرار اشترك مخفي.')}
                </p>
                <p className="text-sm text-slate-600">
                    {t(`${counts.live} live · ${counts.waiting} waiting · ${counts.failed} failed`,
                        `${counts.live} شغال · ${counts.waiting} مستني · ${counts.failed} فشل`)}
                </p>
                {subscriptions.data.length === 0 && <p className="text-slate-500">{t('No subscriptions yet.', 'لسه مفيش اشتراكات.')}</p>}
                {subscriptions.data.length > 0 && (
                    <ul className="divide-y rounded-xl border bg-white">
                        {subscriptions.data.map((item) => <Row key={item.uuid} item={item} />)}
                    </ul>
                )}
                <ShopPager page={subscriptions} />
            </div>
        </AdminSidebarLayout>
    );
}
