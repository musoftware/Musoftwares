import React from 'react';
import { Head, Link, router } from '@inertiajs/react';
import AdminSidebarLayout from '@/Layouts/AdminSidebarLayout';
import { t } from '@/Components/Admin/SoftwareStore/t';
import ShopPager, { Paginated } from '@/Components/Admin/Shop/ShopPager';
import { deviceOf } from './Index';

interface Trial {
    uuid: string;
    system: string;
    status: string;
    url: string | null;
    login: string | null;
    password: string | null;
    failure: string | null;
    user: { name: string; email: string | null; phone: string | null; url: string } | null;
    ip: string | null;
    user_agent: string | null;
    created_at: string | null;
    started_at: string | null;
    expires_at: string | null;
}

const STATUS: Record<string, [string, string, string]> = {
    requested: ['Waiting for the PC', 'مستني الجهاز', 'text-amber-700'],
    starting: ['Installing', 'بيتسطب', 'text-amber-700'],
    live: ['Live', 'شغالة', 'text-emerald-700'],
    ended: ['Ended', 'خلصت', 'text-slate-500'],
    failed: ['Failed', 'فشلت', 'text-red-700'],
};

const OPEN = ['requested', 'starting', 'live'];

/** "1 Dec, 14:05" in the admin's own clock. */
const when = (value: string | null) => (value ? new Date(value).toLocaleString('en-GB', { day: 'numeric', month: 'short', hour: '2-digit', minute: '2-digit' }) : '');

function TrialRow({ trial }: { trial: Trial }) {
    const [label, labelAr, tone] = STATUS[trial.status] ?? [trial.status, trial.status, ''];
    const end = () => {
        if (!confirm(t('End this trial now? The visitor loses it.', 'تقفل التجربة دي دلوقتي؟ الزائر هيفقدها.'))) return;
        router.post(`/admin/builder/system-trials/${trial.uuid}/end`, {}, { preserveScroll: true });
    };

    return (
        <li className="flex flex-col gap-2 p-4 sm:flex-row sm:items-start sm:justify-between">
            <div className="min-w-0 space-y-1">
                <p className="font-semibold" dir="ltr">{trial.system}</p>
                <p className="text-sm" dir="auto">
                    {trial.user
                        ? <Link href={trial.user.url} className="font-semibold text-slate-800 underline">{trial.user.name}</Link>
                        : t('Deleted account', 'حساب اتمسح')}
                    {trial.user?.email && <span className="ms-2 text-slate-600" dir="ltr">{trial.user.email}</span>}
                    {trial.user?.phone && <span className="ms-2 text-slate-600" dir="ltr">{trial.user.phone}</span>}
                </p>
                <p className="text-xs text-slate-500" dir="ltr">
                    {[when(trial.created_at), trial.ip, deviceOf(trial.user_agent)].filter(Boolean).join(' · ')}
                </p>
                {trial.url && (
                    <p className="break-all text-sm" dir="ltr">
                        <a href={trial.url} target="_blank" rel="noopener noreferrer" className="text-blue-700 underline">{trial.url}</a>
                        {' · '}{trial.login} · {trial.password}
                    </p>
                )}
                {trial.failure && <p className="break-words text-sm text-red-700" dir="ltr">{trial.failure}</p>}
            </div>
            <div className="flex shrink-0 flex-wrap items-center gap-3 text-sm">
                <span className={`font-semibold ${tone}`}>{t(label, labelAr)}</span>
                {trial.status === 'live' && trial.expires_at && <span dir="ltr">{t('until', 'لحد')} {when(trial.expires_at)}</span>}
                {OPEN.includes(trial.status) && (
                    <button type="button" onClick={end} className="min-h-11 rounded-lg border px-4 py-2 font-semibold">{t('End now', 'اقفلها')}</button>
                )}
            </div>
        </li>
    );
}

interface Props {
    trials: Paginated<Trial>;
    counts: { live: number; waiting: number; month: number };
}

/** Who tried which ready system from the /services pages; each trial runs for a day on the build PC. */
export default function SystemTrials({ trials, counts }: Props) {
    return (
        <AdminSidebarLayout>
            <Head title={t('System trials', 'تجارب الأنظمة')} />
            <div className="mx-auto max-w-5xl space-y-4 p-4">
                <div className="flex flex-wrap items-center justify-between gap-3">
                    <h1 className="text-2xl font-bold">{t('System trials', 'تجارب الأنظمة')}</h1>
                    <Link href="/admin/builder" className="rounded-lg border px-4 py-2 text-sm font-semibold">{t('AI builder chats', 'محادثات منشئ البرامج')}</Link>
                </div>
                <p className="text-sm text-slate-600">
                    {t(`${counts.live} live now · ${counts.waiting} waiting · ${counts.month} in the last 30 days`,
                        `${counts.live} شغالة دلوقتي · ${counts.waiting} مستنية · ${counts.month} في آخر 30 يوم`)}
                </p>
                {trials.data.length === 0 && <p className="text-slate-500">{t('No trials yet.', 'لسه مفيش تجارب.')}</p>}
                {trials.data.length > 0 && (
                    <ul className="divide-y rounded-xl border bg-white">
                        {trials.data.map((trial) => <TrialRow key={trial.uuid} trial={trial} />)}
                    </ul>
                )}
                <ShopPager page={trials} />
            </div>
        </AdminSidebarLayout>
    );
}
