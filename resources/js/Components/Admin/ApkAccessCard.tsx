import React, { useState } from 'react';
import { useForm } from '@inertiajs/react';
import { Button } from '@/Components/ui/button';
import { Input } from '@/Components/ui/input';
import { __ } from '@/lib/i18n';

export type AccessMode = 'free' | 'free_until' | 'paid';

export interface AccessSettings {
    mode: AccessMode;
    free_until: string | null;
    price: number | null;
    currency: string;
    billing_cycle: 'monthly' | 'annual' | 'lifetime';
    trial_days: number;
}

const MODES: { value: AccessMode; title: string; hint: string }[] = [
    { value: 'free', title: 'apk_gallery.access_mode_free', hint: 'apk_gallery.access_mode_free_hint' },
    { value: 'free_until', title: 'apk_gallery.access_mode_free_until', hint: 'apk_gallery.access_mode_free_until_hint' },
    { value: 'paid', title: 'apk_gallery.access_mode_paid', hint: 'apk_gallery.access_mode_paid_hint' },
];

const CYCLES = ['monthly', 'annual', 'lifetime'] as const;

const dateText = (date: string | null) => (date ? new Date(date).toLocaleDateString(document.documentElement.lang || 'ar', { day: 'numeric', month: 'long', year: 'numeric' }) : '');

/** One sentence that says how the app works now, as a person would say it. */
export function accessSummary(access: AccessSettings): string {
    const price = __('apk_gallery.access_price', { price: access.price ?? 0, currency: access.currency, cycle: __(`apk_gallery.cycle_${access.billing_cycle}`) });
    const trial = access.trial_days > 0 ? ' ' + __('apk_gallery.access_trial', { days: access.trial_days }) : '';
    if (access.mode === 'free') return __('apk_gallery.access_summary_free');
    if (access.mode === 'free_until') return __('apk_gallery.access_summary_free_until', { date: dateText(access.free_until), price }) + trial;
    return __('apk_gallery.access_summary_paid', { price }) + trial;
}

const fieldLabel = 'mb-1.5 block text-sm font-medium text-slate-700 dark:text-slate-200';
const selectClass = 'h-11 w-full rounded-md border border-slate-200 bg-white px-3 text-sm dark:border-white/10 dark:bg-white/5';

function ModeChoice({ value, onChange }: { value: AccessMode; onChange: (mode: AccessMode) => void }) {
    return (
        <fieldset className="grid gap-2 sm:grid-cols-3">
            <legend className={fieldLabel}>{__('apk_gallery.access_mode')}</legend>
            {MODES.map((mode) => (
                <label key={mode.value} className={`flex cursor-pointer flex-col gap-1 rounded-lg border p-3 transition-colors ${value === mode.value ? 'border-slate-900 bg-slate-50 dark:border-white dark:bg-white/10' : 'border-slate-200 hover:border-slate-300 dark:border-white/10'}`}>
                    <span className="flex items-center gap-2 font-medium text-slate-900 dark:text-white">
                        <input type="radio" name="mode" value={mode.value} checked={value === mode.value} onChange={() => onChange(mode.value)} className="h-4 w-4" />
                        {__(mode.title)}
                    </span>
                    <span className="text-xs leading-5 text-slate-500 dark:text-slate-400">{__(mode.hint)}</span>
                </label>
            ))}
        </fieldset>
    );
}

function FieldError({ message }: { message?: string }) {
    return message ? <p className="mt-1 text-sm text-red-600 dark:text-red-400">{message}</p> : null;
}

function AccessForm({ apkId, access, onDone }: { apkId: number; access: AccessSettings; onDone: () => void }) {
    const form = useForm({ ...access, free_until: access.free_until ?? '', price: access.price ?? '' });
    const paid = form.data.mode !== 'free';
    const submit = (e: React.FormEvent) => {
        e.preventDefault();
        form.put(route('admin.apk-gallery.access', apkId), { preserveScroll: true, onSuccess: onDone });
    };

    return (
        <form onSubmit={submit} className="space-y-4">
            <ModeChoice value={form.data.mode} onChange={(mode) => form.setData('mode', mode)} />
            {form.data.mode === 'free_until' && (
                <div className="max-w-xs">
                    <label htmlFor="free_until" className={fieldLabel}>{__('apk_gallery.access_free_until_date')}</label>
                    <Input id="free_until" type="date" value={form.data.free_until} onChange={(e) => form.setData('free_until', e.target.value)} className="h-11" />
                    <FieldError message={form.errors.free_until} />
                </div>
            )}
            {paid && (
                <div className="grid gap-4 sm:grid-cols-3">
                    <div>
                        <label htmlFor="price" className={fieldLabel}>{__('apk_gallery.access_price_label', { currency: form.data.currency })}</label>
                        <Input id="price" type="number" min={0} inputMode="decimal" value={form.data.price} onChange={(e) => form.setData('price', e.target.value)} className="h-11" />
                        <FieldError message={form.errors.price} />
                    </div>
                    <div>
                        <label htmlFor="billing_cycle" className={fieldLabel}>{__('apk_gallery.access_cycle')}</label>
                        <select id="billing_cycle" value={form.data.billing_cycle} onChange={(e) => form.setData('billing_cycle', e.target.value as AccessSettings['billing_cycle'])} className={selectClass}>
                            {CYCLES.map((cycle) => <option key={cycle} value={cycle}>{__(`apk_gallery.cycle_name_${cycle}`)}</option>)}
                        </select>
                    </div>
                    <div>
                        <label htmlFor="trial_days" className={fieldLabel}>{__('apk_gallery.access_trial_days')}</label>
                        <Input id="trial_days" type="number" min={0} max={90} value={form.data.trial_days} onChange={(e) => form.setData('trial_days', Number(e.target.value))} className="h-11" />
                        <FieldError message={form.errors.trial_days} />
                    </div>
                </div>
            )}
            {paid && <p className="rounded-lg bg-amber-50 p-3 text-sm leading-6 text-amber-900 dark:bg-amber-950/30 dark:text-amber-200">{__(form.data.mode === 'paid' ? 'apk_gallery.access_warning_paid' : 'apk_gallery.access_warning_free_until')}</p>}
            <div className="flex flex-wrap gap-2">
                <Button type="submit" disabled={form.processing} className="min-h-11">{__('apk_gallery.access_save')}</Button>
                <Button type="button" variant="outline" className="min-h-11" onClick={onDone}>{__('general.cancel')}</Button>
            </div>
        </form>
    );
}

/** How people may use the app: free, free until a date, or by subscription. The admin changes it here. */
export default function ApkAccessCard({ apkId, access }: { apkId: number; access: AccessSettings }) {
    const [editing, setEditing] = useState(false);

    return (
        <section className="rounded-xl border border-slate-200 bg-white p-4 sm:p-5 dark:border-white/10 dark:bg-[#0f172a]" aria-labelledby="access-title">
            <div className="flex flex-col gap-3 sm:flex-row sm:items-start sm:justify-between">
                <div className="min-w-0">
                    <h2 id="access-title" className="text-base font-semibold text-slate-900 dark:text-white">{__('apk_gallery.access_title')}</h2>
                    <p className="mt-1 text-sm leading-6 text-slate-600 dark:text-slate-300">{accessSummary(access)}</p>
                </div>
                {!editing && <Button type="button" variant="outline" className="min-h-11 shrink-0" onClick={() => setEditing(true)}>{__('apk_gallery.access_change')}</Button>}
            </div>
            {editing && <div className="mt-4 border-t border-slate-100 pt-4 dark:border-white/5"><AccessForm apkId={apkId} access={access} onDone={() => setEditing(false)} /></div>}
        </section>
    );
}
