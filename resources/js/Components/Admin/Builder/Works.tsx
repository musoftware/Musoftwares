import React, { useState } from 'react';
import { router } from '@inertiajs/react';
import { t } from '@/Components/Admin/SoftwareStore/t';
import { OutsideRequest, RequestCard } from '@/Components/Admin/Builder/OutsideRequests';

/** One line of a work file's timeline: when, through which channel, what. */
interface TimelineEvent {
    at: string;
    label: string;
    text: string;
    url: string | null;
    url_label: string | null;
    channel: 'whatsapp' | 'telegram' | 'site' | 'builder';
    channel_label: string;
    request: number;
    media?: { kind: 'image' | 'video' | 'audio'; url: string }[];
}

/** One file of the owner's work: the requests about one part of the program, and their whole history. */
export interface WorkFile {
    id: number;
    title: string;
    status: 'needs_owner' | 'in_progress' | 'done' | 'ignored';
    requests: OutsideRequest[];
    timeline: TimelineEvent[];
    updated_at: string;
    move_url: string;
    rename_url: string;
}

const STATUS: Record<WorkFile['status'], [string, string, string]> = {
    needs_owner: ['Needs you', 'مستني قرارك', 'bg-amber-100 text-amber-800'],
    in_progress: ['In progress', 'شغال', 'bg-blue-100 text-blue-800'],
    done: ['Done', 'خلص', 'bg-emerald-100 text-emerald-800'],
    ignored: ['Ignored', 'اتجاهل', 'bg-slate-100 text-slate-600'],
};

const CHANNEL: Record<TimelineEvent['channel'], string> = {
    whatsapp: 'bg-green-100 text-green-800',
    telegram: 'bg-sky-100 text-sky-800',
    site: 'bg-violet-100 text-violet-800',
    builder: 'bg-slate-100 text-slate-700',
};

const when = (iso: string) => new Date(iso).toLocaleString();

/** Every line of a file in time order, each with the channel it came through; pictures, voice notes and videos in place. */
function Timeline({ events }: { events: TimelineEvent[] }) {
    return (
        <ol className="relative space-y-3 border-s-2 border-slate-200 ps-4">
            {events.map((event, index) => (
                <li key={`${event.at}-${index}`} className="relative">
                    <span className="absolute -start-[1.4rem] top-1.5 size-3 rounded-full border-2 border-white bg-slate-400" />
                    <p className="flex flex-wrap items-center gap-2 text-xs text-slate-500">
                        <span>{when(event.at)}</span>
                        <span className={`rounded-full px-2 py-0.5 font-semibold ${CHANNEL[event.channel]}`} dir="auto">{event.channel_label}</span>
                        <span className="font-semibold text-slate-700">{event.label}</span>
                        <span dir="ltr">#{event.request}</span>
                    </p>
                    {event.text && <p className="whitespace-pre-wrap text-sm wrap-anywhere" dir="auto">{event.text}</p>}
                    {event.media?.map((media) => (
                        <div key={media.url} className="mt-1">
                            {media.kind === 'image' && <a href={media.url} target="_blank" rel="noopener noreferrer"><img src={media.url} alt="" loading="lazy" className="max-h-64 rounded-md border" /></a>}
                            {media.kind === 'audio' && <audio controls preload="none" src={media.url} className="w-full max-w-md" />}
                            {media.kind === 'video' && <video controls preload="none" src={media.url} className="max-h-72 max-w-full rounded-md" />}
                        </div>
                    ))}
                    {event.url && <a href={event.url} target="_blank" rel="noopener noreferrer" className="text-sm font-semibold text-blue-700 underline">{event.url_label}</a>}
                </li>
            ))}
        </ol>
    );
}

/** The open file: its name (renamable), where each request is, a timeline of everything, and the way to move a request. */
function WorkDetail({ work, others, onBack }: { work: WorkFile; others: WorkFile[]; onBack: () => void }) {
    const [title, setTitle] = useState(work.title);
    const rename = () => title.trim() && title !== work.title && router.post(work.rename_url, { title }, { preserveScroll: true });
    const move = (request: number, target: string) => router.post(work.move_url, target === 'new' ? { request } : { request, work_id: Number(target) }, { preserveScroll: true });

    return (
        <div className="space-y-4">
            <button type="button" onClick={onBack} className="text-sm font-semibold text-slate-600">{t('All work files', 'كل الأعمال')}</button>
            <div className="flex flex-wrap items-center gap-2">
                <input value={title} onChange={(event) => setTitle(event.target.value)} onBlur={rename} aria-label={t('File name', 'اسم الملف')} dir="auto" className="min-h-11 min-w-0 flex-1 rounded-lg border px-3 text-lg font-bold" />
                <span className={`rounded-full px-3 py-1 text-sm font-semibold ${STATUS[work.status][2]}`}>{t(STATUS[work.status][0], STATUS[work.status][1])}</span>
            </div>

            <section className="space-y-2">
                <h3 className="font-semibold">{t('Timeline', 'التايم لاين')}</h3>
                {work.timeline.length ? <Timeline events={work.timeline} /> : <p className="text-sm text-slate-500">{t('Nothing yet.', 'لسه مفيش حاجة.')}</p>}
            </section>

            <section className="space-y-2">
                <h3 className="font-semibold">{t('Requests in this file', 'الطلبات اللي في الملف')}</h3>
                {work.requests.map((request) => (
                    <div key={`${request.source}-${request.id}`} className="space-y-1">
                        <RequestCard item={request} workPage={false} />
                        <label className="flex flex-wrap items-center gap-2 text-sm text-slate-600">
                            {t('Move to', 'انقله إلى')}
                            <select className="min-h-11 rounded-lg border px-2" value="" onChange={(event) => event.target.value && move(request.id, event.target.value)}>
                                <option value="">{t('Choose a file…', 'اختار ملف…')}</option>
                                {others.map((other) => <option key={other.id} value={other.id}>{other.title}</option>)}
                                <option value="new">{t('A new file', 'ملف جديد')}</option>
                            </select>
                        </label>
                    </div>
                ))}
            </section>
        </div>
    );
}

/** The works tab: a card per file, the ones that need the owner first; a click opens the file. */
export default function Works({ works, ignored = [] }: { works: WorkFile[]; ignored?: OutsideRequest[] }) {
    const [openId, setOpenId] = useState<number | null>(null);
    const open = works.find((work) => work.id === openId) ?? null;
    if (open) return <WorkDetail work={open} others={works.filter((work) => work.id !== open.id)} onBack={() => setOpenId(null)} />;

    const order = { needs_owner: 0, in_progress: 1, done: 2, ignored: 3 } as const;
    const sorted = [...works].sort((a, b) => order[a.status] - order[b.status] || b.updated_at.localeCompare(a.updated_at));
    if (!sorted.length) return <p className="rounded-xl border bg-white p-4 text-sm text-slate-500">{t('No work yet. Requests from the group appear here, grouped by the part of the program they are about.', 'لسه مفيش شغل. طلبات الجروب هتظهر هنا مجمعة حسب الجزء اللي بتخصه في البرنامج.')}</p>;

    return (
        <div className="space-y-4">
        <ul className="grid gap-3 sm:grid-cols-2">
            {sorted.map((work) => (
                <li key={work.id}>
                    <button type="button" onClick={() => setOpenId(work.id)} className="block min-h-11 w-full space-y-2 rounded-xl border bg-white p-4 text-start hover:border-slate-400">
                        <span className="flex items-start justify-between gap-2">
                            <span className="font-semibold wrap-anywhere" dir="auto">{work.title}</span>
                            <span className={`shrink-0 rounded-full px-2 py-0.5 text-xs font-semibold ${STATUS[work.status][2]}`}>{t(STATUS[work.status][0], STATUS[work.status][1])}</span>
                        </span>
                        <span className="block text-xs text-slate-500">
                            {t(`${work.requests.length} requests`, `${work.requests.length} طلب`)} · {when(work.updated_at)}
                        </span>
                        {work.timeline.at(-1)?.text && <span className="block line-clamp-2 text-sm text-slate-600 wrap-anywhere" dir="auto">{work.timeline.at(-1)?.text}</span>}
                    </button>
                </li>
            ))}
        </ul>
        {ignored.length > 0 && (
            <details className="rounded-xl border bg-white p-4 text-sm">
                <summary className="cursor-pointer text-slate-500">{t(`Ignored and plain conversation (${ignored.length})`, `اتجاهلت وكلام عادي (${ignored.length})`)}</summary>
                <ul className="mt-2 space-y-1">
                    {ignored.map((item) => <li key={`${item.source}-${item.id}`} className="wrap-anywhere text-slate-600" dir="auto">{item.text.split('\n')[0].slice(0, 140)}</li>)}
                </ul>
            </details>
        )}
        </div>
    );
}
