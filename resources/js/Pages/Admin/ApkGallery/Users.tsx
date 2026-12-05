import React, { useState } from 'react';
import { Link, router } from '@inertiajs/react';
import { ArrowRight, Ban, CheckCircle2, Search, Smartphone } from 'lucide-react';
import AdminSidebarLayout from '@/Layouts/AdminSidebarLayout';
import { Button } from '@/Components/ui/button';
import { Input } from '@/Components/ui/input';
import { ConfirmModal } from '@/Components/ui/ConfirmModal';
import { DateDisplay } from '@/Components/ui/DateDisplay';
import ApkAccessCard, { type AccessSettings } from '@/Components/Admin/ApkAccessCard';
import ApkSubscriptionDialog, { type Subscriber } from '@/Components/Admin/ApkSubscriptionDialog';
import { __ } from '@/lib/i18n';

interface DeviceRow {
    id: number;
    user: { id: number; name: string; email: string } | null;
    phone: string | null;
    os: string | null;
    device_id: string;
    blocked: boolean;
    first_seen: string | null;
    last_seen: string | null;
    subscription: { active: boolean; until: string | null; phones: number } | null;
}

interface Props {
    apk: { id: number; name: string; icon_url: string | null };
    linked: boolean;
    stats: { phones: number; accounts: number; recent: number; blocked: number } | null;
    access: AccessSettings | null;
    devices: { data: DeviceRow[]; links: { url: string | null; label: string; active: boolean }[]; total: number } | null;
    filters: { q: string; status: string };
}

const STATUS_FILTERS = [
    { value: '', label: 'apk_gallery.users_filter_all' },
    { value: 'active', label: 'apk_gallery.users_filter_working' },
    { value: 'blocked', label: 'apk_gallery.users_filter_blocked' },
];

function Stat({ label, value }: { label: string; value: number }) {
    return (
        <div className="rounded-xl border border-slate-200 bg-white p-4 dark:border-white/10 dark:bg-[#0f172a]">
            <p className="text-sm text-slate-500 dark:text-slate-400">{__(label)}</p>
            <p className="mt-1 text-2xl font-semibold tabular-nums text-slate-900 dark:text-white">{value}</p>
        </div>
    );
}

function Filters({ apkId, filters }: { apkId: number; filters: Props['filters'] }) {
    const [q, setQ] = useState(filters.q);
    const go = (next: Partial<Props['filters']>) => router.get(route('admin.apk-gallery.users', apkId), { ...filters, q, ...next }, { preserveState: true, replace: true });

    return (
        <div className="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
            <form onSubmit={(e) => { e.preventDefault(); go({}); }} className="relative w-full sm:max-w-sm">
                <Search className="pointer-events-none absolute start-3 top-1/2 h-4 w-4 -translate-y-1/2 text-slate-400" aria-hidden="true" />
                <Input type="search" value={q} onChange={(e) => setQ(e.target.value)} placeholder={__('apk_gallery.users_search')} aria-label={__('apk_gallery.users_search')} className="h-11 ps-9" />
            </form>
            <div className="flex flex-wrap gap-2" role="group" aria-label={__('apk_gallery.status')}>
                {STATUS_FILTERS.map((option) => (
                    <Button key={option.value} type="button" size="sm" variant={filters.status === option.value ? 'default' : 'outline'} className="min-h-10" aria-pressed={filters.status === option.value} onClick={() => go({ status: option.value })}>
                        {__(option.label)}
                    </Button>
                ))}
            </div>
        </div>
    );
}

const shortDate = (date: string) => new Date(date).toLocaleDateString(document.documentElement.lang || 'ar', { day: 'numeric', month: 'short', year: 'numeric' });

function subscriptionText(subscription: DeviceRow['subscription']): string {
    if (!subscription) return __('apk_gallery.subscription_none');
    if (!subscription.active) return __('apk_gallery.subscription_off');
    return subscription.until ? __('apk_gallery.subscription_until_text', { date: shortDate(subscription.until) }) : __('apk_gallery.subscription_forever_text');
}

type RowActions = { onToggle: (device: DeviceRow) => void; onSubscribe: (device: DeviceRow) => void; onStopSubscription: (device: DeviceRow) => void };

/** The account's subscription to the app, with the buttons to give, extend or stop it. */
function SubscriptionLine({ device, actions }: { device: DeviceRow; actions: RowActions }) {
    const active = device.subscription?.active ?? false;
    return (
        <div className="mt-1.5 flex flex-wrap items-center gap-x-3 gap-y-1 text-sm">
            <span className={active ? 'text-emerald-700 dark:text-emerald-400' : 'text-slate-500 dark:text-slate-400'}>{subscriptionText(device.subscription)}</span>
            <button type="button" onClick={() => actions.onSubscribe(device)} className="min-h-9 font-medium text-slate-900 underline-offset-4 hover:underline dark:text-white">
                {__(active ? 'apk_gallery.subscription_extend' : 'apk_gallery.subscription_give')}
            </button>
            {active && <button type="button" onClick={() => actions.onStopSubscription(device)} className="min-h-9 text-red-600 underline-offset-4 hover:underline dark:text-red-400">{__('apk_gallery.subscription_stop')}</button>}
        </div>
    );
}

function DeviceCard({ device, actions }: { device: DeviceRow; actions: RowActions }) {
    const onToggle = actions.onToggle;
    return (
        <li className="flex flex-col gap-3 p-4 lg:grid lg:grid-cols-[minmax(0,2fr)_minmax(0,1.5fr)_minmax(0,1fr)_minmax(0,1fr)_auto] lg:items-center lg:gap-4">
            <div className="min-w-0">
                {device.user ? (
                    <Link href={route('admin.users.show', device.user.id)} className="block truncate font-medium text-slate-900 hover:underline dark:text-white">{device.user.name}</Link>
                ) : (
                    <span className="font-medium text-slate-500 dark:text-slate-400">{__('apk_gallery.users_no_account')}</span>
                )}
                {device.user && <p className="truncate text-sm text-slate-500 dark:text-slate-400"><bdi dir="ltr">{device.user.email}</bdi></p>}
                {device.user && <SubscriptionLine device={device} actions={actions} />}
            </div>
            <div className="min-w-0 text-sm text-slate-600 dark:text-slate-300">
                <p className="truncate">{device.phone || __('apk_gallery.users_unknown_phone')}</p>
                <p className="truncate text-xs text-slate-400"><bdi dir="ltr">{[device.os, device.device_id].filter(Boolean).join(' · ')}</bdi></p>
            </div>
            <div className="text-sm text-slate-600 dark:text-slate-300">
                <span className="text-xs text-slate-400 lg:hidden">{__('apk_gallery.users_last_seen')}: </span>
                <DateDisplay date={device.last_seen} format="relative" />
            </div>
            <div className="text-sm text-slate-600 dark:text-slate-300">
                <span className="text-xs text-slate-400 lg:hidden">{__('apk_gallery.users_first_seen')}: </span>
                <DateDisplay date={device.first_seen} format="short" />
            </div>
            <div className="flex items-center justify-between gap-3 lg:justify-end">
                <span className={`inline-flex items-center gap-1 text-sm font-medium ${device.blocked ? 'text-red-600 dark:text-red-400' : 'text-emerald-700 dark:text-emerald-400'}`}>
                    {device.blocked ? <Ban className="h-4 w-4" aria-hidden="true" /> : <CheckCircle2 className="h-4 w-4" aria-hidden="true" />}
                    {__(device.blocked ? 'apk_gallery.users_state_blocked' : 'apk_gallery.users_state_working')}
                </span>
                <Button type="button" size="sm" variant={device.blocked ? 'outline' : 'ghost'} className={`min-h-10 ${device.blocked ? '' : 'text-red-600 hover:bg-red-50 hover:text-red-700 dark:hover:bg-red-950/30'}`} onClick={() => onToggle(device)}>
                    {__(device.blocked ? 'apk_gallery.users_unblock' : 'apk_gallery.users_block')}
                </Button>
            </div>
        </li>
    );
}

function Pages({ links }: { links: NonNullable<Props['devices']>['links'] }) {
    if (links.length <= 3) return null;
    return (
        <nav className="flex flex-wrap justify-center gap-1" aria-label={__('general.pagination')}>
            {links.map((link, index) => link.url ? (
                <Link key={index} href={link.url} preserveState className={`flex min-h-10 min-w-10 items-center justify-center rounded-lg px-3 text-sm ${link.active ? 'bg-slate-900 text-white dark:bg-white dark:text-slate-900' : 'text-slate-600 hover:bg-slate-100 dark:text-slate-300 dark:hover:bg-white/10'}`} dangerouslySetInnerHTML={{ __html: link.label }} />
            ) : (
                <span key={index} className="flex min-h-10 min-w-10 items-center justify-center px-3 text-sm text-slate-300" dangerouslySetInnerHTML={{ __html: link.label }} />
            ))}
        </nav>
    );
}

/** Who uses one phone app: each phone with its account and when it was last opened, and the switch to stop it on that phone. */
export default function Users({ apk, linked, stats, access, devices, filters }: Props) {
    const [pending, setPending] = useState<DeviceRow | null>(null);
    const [saving, setSaving] = useState(false);
    const toggle = (device: DeviceRow) => {
        setSaving(true);
        router.patch(route('admin.apk-gallery.users.status', [apk.id, device.id]), { status: device.blocked ? 'active' : 'blocked' }, {
            preserveScroll: true,
            onFinish: () => { setSaving(false); setPending(null); },
        });
    };
    const [subscriber, setSubscriber] = useState<Subscriber | null>(null);
    const [stopping, setStopping] = useState<DeviceRow | null>(null);
    const stopSubscription = (device: DeviceRow) => {
        if (!device.user) return;
        setSaving(true);
        router.delete(route('admin.apk-gallery.subscriptions.stop', [apk.id, device.user.id]), { preserveScroll: true, onFinish: () => { setSaving(false); setStopping(null); } });
    };
    const actions: RowActions = {
        onToggle: (row) => (row.blocked ? toggle(row) : setPending(row)),
        onSubscribe: (row) => row.user && setSubscriber({ id: row.user.id, name: row.user.name, until: row.subscription?.until ?? null, phones: row.subscription?.phones ?? 1 }),
        onStopSubscription: setStopping,
    };
    const title = __('apk_gallery.users_title', { name: apk.name });

    return (
        <AdminSidebarLayout title={title} header={title}>
            <div className="space-y-6">
                <Link href={route('admin.apk-gallery.index')} className="inline-flex min-h-10 items-center gap-2 text-sm text-slate-600 hover:text-slate-900 dark:text-slate-300 dark:hover:text-white">
                    <ArrowRight className="h-4 w-4 ltr:rotate-180" aria-hidden="true" />
                    {__('apk_gallery.title')}
                </Link>
                {!linked || !stats || !devices ? (
                    <p className="rounded-xl border border-slate-200 bg-white p-6 text-slate-600 dark:border-white/10 dark:bg-[#0f172a] dark:text-slate-300">{__('apk_gallery.users_not_linked')}</p>
                ) : (
                    <>
                        {access && <ApkAccessCard apkId={apk.id} access={access} />}
                        <p className="max-w-3xl text-sm leading-6 text-slate-600 dark:text-slate-300">{__('apk_gallery.users_intro')}</p>
                        <div className="grid grid-cols-2 gap-3 lg:grid-cols-4">
                            <Stat label="apk_gallery.users_stat_accounts" value={stats.accounts} />
                            <Stat label="apk_gallery.users_stat_phones" value={stats.phones} />
                            <Stat label="apk_gallery.users_stat_recent" value={stats.recent} />
                            <Stat label="apk_gallery.users_stat_blocked" value={stats.blocked} />
                        </div>
                        <Filters apkId={apk.id} filters={filters} />
                        <div className="overflow-hidden rounded-xl border border-slate-200 bg-white dark:border-white/10 dark:bg-[#0f172a]">
                            <div className="hidden border-b border-slate-200 px-4 py-3 text-xs font-semibold text-slate-500 lg:grid lg:grid-cols-[minmax(0,2fr)_minmax(0,1.5fr)_minmax(0,1fr)_minmax(0,1fr)_auto] lg:gap-4 dark:border-white/10 dark:text-slate-400">
                                <span>{__('apk_gallery.users_account')}</span>
                                <span>{__('apk_gallery.users_phone')}</span>
                                <span>{__('apk_gallery.users_last_seen')}</span>
                                <span>{__('apk_gallery.users_first_seen')}</span>
                                <span className="w-44" />
                            </div>
                            {devices.data.length === 0 ? (
                                <div className="px-4 py-12 text-center text-slate-500 dark:text-slate-400">
                                    <Smartphone className="mx-auto mb-2 h-8 w-8 text-slate-300" aria-hidden="true" />
                                    <p>{__(filters.q || filters.status ? 'apk_gallery.users_none_match' : 'apk_gallery.users_none')}</p>
                                </div>
                            ) : (
                                <ul className="divide-y divide-slate-100 dark:divide-white/5">
                                    {devices.data.map((device) => <DeviceCard key={device.id} device={device} actions={actions} />)}
                                </ul>
                            )}
                        </div>
                        <Pages links={devices.links} />
                    </>
                )}
            </div>
            <ConfirmModal
                isOpen={pending !== null}
                title={__('apk_gallery.users_block_title')}
                description={__('apk_gallery.users_block_text', { name: pending?.user?.name ?? pending?.phone ?? '', app: apk.name })}
                confirmLabel={__('apk_gallery.users_block')}
                variant="danger"
                loading={saving}
                onConfirm={() => pending && toggle(pending)}
                onCancel={() => setPending(null)}
            />
            <ConfirmModal
                isOpen={stopping !== null}
                title={__('apk_gallery.subscription_stop_title')}
                description={__('apk_gallery.subscription_stop_text', { name: stopping?.user?.name ?? '', app: apk.name })}
                confirmLabel={__('apk_gallery.subscription_stop')}
                variant="danger"
                loading={saving}
                onConfirm={() => stopping && stopSubscription(stopping)}
                onCancel={() => setStopping(null)}
            />
            <ApkSubscriptionDialog apkId={apk.id} subscriber={subscriber} onClose={() => setSubscriber(null)} />
        </AdminSidebarLayout>
    );
}
