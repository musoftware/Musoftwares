import React, { FormEvent, useEffect, useState } from 'react';
import { router } from '@inertiajs/react';
import { t } from '@/Components/Admin/SoftwareStore/t';

/** What the build PC reported about the owner's channels, and the owner's changes still waiting for it. */
export interface ChannelsState {
    machine_up: boolean;
    reported_at: string | null;
    whatsapp: {
        connected: boolean;
        service_down?: boolean;
        needsLink?: boolean;
        me?: string | null;
        groups?: { id: string; name: string }[];
        followed?: { id: string; name: string; project: string; announce: boolean; budget: number }[];
        projects?: { uuid: string; name: string }[];
    } | null;
    telegram: { reachable: boolean } | null;
    commands: { id: number; action: string; payload: Record<string, unknown> | null; status: 'pending' | 'taken' | 'done' | 'failed'; result: string | null; at: string }[];
}

const ACTION: Record<string, [string, string]> = {
    follow: ['Follow a group', 'متابعة جروب'],
    unfollow: ['Stop following a group', 'إيقاف متابعة جروب'],
    test_telegram: ['Test Instinct', 'اختبار Instinct'],
};

const STATE: Record<string, [string, string]> = {
    pending: ['Waiting for the build PC', 'مستني الجهاز'],
    taken: ['The build PC is doing it', 'الجهاز بيعملها'],
    done: ['Done', 'تمت'],
    failed: ['Failed', 'فشلت'],
};

function Badge({ ok, yes, no }: { ok: boolean; yes: [string, string]; no: [string, string] }) {
    return <span className={`rounded-full px-2 py-0.5 text-xs font-semibold ${ok ? 'bg-emerald-100 text-emerald-800' : 'bg-red-100 text-red-800'}`}>{ok ? t(...yes) : t(...no)}</span>;
}

/** Follow a group for a project, announce or not, with its budget per request. */
function FollowForm({ url, state }: { url: string; state: NonNullable<ChannelsState['whatsapp']> }) {
    const followed = new Set((state.followed ?? []).map((group) => group.id));
    const free = (state.groups ?? []).filter((group) => !followed.has(group.id));
    const [group, setGroup] = useState('');
    const [project, setProject] = useState('');
    const [announce, setAnnounce] = useState(true);
    const [budget, setBudget] = useState(6);
    const [days, setDays] = useState(0);
    const submit = (event: FormEvent) => {
        event.preventDefault();
        const picked = free.find((one) => one.id === group);
        router.post(url, { action: 'follow', group, name: picked?.name, project, announce, budget, days }, { preserveScroll: true, onSuccess: () => setGroup('') });
    };

    return (
        <form onSubmit={submit} className="space-y-3 rounded-xl border bg-white p-4 text-sm">
            <h3 className="font-semibold">{t('Follow a WhatsApp group', 'تابع جروب واتساب')}</h3>
            {free.length === 0 && <p className="text-slate-500">{t('No group to add: every group is followed, or the list was not read yet.', 'مفيش جروب تضيفه: كل الجروبات متابَعة، أو القايمة لسه ما اتقرتش.')}</p>}
            <label className="block">
                <span className="text-slate-600">{t('Group', 'الجروب')}</span>
                <select required value={group} onChange={(event) => setGroup(event.target.value)} className="mt-1 min-h-11 w-full rounded-lg border px-2" dir="auto">
                    <option value="">{t('Choose…', 'اختار…')}</option>
                    {free.map((one) => <option key={one.id} value={one.id}>{one.name}</option>)}
                </select>
            </label>
            <label className="block">
                <span className="text-slate-600">{t('Its project (one project, one group)', 'مشروعه (مشروع واحد لكل جروب)')}</span>
                <select required value={project} onChange={(event) => setProject(event.target.value)} className="mt-1 min-h-11 w-full rounded-lg border px-2" dir="auto">
                    <option value="">{t('Choose…', 'اختار…')}</option>
                    {(state.projects ?? []).map((one) => <option key={one.uuid} value={one.uuid}>{one.name}</option>)}
                </select>
            </label>
            <div className="flex flex-wrap items-center gap-4">
                <label className="flex items-center gap-2"><input type="checkbox" checked={announce} onChange={(event) => setAnnounce(event.target.checked)} />{t('Tell the group when work starts and ends', 'يقول للجروب لما الشغل يبدأ ويخلص')}</label>
                <label className="flex items-center gap-2">{t('Budget per request (USD)', 'ميزانية الطلب (دولار)')}
                    <input type="number" min={1} max={30} value={budget} onChange={(event) => setBudget(Number(event.target.value))} className="min-h-11 w-20 rounded-lg border px-2" dir="ltr" />
                </label>
                <label className="flex items-center gap-2">{t('Read talk from the last (days)', 'اقرا كلام آخر (يوم)')}
                    <input type="number" min={0} max={30} value={days} onChange={(event) => setDays(Number(event.target.value))} className="min-h-11 w-20 rounded-lg border px-2" dir="ltr" />
                </label>
            </div>
            <button type="submit" className="min-h-11 rounded-lg bg-slate-900 px-5 font-semibold text-white">{t('Follow', 'تابع')}</button>
        </form>
    );
}

/** The Channels tab: WhatsApp and Telegram (Instinct), both on the build PC; the site shows them and sends it the owner's changes. */
export default function Channels({ channels, url }: { channels: ChannelsState; url: string }) {
    const waiting = channels.commands.some((command) => command.status === 'pending' || command.status === 'taken');
    // while the PC has not answered a change yet, the page looks again every few seconds
    useEffect(() => {
        if (!waiting) return;
        const timer = setInterval(() => router.reload({ only: ['channels'] }), 4000);
        return () => clearInterval(timer);
    }, [waiting]);
    const whatsapp = channels.whatsapp;
    const send = (body: Record<string, string>) => router.post(url, body, { preserveScroll: true });

    return (
        <div className="space-y-4">
            <p className="flex flex-wrap items-center gap-2 text-sm text-slate-600">
                <Badge ok={channels.machine_up} yes={['The build PC is answering', 'الجهاز بيرد']} no={['The build PC is not answering', 'الجهاز مش بيرد']} />
                {channels.reported_at && <span>{t('Last report', 'آخر تقرير')}: {new Date(channels.reported_at.replace(' ', 'T') + 'Z').toLocaleString()}</span>}
            </p>

            <section className="space-y-3 rounded-xl border bg-white p-4 text-sm">
                <div className="flex flex-wrap items-center justify-between gap-2">
                    <h3 className="text-base font-bold">{t('WhatsApp', 'واتساب')}</h3>
                    {whatsapp && <Badge ok={whatsapp.connected} yes={['Linked', 'مربوط']} no={[whatsapp.service_down ? 'Service is down' : whatsapp.needsLink ? 'Needs linking on the PC' : 'Not connected', whatsapp.service_down ? 'الخدمة واقفة' : whatsapp.needsLink ? 'محتاج ربط من الجهاز' : 'مش متوصل']} />}
                </div>
                {!whatsapp && <p className="text-slate-500">{t('The build PC has not reported yet.', 'الجهاز لسه ما بعتش تقرير.')}</p>}
                {whatsapp?.needsLink && <p className="text-amber-700">{t('Linking the phone (the QR code) is done once on the build PC itself, never over the web.', 'ربط التليفون (كود الـQR) بيتعمل مرة واحدة من الجهاز نفسه، مش من النت.')}</p>}
                {whatsapp?.me && <p className="text-slate-600" dir="ltr">{whatsapp.me}</p>}
                {whatsapp && (
                    <ul className="space-y-2">
                        {(whatsapp.followed ?? []).map((group) => (
                            <li key={group.id} className="flex flex-wrap items-center justify-between gap-2 rounded-lg bg-slate-50 p-3">
                                <span className="min-w-0">
                                    <span className="block font-semibold wrap-anywhere" dir="auto">{group.name}</span>
                                    <span className="block text-xs text-slate-500" dir="auto">{(whatsapp.projects ?? []).find((project) => project.uuid === group.project)?.name ?? group.project} · {group.announce ? t('tells the group', 'بيبلّغ الجروب') : t('silent', 'ساكت')} · ${group.budget}</span>
                                </span>
                                <button type="button" className="min-h-11 rounded-lg border border-slate-300 px-4 font-semibold" onClick={() => window.confirm(t('Stop following this group?', 'توقف متابعة الجروب ده؟')) && send({ action: 'unfollow', group: group.id })}>{t('Stop following', 'أوقف المتابعة')}</button>
                            </li>
                        ))}
                        {(whatsapp.followed ?? []).length === 0 && <li className="text-slate-500">{t('No group is followed yet.', 'مفيش جروب متابَع لسه.')}</li>}
                    </ul>
                )}
            </section>

            {whatsapp?.connected && <FollowForm url={url} state={whatsapp} />}

            <section className="space-y-3 rounded-xl border bg-white p-4 text-sm">
                <div className="flex flex-wrap items-center justify-between gap-2">
                    <h3 className="text-base font-bold">{t('Telegram (Instinct)', 'تيليجرام (Instinct)')}</h3>
                    {channels.telegram && <Badge ok={channels.telegram.reachable} yes={['Instinct is running', 'Instinct شغال']} no={['Instinct is not running', 'Instinct واقف']} />}
                </div>
                <p className="text-slate-600">{t('The alerts reach you there, and your words there («نفذ 3», «تجاهل 3», «رد 3: ...») are the orders to the engineer.', 'التنبيهات بتوصلك هناك، وكلامك هناك («نفذ 3» و«تجاهل 3» و«رد 3: ...») هو الأوامر للمهندس.')}</p>
                <button type="button" className="min-h-11 rounded-lg border border-slate-300 px-4 font-semibold" onClick={() => send({ action: 'test_telegram' })}>{t('Send a test message', 'ابعت رسالة تجربة')}</button>
            </section>

            {channels.commands.length > 0 && (
                <section className="space-y-1 rounded-xl border bg-white p-4 text-sm">
                    <h3 className="font-semibold">{t('Your latest changes', 'آخر تغييراتك')}</h3>
                    <ul className="space-y-1">
                        {channels.commands.map((command) => (
                            <li key={command.id} className="flex flex-wrap items-center gap-2">
                                <span className={`rounded-full px-2 py-0.5 text-xs font-semibold ${command.status === 'done' ? 'bg-emerald-100 text-emerald-800' : command.status === 'failed' ? 'bg-red-100 text-red-800' : 'bg-amber-100 text-amber-800'}`}>{t(...STATE[command.status])}</span>
                                <span>{t(...(ACTION[command.action] ?? [command.action, command.action]))}</span>
                                {command.result && <span className="text-red-700 wrap-anywhere" dir="auto">{command.result}</span>}
                            </li>
                        ))}
                    </ul>
                </section>
            )}
        </div>
    );
}
