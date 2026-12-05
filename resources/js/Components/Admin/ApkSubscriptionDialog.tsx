import React, { useEffect, useState } from 'react';
import { router } from '@inertiajs/react';
import { Dialog, DialogContent, DialogDescription, DialogFooter, DialogHeader, DialogTitle } from '@/Components/ui/dialog';
import { Button } from '@/Components/ui/button';
import { Input } from '@/Components/ui/input';
import { __ } from '@/lib/i18n';

export interface Subscriber {
    id: number;
    name: string;
    until: string | null;
    phones: number;
}

/** How long the subscription lasts: a number of months from today, for ever, or until a date the admin types. */
type Length = '1' | '3' | '12' | 'forever' | 'date';

const LENGTHS: { value: Length; label: string }[] = [
    { value: '1', label: 'apk_gallery.subscription_month' },
    { value: '3', label: 'apk_gallery.subscription_three_months' },
    { value: '12', label: 'apk_gallery.subscription_year' },
    { value: 'forever', label: 'apk_gallery.subscription_forever' },
    { value: 'date', label: 'apk_gallery.subscription_date' },
];

const isoDay = (date: Date) => date.toISOString().slice(0, 10);

function untilFor(length: Length, typed: string): string | null {
    if (length === 'forever') return null;
    if (length === 'date') return typed;
    const date = new Date();
    date.setMonth(date.getMonth() + Number(length));
    return isoDay(date);
}

/** Gives or extends an account's subscription to the app: until when, and on how many phones. */
export default function ApkSubscriptionDialog({ apkId, subscriber, onClose }: { apkId: number; subscriber: Subscriber | null; onClose: () => void }) {
    const [length, setLength] = useState<Length>('1');
    const [typed, setTyped] = useState('');
    const [phones, setPhones] = useState(1);
    const [errors, setErrors] = useState<Record<string, string>>({});
    const [saving, setSaving] = useState(false);
    useEffect(() => { setLength('1'); setTyped(''); setPhones(subscriber?.phones ?? 1); setErrors({}); }, [subscriber]);

    const save = (e: React.FormEvent) => {
        e.preventDefault();
        if (!subscriber) return;
        setSaving(true);
        router.post(route('admin.apk-gallery.subscriptions.grant', [apkId, subscriber.id]), { until: untilFor(length, typed), phones }, {
            preserveScroll: true,
            onError: setErrors,
            onSuccess: onClose,
            onFinish: () => setSaving(false),
        });
    };

    return (
        <Dialog open={subscriber !== null} onOpenChange={(open) => !open && onClose()}>
            <DialogContent className="sm:max-w-md">
                <form onSubmit={save} className="space-y-4">
                    <DialogHeader>
                        <DialogTitle>{__('apk_gallery.subscription_title', { name: subscriber?.name ?? '' })}</DialogTitle>
                        <DialogDescription>{__('apk_gallery.subscription_hint')}</DialogDescription>
                    </DialogHeader>
                    <fieldset className="grid grid-cols-2 gap-2">
                        <legend className="mb-1.5 text-sm font-medium text-slate-700 dark:text-slate-200">{__('apk_gallery.subscription_length')}</legend>
                        {LENGTHS.map((option) => (
                            <label key={option.value} className={`flex min-h-11 cursor-pointer items-center gap-2 rounded-lg border px-3 text-sm ${length === option.value ? 'border-slate-900 bg-slate-50 dark:border-white dark:bg-white/10' : 'border-slate-200 dark:border-white/10'}`}>
                                <input type="radio" name="length" checked={length === option.value} onChange={() => setLength(option.value)} className="h-4 w-4" />
                                {__(option.label)}
                            </label>
                        ))}
                    </fieldset>
                    {length === 'date' && (
                        <div>
                            <label htmlFor="sub-until" className="mb-1.5 block text-sm font-medium text-slate-700 dark:text-slate-200">{__('apk_gallery.subscription_until')}</label>
                            <Input id="sub-until" type="date" value={typed} onChange={(e) => setTyped(e.target.value)} className="h-11" required />
                        </div>
                    )}
                    {errors.until && <p className="text-sm text-red-600 dark:text-red-400">{errors.until}</p>}
                    <div>
                        <label htmlFor="sub-phones" className="mb-1.5 block text-sm font-medium text-slate-700 dark:text-slate-200">{__('apk_gallery.subscription_phones')}</label>
                        <Input id="sub-phones" type="number" min={1} max={20} value={phones} onChange={(e) => setPhones(Number(e.target.value))} className="h-11 max-w-32" />
                        {errors.phones && <p className="mt-1 text-sm text-red-600 dark:text-red-400">{errors.phones}</p>}
                    </div>
                    <DialogFooter className="gap-2">
                        <Button type="button" variant="outline" className="min-h-11" onClick={onClose}>{__('general.cancel')}</Button>
                        <Button type="submit" className="min-h-11" disabled={saving}>{__('apk_gallery.subscription_save')}</Button>
                    </DialogFooter>
                </form>
            </DialogContent>
        </Dialog>
    );
}
