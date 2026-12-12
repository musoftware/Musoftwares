import React from 'react';
import { t } from '@/Components/Admin/SoftwareStore/t';

export interface OwnerAction {
    action: string;
    channel: string;
    by: string | null;
    details: Record<string, unknown> | null;
    status: number | null;
    ip: string | null;
    at: string;
}

/** The buttons whose names the owner reads in plain words; any other shows its route name. */
const NAMES: Record<string, [string, string]> = {
    approve: ['Approved the project', 'وافق على المشروع'],
    'back-to-price': ['Sent back to its price', 'رجّعه لسعره'],
    'requests.approve': ['Approved a request', 'وافق على طلب'],
    'requests.save': ['Edited a request', 'عدّل طلب'],
    'requests.reject': ['Turned a request down', 'رفض طلب'],
    'requests.rollback': ['Rolled a change back', 'رجّع تعديل'],
    'requests.price': ['Changed a price', 'غيّر سعر'],
    'requests.free': ['Made a request free', 'خلّى طلب مجاني'],
    release: ['Released', 'رفع التعديلات'],
    publish: ['Published a request', 'نشر طلب'],
    production: ['Published to production', 'نشر على الإنتاج'],
    retry: ['Retried the build', 'رجّع التنفيذ'],
    message: ['Wrote in the chat', 'كتب في المحادثة'],
    'secrets.store': ['Added an access detail', 'ضاف بيانات دخول'],
    'secrets.destroy': ['Removed an access detail', 'شال بيانات دخول'],
    extra: ['Asked for more money', 'طلب فرق فلوس'],
    design: ['Saved the design link', 'حفظ لينك التصميم'],
    'chat-ban': ['Closed or opened the chat', 'قفل أو فتح المحادثة'],
};

/** What the owner did on this project and from where, newest first: the admin pages and the Telegram buttons. */
export default function OwnerActionsLog({ actions }: { actions: OwnerAction[] }) {
    if (actions.length === 0) return null;

    return (
        <section className="space-y-2 rounded-xl border bg-white p-4 text-sm">
            <h2 className="font-semibold">{t('What the owner did', 'اللي اتعمل من الإدارة')}</h2>
            <ul className="divide-y">
                {actions.map((item, index) => {
                    const failed = item.status !== null && item.status >= 400;
                    const name = NAMES[item.action] ? t(...NAMES[item.action]) : item.action;
                    return (
                        <li key={index} className="flex flex-wrap items-baseline gap-x-3 gap-y-1 py-2">
                            <span className={`font-semibold ${failed ? 'text-red-700' : ''}`}>{name}{failed ? ` (${t('did not go through', 'متمّش')})` : ''}</span>
                            <span className="text-slate-500">{item.channel === 'telegram' ? 'Telegram' : item.by || t('admin', 'الأدمن')}</span>
                            <span className="text-slate-500" dir="ltr">{item.at}</span>
                            {item.ip && <span className="text-slate-400" dir="ltr">{item.ip}</span>}
                            {item.details && Object.keys(item.details).length > 0 && (
                                <details className="w-full">
                                    <summary className="cursor-pointer text-slate-500">{t('What was sent', 'اللي اتبعت')}</summary>
                                    <pre className="mt-1 max-h-40 overflow-auto whitespace-pre-wrap rounded bg-slate-50 p-2 text-xs wrap-anywhere" dir="auto">{JSON.stringify(item.details, null, 2)}</pre>
                                </details>
                            )}
                        </li>
                    );
                })}
            </ul>
        </section>
    );
}
