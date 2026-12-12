import React, { FormEvent, useState } from 'react';
import { Head, Link, router } from '@inertiajs/react';
import { toast } from 'sonner';
import { Download } from 'lucide-react';
import AdminSidebarLayout from '@/Layouts/AdminSidebarLayout';
import { t } from '@/Components/Admin/SoftwareStore/t';
import { STATUS_LABELS, Person, Visitor, deviceOf } from './Index';
import ReleasePanel, { ImportState, PublishProduction } from '@/Components/Admin/Builder/ReleasePanel';
import RequestReview, { ReviewItem } from '@/Components/Admin/Builder/RequestReview';
import WorkerLog, { WorkerEvent } from '@/Components/Admin/Builder/WorkerLog';
import OutsideRequests, { OutsideRequest } from '@/Components/Admin/Builder/OutsideRequests';
import Works, { WorkFile } from '@/Components/Admin/Builder/Works';
import Channels, { ChannelsState } from '@/Components/Admin/Builder/Channels';
import { confirmAction } from '@/Components/Admin/Builder/confirmAction';
import OwnerActionsLog, { OwnerAction } from '@/Components/Admin/Builder/OwnerActionsLog';

interface Message {
    id: number;
    role: 'user' | 'assistant' | 'team';
    text: string;
    question: boolean;
    files: { name: string; url: string }[];
    at: string;
}

interface Secret {
    id: number;
    name: string;
    source: string;
    updated_at: string | null;
}

/** What the site's estimator says the program costs: its pages at the platform rate plus each module's price. */
interface PriceScope {
    pages: number;
    page_rate: number;
    modules: { key: string; name: string; price: number }[];
    total: number;
}

interface Project {
    uuid: string;
    design_fee: string;
    design_url: string | null;
    title: string | null;
    status: string;
    awaiting_answer: boolean;
    amount: string;
    leave_discount_percent: number;
    leave_discount_usd: string;
    paid_total: string;
    quote_paid: string;
    price_max: string;
    currency: string;
    build_cost_usd: string;
    chat_cost_usd: number;
    budget_usd: string;
    build_model: string | null;
    price_scope: PriceScope | null;
    client_name: string | null;
    client_email: string | null;
    client_whatsapp: string | null;
    spec: string | null;
    error: string | null;
    version: number;
    chat_banned: boolean;
    visitor: Visitor;
    waits_for_owner: boolean;
}

function PersonLine({ person }: { person: Person }) {
    return (
        <>
            <a href={person.url} className="font-semibold text-blue-700" dir="auto">{person.name}</a>
            <span className="block text-slate-600" dir="ltr">{[person.email, person.phone].filter(Boolean).join(' · ')}</span>
        </>
    );
}

/** Who started this chat: the account, the address and device, the time, and whose link they came from. */
function VisitorCard({ visitor }: { visitor: Visitor }) {
    const rows: [string, React.ReactNode][] = [
        [t('Account', 'الحساب'), visitor.user ? <PersonLine person={visitor.user} /> : t('Guest, not signed in', 'زائر، مش عامل دخول')],
        [t('IP address', 'الـ IP'), <span dir="ltr">{[visitor.country, visitor.ip].filter(Boolean).join(' · ') || '—'}</span>],
        [t('Device', 'الجهاز'), <span dir="ltr" title={visitor.user_agent || ''}>{deviceOf(visitor.user_agent) || '—'}</span>],
        [t('Started', 'بدأ'), <span dir="ltr">{visitor.started_at || '—'}</span>],
        [t('Came from', 'جاي من'), visitor.referrer ? <PersonLine person={visitor.referrer} /> : t('No referral link', 'من غير رابط إحالة')],
    ];

    return (
        <dl className="grid gap-3 rounded-xl border bg-white p-4 text-sm sm:grid-cols-2 lg:grid-cols-5">
            {rows.map(([label, value]) => (
                <div key={label} className="min-w-0 wrap-break-word">
                    <dt className="text-slate-500">{label}</dt>
                    <dd>{value}</dd>
                </div>
            ))}
        </dl>
    );
}

/** Names the worker knows how to use for a deploy; any other name is passed to the build as it is. */
const COMMON_SECRETS = ['ssh_host', 'ssh_port', 'ssh_user', 'ssh_password', 'ssh_private_key', 'deploy_path', 'site_url', 'ftp_host', 'ftp_user', 'ftp_password', 'ftp_path'];

const WHO: Record<string, [string, string]> = {
    user: ['Customer', 'العميل'],
    assistant: ['AI', 'الـ AI'],
    team: ['Team', 'الفريق'],
    progress: ['Build progress', 'تقدّم البناء'],
};

const onDone = (en: string, ar: string) => ({
    preserveScroll: true,
    onSuccess: () => toast.success(t(en, ar)),
    onError: () => toast.error(t('Not saved. Check the fields.', 'متحفظش. راجع الخانات.')),
});

function MessageList({ messages }: { messages: Message[] }) {
    return (
        // min-w-0 and wrap-anywhere: a long link without spaces (fbclid=...) must wrap, not widen every card
        <ol className="min-w-0 space-y-3">
            {messages.map((message) => (
                <li key={message.id} className={`rounded-xl border p-3 ${message.role === 'user' ? 'bg-slate-50' : 'bg-white'} ${message.question ? 'border-amber-400' : ''}`}>
                    <p className="mb-1 text-xs font-semibold text-slate-500">
                        {t(...(WHO[message.role] ?? [message.role, message.role]))}{message.question && ` · ${t('question from the build', 'سؤال من البناء')}`} · <span dir="ltr">{message.at}</span>
                    </p>
                    <p className="whitespace-pre-wrap wrap-anywhere" dir="auto">{message.text}</p>
                    {message.files.length > 0 && (
                        <p className="mt-1 flex flex-wrap gap-x-3 gap-y-1 text-sm wrap-anywhere" dir="auto">
                            {message.files.map((file) => (
                                <a key={file.url} href={file.url} target="_blank" rel="noopener noreferrer" className="inline-flex items-center gap-1 text-blue-700 underline hover:text-blue-900">
                                    <Download className="h-3.5 w-3.5 shrink-0" aria-hidden="true" />{file.name}
                                </a>
                            ))}
                        </p>
                    )}
                </li>
            ))}
        </ol>
    );
}

function TeamReply({ project, outsideWork }: { project: Project; outsideWork: boolean }) {
    const [text, setText] = useState('');
    const send = (event: FormEvent) => {
        event.preventDefault();
        router.post(`/admin/builder/${project.uuid}/messages`, { text }, { ...onDone('Sent', 'اتبعت'), onSuccess: () => { setText(''); toast.success(t('Sent', 'اتبعت')); } });
    };

    return (
        <form onSubmit={send} className="space-y-2 rounded-xl border bg-white p-4">
            <label htmlFor="team-text" className="font-semibold">
                {project.awaiting_answer ? t('Answer the build', 'رد على البناء') : t('Write as the team', 'اكتب باسم الفريق')}
            </label>
            <p className="text-sm text-slate-500">
                {project.awaiting_answer
                    ? t('The build is waiting. Your answer goes straight to the engineer.', 'البناء مستني. ردك بيروح للمهندس على طول.')
                    : outsideWork
                    ? t('Kept on this work page only. The customer never sees it.', 'بتفضل في صفحة الشغل دي بس. العميل مش بيشوفها.')
                    : t('The customer sees it, and the AI reads it on the next message.', 'العميل بيشوفها، والـ AI بيقراها في الرسالة الجاية.')}
            </p>
            <textarea id="team-text" value={text} onChange={(event) => setText(event.target.value)} rows={3} required dir="auto" className="w-full rounded-lg border p-2" />
            <button type="submit" className="min-h-11 rounded-lg bg-slate-900 px-5 font-semibold text-white">{t('Send', 'ابعت')}</button>
        </form>
    );
}

function Secrets({ project, secrets }: { project: Project; secrets: Secret[] }) {
    const [name, setName] = useState('');
    const [value, setValue] = useState('');
    const save = (event: FormEvent) => {
        event.preventDefault();
        router.post(`/admin/builder/${project.uuid}/secrets`, { name, value }, { ...onDone('Saved', 'اتحفظ'), onSuccess: () => { setName(''); setValue(''); toast.success(t('Saved', 'اتحفظ')); } });
    };
    const remove = (secret: Secret) => confirmAction(`Remove ${secret.name}? The worker no longer gets it.`, `تشيل ${secret.name}؟ الـ worker مش هياخده تاني.`)
        && router.delete(`/admin/builder/${project.uuid}/secrets/${secret.id}`, onDone('Removed', 'اتشال'));

    return (
        <section className="space-y-3 rounded-xl border bg-white p-4">
            <h2 className="font-semibold">{t('Access details', 'بيانات الدخول')}</h2>
            <p className="text-sm text-slate-500">{t('Saved encrypted and given only to the build worker. With ssh_host or ftp_host, the build deploys by itself when it is done.', 'بتتحفظ مشفّرة وبتروح للـ worker بس. لو فيه ssh_host أو ftp_host البناء بيعمل deploy لوحده لما يخلص.')}</p>
            {secrets.length > 0 && (
                <ul className="divide-y text-sm">
                    {secrets.map((secret) => (
                        <li key={secret.id} className="flex items-center justify-between gap-2 py-2">
                            <span dir="ltr" className="font-mono">{secret.name} = ••••</span>
                            <span className="text-slate-500">{secret.source === 'team' ? t('team', 'الفريق') : t('customer', 'العميل')}</span>
                            <button type="button" onClick={() => remove(secret)} className="min-h-11 rounded-lg px-3 text-red-700">{t('Remove', 'شيل')}</button>
                        </li>
                    ))}
                </ul>
            )}
            <form onSubmit={save} className="flex flex-col gap-2">
                <input list="secret-names" value={name} onChange={(event) => setName(event.target.value)} required placeholder="ssh_host" aria-label={t('Name', 'الاسم')} dir="ltr" className="min-h-11 w-full min-w-0 rounded-lg border px-3" />
                <datalist id="secret-names">{COMMON_SECRETS.map((item) => <option key={item} value={item} />)}</datalist>
                <textarea value={value} onChange={(event) => setValue(event.target.value)} required rows={2} placeholder={t('Value', 'القيمة')} aria-label={t('Value', 'القيمة')} dir="ltr" className="min-h-11 w-full min-w-0 rounded-lg border px-3 py-2 font-mono" />
                <button type="submit" className="min-h-11 self-start rounded-lg bg-slate-900 px-5 font-semibold text-white">{t('Save', 'احفظ')}</button>
            </form>
        </section>
    );
}

/** A visitor who only plays with the chat: the owner closes their chat, or opens it again after the chat closed it. */
function ChatBan({ project }: { project: Project }) {
    const banned = project.chat_banned;
    const change = () => confirmAction(banned ? 'Open this visitor\'s chat again?' : 'Close this visitor\'s chat? They cannot write or start a new chat.', banned ? 'تفتح المحادثة للزائر ده تاني؟' : 'تقفل المحادثة على الزائر ده؟ مش هيقدر يكتب ولا يفتح محادثة جديدة.')
        && router.post(`/admin/builder/${project.uuid}/chat-ban`, { banned: !banned }, onDone(banned ? 'Chat opened again' : 'Chat closed', banned ? 'المحادثة اتفتحت تاني' : 'المحادثة اتقفلت'));

    return (
        <div className="space-y-2 rounded-xl border bg-white p-4">
            <p className="font-semibold">{banned ? t('This visitor is banned from the chat', 'الزائر ده محظور من الشات') : t('Chat ban', 'حظر الشات')}</p>
            <p className="text-sm text-slate-500">
                {banned
                    ? t('They cannot send messages or start a new chat until you lift the ban.', 'مش هيقدر يبعت رسائل ولا يفتح محادثة جديدة لحد ما تفك الحظر.')
                    : t('The chat bans a visitor by itself after a few messages that are not serious. You can also do it here.', 'الشات بيحظر الزائر لوحده بعد كام رسالة مش جد. وتقدر تحظره من هنا.')}
            </p>
            <button type="button" onClick={change} className={`min-h-11 rounded-lg px-5 font-semibold ${banned ? 'bg-slate-900 text-white' : 'border border-slate-300 text-slate-700'}`}>
                {banned ? t('Lift the ban', 'فك الحظر') : t('Ban this visitor', 'احظر الزائر ده')}
            </button>
        </div>
    );
}

/** A paid build that failed: send it back to the worker, which continues from the files saved on the drive. */
function RetryBuild({ project }: { project: Project }) {
    if (project.status !== 'failed') return null;
    const retry = () => confirmAction(`Send the build back to the worker? It spends up to $${project.budget_usd} more.`, `ترجّع التنفيذ للـ worker؟ هيصرف لحد $${project.budget_usd} كمان.`)
        && router.post(`/admin/builder/${project.uuid}/retry`, {}, onDone('Queued again', 'رجع للتنفيذ'));

    return (
        <div className="space-y-2 rounded-xl border bg-white p-4">
            <p className="font-semibold">{t('The build stopped', 'التنفيذ وقف')}</p>
            <p className="text-sm text-slate-500">
                {t('Fix the cause first (an access detail, a reply, the worker), then retry. The work already done is kept.',
                    'صلّح السبب الأول (بيانات دخول، رد، الـ worker)، وبعدين جرّب تاني. الشغل اللي اتعمل محفوظ.')}
            </p>
            <button type="button" onClick={retry} className="min-h-11 rounded-lg bg-slate-900 px-5 font-semibold text-white">{t('Retry the build', 'كمّل التنفيذ')}</button>
        </div>
    );
}

/** The discount a customer took when they started to leave the price, if any. */
function leaveDiscountNote(project: Project): string {
    if (Number(project.leave_discount_usd) <= 0) return '';
    const amount = `${project.leave_discount_usd} ${project.currency}`;
    return t(`after a ${project.leave_discount_percent}% leave discount (-${amount})`, `بعد خصم ${project.leave_discount_percent}% عند المغادرة (-${amount})`);
}

/**
 * A new project waits here: the owner reads (and may correct) the brief the engineer builds from, then starts it.
 * One with nothing paid says so plainly, and its main action sends it back to its price instead.
 */
function ProjectApproval({ project }: { project: Project }) {
    const [spec, setSpec] = useState(project.spec || '');
    if (!project.waits_for_owner) return null;
    const paid = Number(project.paid_total) > 0;
    // an unpaid project built anyway costs the build with nothing paid: the question says so in plain numbers
    const approve = () => confirmAction(
        paid ? `Start the build now? It spends up to $${project.budget_usd}.` : `Build it FREE? Nothing is paid and the build spends up to $${project.budget_usd}.`,
        paid ? `تبدأ التنفيذ دلوقتي؟ هيصرف لحد $${project.budget_usd}.` : `تبنيه مجاناً؟ مفيش أي حاجة مدفوعة والتنفيذ هيصرف لحد $${project.budget_usd}.`,
    ) && router.post(`/admin/builder/${project.uuid}/approve`, { spec }, onDone('Approved, the build starts', 'اتوافق عليه، والتنفيذ بدأ'));
    const backToPrice = () => router.post(`/admin/builder/${project.uuid}/back-to-price`, {}, onDone('Back to its price: the customer pays first', 'رجع لسعره: العميل يدفع الأول'));
    const main = 'min-h-11 w-full rounded-lg bg-slate-900 px-5 font-semibold text-white sm:w-auto';
    const second = 'min-h-11 w-full rounded-lg border px-5 font-semibold sm:w-auto';

    return (
        <section id="approve" className={`scroll-mt-4 space-y-3 rounded-xl border bg-white p-4 ${paid ? 'border-amber-400' : 'border-red-500'}`}>
            <h2 className="font-semibold">{t('New project waiting for your approval', 'مشروع جديد مستني موافقتك')}</h2>
            {paid ? (
                <p className="text-sm text-slate-500">{t('Paid. Nothing is built before you approve. This brief is exactly what the engineer builds from.', 'اتدفع. مفيش حاجة هتتبني قبل موافقتك. الـ brief ده هو اللي المهندس هيبني منه بالظبط.')}</p>
            ) : (
                <p className="text-sm font-semibold text-red-700">{t(`Not paid: 0 of ${project.amount} ${project.currency}. Send it back to its price and the customer pays first.`, `مش مدفوع: 0 من ${project.amount} ${project.currency}. رجّعه لسعره والعميل يدفع الأول.`)}</p>
            )}
            <textarea value={spec} onChange={(event) => setSpec(event.target.value)} rows={10} dir="auto" aria-label={t('Build brief', 'الـ brief')} className="w-full rounded-lg border p-2 text-sm" />
            <div className="flex flex-wrap gap-2">
                {!paid && <button type="button" onClick={backToPrice} className={main}>{t('Back to its price', 'رجّعه لسعره')}</button>}
                <button type="button" onClick={approve} className={paid ? main : second}>{t(paid ? 'Approve and start' : 'Build it free anyway', paid ? 'وافق وابدأ' : 'ابنيه مجاناً برضه')}</button>
            </div>
        </section>
    );
}

/** The four numbers the owner checks first: what the customer was quoted and paid, and what the chat and the build cost. */
function Money({ project }: { project: Project }) {
    const items: [string, string, string][] = [
        [t('Price quoted', 'السعر المعروض'), `${project.amount} ${project.currency}`, leaveDiscountNote(project)],
        [t('Paid so far', 'المدفوع لحد دلوقتي'), `${project.paid_total} ${project.currency}`, ''],
        [t('Chat cost', 'تكلفة الشات'), `$${project.chat_cost_usd.toFixed(4)}`, ''],
        [t('Build cost', 'تكلفة التنفيذ'), `$${Number(project.build_cost_usd).toFixed(2)}`, t(`budget $${project.budget_usd}`, `الميزانية $${project.budget_usd}`)],
    ];

    return (
        <div className="space-y-2">
            <dl className="grid grid-cols-2 gap-3 sm:grid-cols-4">
                {items.map(([label, value, note]) => (
                    <div key={label} className="rounded-xl border bg-white p-3">
                        <dt className="text-sm text-slate-500">{label}</dt>
                        <dd className="text-xl font-bold" dir="ltr">{value}</dd>
                        {note && <dd className="text-xs text-slate-500" dir="ltr">{note}</dd>}
                    </div>
                ))}
            </dl>
            {project.price_scope && <EstimatorBreakdown scope={project.price_scope} />}
        </div>
    );
}

/** How the estimator reached its price, so the owner sees why the quote is what it is. */
function EstimatorBreakdown({ scope }: { scope: PriceScope }) {
    const parts = [`${scope.pages} × $${scope.page_rate}`, ...scope.modules.map((module) => `${module.name} $${module.price}`)];

    return (
        <p className="text-sm wrap-break-word text-slate-600">
            <span className="font-semibold">{t('Estimator', 'حسب الـ Estimator')}: </span>
            <span dir="ltr">{parts.join(' + ')} = ${scope.total}</span>
        </p>
    );
}

/** The work turned out bigger than the price: ask the customer for more, up to the top of the range they saw. */
function AskForMore({ project }: { project: Project }) {
    const room = Math.round((Number(project.price_max) - Number(project.amount)) * 100) / 100;
    const [amount, setAmount] = useState('');
    if (project.status === 'quoted' || Number(project.quote_paid) <= 0 || room <= 0) return null;
    const save = (event: FormEvent) => {
        event.preventDefault();
        if (!confirmAction(`Ask the customer for ${amount} ${project.currency} more? Their files stay locked until they pay.`, `تطلب من العميل ${amount} ${project.currency} زيادة؟ ملفاته هتفضل مقفولة لحد ما يدفع.`)) return;
        router.post(`/admin/builder/${project.uuid}/extra`, { amount }, { ...onDone('Added to the price', 'اتضاف على السعر'), onSuccess: () => { setAmount(''); toast.success(t('Added to the price', 'اتضاف على السعر')); } });
    };

    return (
        <form onSubmit={save} className="space-y-2 rounded-xl border bg-white p-4">
            <label htmlFor="extra-amount" className="font-semibold">{t('Ask for more', 'اطلب فرق')}</label>
            <p className="text-sm text-slate-500">
                {t(`The work is bigger than the price? Up to ${room} ${project.currency} more (the top of the range the customer saw). The files stay locked until it is paid.`,
                    `الشغل أكبر من السعر؟ تقدر تطلب لحد ${room} ${project.currency} زيادة (أعلى المدى اللي العميل شافه). الملفات بتفضل مقفولة لحد ما يدفع.`)}
            </p>
            <input id="extra-amount" type="number" required min={1} max={room} step="0.01" value={amount} onChange={(event) => setAmount(event.target.value)} dir="ltr" className="min-h-11 w-full rounded-lg border px-3" />
            <button type="submit" className="min-h-11 rounded-lg bg-slate-900 px-5 font-semibold text-white">{t('Add to the price', 'ضيفه على السعر')}</button>
        </form>
    );
}

/** The designer's Figma link. Saving it starts the build of a project that waits for its design. */
function DesignLink({ project }: { project: Project }) {
    const [url, setUrl] = useState(project.design_url || '');
    if (Number(project.design_fee) <= 0 && !project.design_url) return null;
    const save = (event: FormEvent) => {
        event.preventDefault();
        if (project.status === 'designing' && !confirmAction('Save the design? The build starts now.', 'تحفظ التصميم؟ التنفيذ هيبدأ دلوقتي.')) return;
        router.post(`/admin/builder/${project.uuid}/design`, { design_url: url }, onDone('Saved, the build has started', 'اتحفظ، والتنفيذ بدأ'));
    };

    return (
        <form onSubmit={save} className="space-y-2 rounded-xl border bg-white p-4">
            <label htmlFor="design-url" className="font-semibold">{t('Design (Figma link)', 'التصميم (لينك Figma)')}</label>
            <p className="text-sm text-slate-500">
                {t(`The customer paid ${project.design_fee} for a professional design. Share the Figma file "anyone with the link can view", paste the link, and the build starts.`,
                    `العميل دفع ${project.design_fee} للتصميم. خلّي ملف Figma متاح لأي حد معاه اللينك، والزق اللينك هنا، والتنفيذ هيبدأ.`)}
            </p>
            <input id="design-url" type="url" required value={url} onChange={(event) => setUrl(event.target.value)} dir="ltr" placeholder="https://www.figma.com/design/..." className="min-h-11 w-full rounded-lg border px-3" />
            <button type="submit" className="min-h-11 rounded-lg bg-slate-900 px-5 font-semibold text-white">{t('Save and start the build', 'احفظ وابدأ التنفيذ')}</button>
        </form>
    );
}

type TabKey = 'works' | 'channels' | 'overview' | 'chat' | 'settings';

/** The tab the address names (#chat...), else the work files when there are any. */
function firstTab(hasWorks: boolean): TabKey {
    const named = typeof window !== 'undefined' ? window.location.hash.replace('#', '') : '';
    return (['works', 'channels', 'overview', 'chat', 'settings'] as const).find((key) => key === named) ?? (hasWorks ? 'works' : 'overview');
}

/** One AI builder chat: the owner's work files first, then the overview, the conversation and the settings, each on its own tab. */
export default function BuilderShow({ project, messages, secrets, chatUrl, import: imported, requests, workerEvents, ownerActions = [], outsideWork, outside, works, channels }: { project: Project; messages: Message[]; secrets: Secret[]; chatUrl: string; import: ImportState | null; requests: ReviewItem[]; workerEvents: WorkerEvent[]; ownerActions?: OwnerAction[]; outsideWork: boolean; outside: OutsideRequest[]; works: WorkFile[]; channels: ChannelsState | null }) {
    const hasWorks = works.length > 0;
    const [tab, setTab] = useState<TabKey>(() => firstTab(hasWorks));
    const choose = (key: TabKey) => { setTab(key); window.history.replaceState(null, '', `#${key}`); };
    const tabs: [TabKey, string, string][] = [
        ...(hasWorks ? [['works', 'Work', 'الأعمال'] as [TabKey, string, string]] : []),
        ...(channels ? [['channels', 'Channels', 'القنوات'] as [TabKey, string, string]] : []),
        ['overview', 'Overview', 'نظرة عامة'],
        ['chat', 'Chat', 'المحادثة'],
        ['settings', 'Settings', 'الإعدادات'],
    ];

    return (
        <AdminSidebarLayout>
            <Head title={project.title || t('AI builder chat', 'محادثة منشئ البرامج')} />
            <div className="mx-auto max-w-5xl space-y-4 overflow-x-clip p-4">
                <Link href="/admin/builder" className="text-sm font-semibold text-slate-600">{t('All chats', 'كل المحادثات')}</Link>
                <div className="flex flex-wrap items-baseline justify-between gap-2">
                    <h1 className="text-2xl font-bold" dir="auto">{project.title || t('(no title yet)', '(لسه من غير اسم)')}</h1>
                    {!outsideWork && <a href={chatUrl} target="_blank" rel="noopener" className="text-sm font-semibold text-blue-700">{t('Open the customer page', 'افتح صفحة العميل')}</a>}
                </div>
                <p className="text-sm text-slate-600">
                    {t(...(STATUS_LABELS[project.status] || [project.status, project.status]))}
                    {project.awaiting_answer && <span className="font-semibold text-amber-700"> · {t('waiting for an answer', 'مستني رد')}</span>}
                    {project.build_model && <> · <span dir="ltr">{project.build_model}</span></>}
                    {project.client_name && <> · <span dir="auto">{project.client_name}</span> <span dir="ltr">{project.client_whatsapp} {project.client_email}</span></>}
                </p>
                {project.error && <p className="rounded-lg bg-red-50 p-3 text-sm text-red-800 whitespace-pre-wrap wrap-anywhere" dir="ltr">{project.error}</p>}

                <div role="tablist" className="flex gap-1 overflow-x-auto border-b">
                    {tabs.map(([key, en, ar]) => (
                        <button key={key} type="button" role="tab" aria-selected={tab === key} onClick={() => choose(key)} className={`min-h-11 shrink-0 border-b-2 px-4 font-semibold ${tab === key ? 'border-slate-900 text-slate-900' : 'border-transparent text-slate-500'}`}>
                            {t(en, ar)}
                        </button>
                    ))}
                </div>

                {tab === 'works' && (
                    <div className="space-y-4">
                        {/* one button for everything merged, so no change has to be opened and published alone */}
                        {imported && <div className="rounded-xl border bg-white p-4 text-sm"><PublishProduction uuid={project.uuid} state={imported} /></div>}
                        <Works works={works} ignored={outside.filter((item) => item.status === 'ignored')} />
                    </div>
                )}

                {tab === 'channels' && channels && <Channels channels={channels} projectUuid={project.uuid} url={`/admin/builder/${project.uuid}/channels/command`} />}

                {tab === 'overview' && (
                    <div className="space-y-4">
                        {!outsideWork && <VisitorCard visitor={project.visitor} />}
                        <Money project={project} />
                        {!hasWorks && <OutsideRequests items={outside} workPage={outsideWork} />}
                        <ProjectApproval project={project} />
                        <RequestReview uuid={project.uuid} items={requests} currency={project.currency} release={imported ?? null} outsideWork={outsideWork} />
                    </div>
                )}

                {tab === 'chat' && (
                    <div className="grid gap-4 lg:grid-cols-[3fr_2fr]">
                        <MessageList messages={messages} />
                        <div className="min-w-0 space-y-4">
                            <WorkerLog events={workerEvents} live={project.status === 'building'} />
                            <OwnerActionsLog actions={ownerActions} />
                            <TeamReply project={project} outsideWork={outsideWork} />
                        </div>
                    </div>
                )}

                {tab === 'settings' && (
                    <div className="min-w-0 space-y-4">
                        {imported && <ReleasePanel uuid={project.uuid} state={imported} />}
                        <RetryBuild project={project} />
                        {!outsideWork && <ChatBan project={project} />}
                        <DesignLink project={project} />
                        <AskForMore project={project} />
                        <Secrets project={project} secrets={secrets} />
                        {project.spec && (
                            <details className="rounded-xl border bg-white p-4">
                                <summary className="cursor-pointer font-semibold">{t('Build brief', 'الـ brief')}</summary>
                                <pre className="mt-2 whitespace-pre-wrap break-words text-sm" dir="ltr">{project.spec}</pre>
                            </details>
                        )}
                    </div>
                )}
            </div>
        </AdminSidebarLayout>
    );
}
