import React from 'react';
import { Link, router } from '@inertiajs/react';
import { t } from '@/Components/Admin/SoftwareStore/t';
import { confirmAction } from '@/Components/Admin/Builder/confirmAction';

/** A request that came from outside the site (a WhatsApp work group). Only the owner sees it. */
export interface OutsideRequest {
    source: string;
    id: number;
    status: 'waiting' | 'queued' | 'running' | 'asking' | 'done' | 'failed' | 'ignored';
    group: string;
    text: string;
    question: { id: number; text: string } | null;
    summary: string | null;
    error: string | null;
    review_branch: string;
    branch_url: string | null;
    progress_percent: number | null;
    url: string | null;
    project_url: string | null;
    publish: { status: 'requested' | 'running' | 'done' | 'failed' | null; note: string | null };
    publish_url: string | null;
    approve_url: string | null;
    messages?: { at: number; kind: 'client' | 'sent' | 'system'; from: string; text: string; media: { kind: 'image' | 'video' | 'audio'; url: string }[] }[];
    ignore_url: string | null;
    staging_url: string | null;
}

export const STATUS: Record<OutsideRequest['status'], [string, string]> = {
    waiting: ['Waiting for your approval', 'مستني موافقتك'],
    queued: ['In the queue', 'في الطابور'],
    running: ['Being built', 'بيتنفّذ'],
    asking: ['The engineer asks', 'المهندس بيسأل'],
    done: ['Done, review the branch', 'خلص، راجع الـ branch'],
    failed: ['Not finished', 'ما اكتملش'],
    ignored: ['Ignored', 'اتجاهل'],
};

const PUBLISH: Record<string, [string, string]> = {
    requested: ['Publishing was asked, waiting for the machine', 'مطلوب نشره، بينتظر الجهاز'],
    running: ['Publishing now', 'بيتنشر دلوقتي'],
    done: ['Published to production', 'اتنشر على الإنتاج'],
    failed: ['Publishing failed', 'النشر فشل'],
};

/** Typed on purpose: a click alone never changes the live program. */
function publish(url: string) {
    const word = window.prompt(t('This changes the real program. Type PUBLISH to confirm', 'ده بيغيّر البرنامج الحقيقي. اكتب PUBLISH للتأكيد'));
    if (word) router.post(url, { confirm: word }, { preserveScroll: true });
}

/** The group's messages in order, each with its pictures, voice notes and videos (loaded from the build machine). */
function Conversation({ messages }: { messages: NonNullable<OutsideRequest['messages']> }) {
    return (
        <ol className="mt-2 space-y-2">
            {messages.map((message, index) => (
                <li key={`${message.at}-${index}`} className={`rounded-lg p-2 ${message.kind === 'client' ? 'bg-slate-50' : message.kind === 'sent' ? 'bg-emerald-50' : 'bg-amber-50'}`}>
                    <p className="text-xs text-slate-500" dir="auto">
                        {message.from} · {new Date(message.at).toLocaleString()}
                    </p>
                    {message.text && <p className="whitespace-pre-wrap wrap-anywhere" dir="auto">{message.text}</p>}
                    {message.media.map((media) => (
                        <div key={media.url} className="mt-1">
                            {media.kind === 'image' && (
                                <a href={media.url} target="_blank" rel="noopener noreferrer">
                                    <img src={media.url} alt="" loading="lazy" className="max-h-72 rounded-md border" />
                                </a>
                            )}
                            {media.kind === 'audio' && <audio controls preload="none" src={media.url} className="w-full max-w-md" />}
                            {media.kind === 'video' && <video controls preload="none" src={media.url} className="max-h-80 max-w-full rounded-md" />}
                        </div>
                    ))}
                </li>
            ))}
        </ol>
    );
}

/** One request of the group: what was asked, where it stands, and the owner's buttons for it. */
export function RequestCard({ item, workPage }: { item: OutsideRequest; workPage: boolean }) {
    return (
        <article className="space-y-2 rounded-xl border bg-white p-4 text-sm">
            <p className="font-semibold wrap-anywhere" dir="auto">
                #{item.id} · {item.group} · {t(...STATUS[item.status])}
                {item.progress_percent ? <span dir="ltr"> {item.progress_percent}%</span> : null}
            </p>
            <details open={workPage}>
                <summary className="cursor-pointer text-slate-500">{t('What was asked', 'المطلوب')}</summary>
                {item.messages && item.messages.length > 0 ? <Conversation messages={item.messages} /> : <p className="mt-1 whitespace-pre-wrap wrap-anywhere" dir="auto">{item.text}</p>}
            </details>
            {item.question && <p className="whitespace-pre-wrap text-amber-700 wrap-anywhere" dir="auto">{item.question.text}</p>}
            {item.summary && <p className="whitespace-pre-wrap wrap-anywhere" dir="auto">{item.summary}</p>}
            {item.error && <p className="whitespace-pre-wrap text-red-700 wrap-anywhere" dir="ltr">{item.error}</p>}
            {item.publish.status && <p className="font-semibold">{t(...PUBLISH[item.publish.status])}{item.publish.note ? <span className="block whitespace-pre-wrap font-normal wrap-anywhere" dir="auto">{item.publish.note}</span> : null}</p>}
            {(item.approve_url || item.ignore_url) && (
                <p className="flex flex-wrap items-center gap-3">
                    {item.approve_url && <button type="button" className="min-h-11 rounded-lg bg-emerald-700 px-5 font-semibold text-white" onClick={() => confirmAction('Approve? The engineer starts on this group\'s request.', 'توافق؟ المهندس هيبدأ على طلب الجروب ده.') && router.post(item.approve_url as string, {}, { preserveScroll: true })}>{item.status === 'failed' ? t('Approve and try again', 'وافق وجرّب تاني') : t('Approve: start the work', 'موافقة: ابدأ الشغل')}</button>}
                    {item.ignore_url && <button type="button" className="min-h-11 rounded-lg border border-slate-300 px-4 font-semibold" onClick={() => router.post(item.ignore_url as string, {}, { preserveScroll: true })}>{t('Ignore', 'تجاهل')}</button>}
                </p>
            )}
            {item.status === 'done' && (
                <p className="flex flex-wrap items-center gap-3">
                    {item.staging_url && <a href={item.staging_url} target="_blank" rel="noopener noreferrer" className="min-h-11 rounded-lg border border-slate-300 px-4 py-2.5 font-semibold">{t('Open the trial copy', 'افتح نسخة التجربة')}</a>}
                    {item.publish_url && <button type="button" className="min-h-11 rounded-lg bg-slate-900 px-4 font-semibold text-white" onClick={() => publish(item.publish_url as string)}>{t('Publish the change to production', 'انشر التعديل على الإنتاج')}</button>}
                </p>
            )}
            <p className="flex flex-wrap gap-x-4 gap-y-1">
                {['running', 'asking', 'done', 'failed'].includes(item.status) && <span className="text-slate-500 wrap-anywhere" dir="ltr">{item.review_branch}</span>}
                {item.branch_url && <a href={item.branch_url} target="_blank" rel="noopener noreferrer" className="font-semibold text-blue-700 underline">{t('Review the changes', 'راجع التعديلات')}</a>}
                {!workPage && item.url && <Link href={item.url} className="font-semibold text-blue-700 underline">{t('Open: approve, steps, commits, answer', 'افتح: الموافقة والخطوات والـ commits والرد')}</Link>}
                {workPage && item.project_url && <Link href={item.project_url} className="font-semibold text-blue-700 underline">{t('Back to the project', 'ارجع للمشروع')}</Link>}
            </p>
        </article>
    );
}

/** Other people wrote much of this, so it is all shown as plain text. */
export default function OutsideRequests({ items, workPage }: { items: OutsideRequest[]; workPage: boolean }) {
    if (!items.length) return null;
    // what needs the owner first; ignored requests are folded under one line instead of a card each
    const open = items.filter((item) => item.status !== 'ignored');
    const ignored = items.filter((item) => item.status === 'ignored');

    return (
        <section className="space-y-3">
            <h2 className="text-lg font-bold">{t('From WhatsApp (only you see these)', 'من الواتساب (إنت بس اللي بتشوفها)')}</h2>
            {open.map((item) => <RequestCard key={`${item.source}-${item.id}`} item={item} workPage={workPage} />)}
            {ignored.length > 0 && (
                <details className="rounded-xl border bg-white p-4 text-sm">
                    <summary className="cursor-pointer text-slate-500">{t(`Ignored (${ignored.length})`, `اتجاهلت (${ignored.length})`)}</summary>
                    <ul className="mt-2 space-y-1">
                        {ignored.map((item) => (
                            <li key={`${item.source}-${item.id}`} className="wrap-anywhere text-slate-600" dir="auto">
                                #{item.id} · {item.text.split('\n')[0].slice(0, 120)}
                            </li>
                        ))}
                    </ul>
                </details>
            )}
        </section>
    );
}
