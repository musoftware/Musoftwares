import React, { useState } from 'react';
import { router } from '@inertiajs/react';
import { t } from '@/Components/Admin/SoftwareStore/t';
import { confirmAction } from '@/Components/Admin/Builder/confirmAction';

export interface ImportState {
    github_repo: string | null;
    release_mode: 'each' | 'batch' | 'manual';
    release_after_changes: number;
    release_quiet_minutes: number;
    deploy_enabled: boolean;
    own_work: boolean;
    intake_pre_approved: boolean;
    production?: { status: 'requested' | 'running' | 'done' | 'failed' | null; note: string | null; requested_at: string | null; finished_at: string | null };
    staging_url: string | null;
    has_customer_account: boolean;
    server_access: boolean;
    version: number;
    released_version: number;
    imported_at: string | null;
    released_at: string | null;
    changes_waiting: number;
    pull_request_url: string | null;
    can_release: boolean;
}

function ruleText(state: ImportState): string {
    if (state.release_mode === 'each') return t('After every change', 'بعد كل تعديل');
    if (state.release_mode === 'manual') return t('Only when you release it', 'لما ترفعها بنفسك بس');
    return t(`When ${state.release_after_changes} changes wait, or the customer is quiet for ${state.release_quiet_minutes} minutes`,
        `لما يتجمع ${state.release_after_changes} تعديلات، أو العميل يسكت ${state.release_quiet_minutes} دقيقة`);
}

/** Where the owner tries the changes before they go live; only the owner sees this. */
function StagingLink({ uuid, state }: { uuid: string; state: ImportState }) {
    const [url, setUrl] = useState(state.staging_url ?? '');
    const [sending, setSending] = useState(false);
    const save = () => router.post(`/admin/builder/${uuid}/staging-url`, { staging_url: url.trim() || null }, { preserveScroll: true, onStart: () => setSending(true), onFinish: () => setSending(false) });

    return (
        <div className="space-y-2">
            <label className="block font-medium" htmlFor="staging-url">{t('Trial copy (staging) address', 'عنوان نسخة التجربة (staging)')}</label>
            <div className="flex flex-wrap items-center gap-2">
                <input id="staging-url" type="url" dir="ltr" className="min-h-11 min-w-0 flex-1 rounded-lg border border-slate-300 px-3" placeholder="https://staging.example.com" value={url} onChange={(e) => setUrl(e.target.value)} />
                <button type="button" className="min-h-11 rounded-lg border border-slate-300 px-4 font-medium" disabled={sending} onClick={save}>{t('Save', 'احفظ')}</button>
                {state.staging_url && <a className="min-h-11 rounded-lg bg-emerald-700 px-4 py-2.5 font-medium text-white" href={state.staging_url} target="_blank" rel="noopener noreferrer">{t('Open', 'افتح')}</a>}
            </div>
            <p className="text-slate-500">{t('Empty means the trial copy has no address of its own yet.', 'لو فاضي يبقى نسخة التجربة لسه ماليهاش عنوان.')}</p>
        </div>
    );
}

/** One yes for the project: its group's requests are understood, built and reviewed in order, asking the group when needed. */
function PreApproval({ uuid, state }: { uuid: string; state: ImportState }) {
    const [sending, setSending] = useState(false);
    const save = (on: boolean) => router.post(`/admin/builder/${uuid}/pre-approval`, { intake_pre_approved: on }, { preserveScroll: true, onStart: () => setSending(true), onFinish: () => setSending(false) });

    return (
        <label className="flex min-h-11 items-start gap-2">
            <input type="checkbox" className="mt-1" checked={state.intake_pre_approved} disabled={sending} onChange={(e) => save(e.target.checked)} />
            <span>
                {t('Approve this project\'s group requests in advance', 'موافقة مسبقة على طلبات جروب المشروع')}
                <span className="block text-slate-500">{t('Each request starts by itself, in the order it was made: the engineer understands it, builds it, reviews it and asks the group when something is unclear. Nothing goes live: publishing stays a button only you press.', 'كل طلب بيبدأ لوحده بالترتيب: المهندس يفهمه وينفذه ويراجعه ويسأل في الجروب لو فيه حاجة مش واضحة. ومفيش حاجة بتنزل على الإنتاج: النشر زرار انت بس اللي بتضغطه.')}</span>
            </span>
        </label>
    );
}

/** An import runs on the owner's Claude plan unless a customer is on its chat; the owner can switch it off here. */
function OwnWork({ uuid, state }: { uuid: string; state: ImportState }) {
    const [sending, setSending] = useState(false);
    const save = (own: boolean) => router.post(`/admin/builder/${uuid}/own-work`, { own_work: own }, { preserveScroll: true, onStart: () => setSending(true), onFinish: () => setSending(false) });

    return (
        <label className="flex min-h-11 items-start gap-2">
            <input type="checkbox" className="mt-1" checked={state.own_work && !state.has_customer_account} disabled={sending || state.has_customer_account} onChange={(e) => save(e.target.checked)} />
            <span>
                {t('Use my Claude plan first', 'استخدم اشتراك Claude بتاعي الأول')}
                <span className="block text-slate-500">
                    {state.has_customer_account
                        ? t('A customer account is on this chat, so its builds stay on the API.', 'فيه حساب عميل على الشات ده، فالشغل عليه هيفضل على الـ API.')
                        : t('Only when you are the one asking for changes. The API takes over while the plan limit is reached.', 'بس لو انت اللي بتطلب التعديلات. لما ليميت الاشتراك يخلص بيكمل بالـ API.')}
                </span>
            </span>
        </label>
    );
}

const PRODUCTION: Record<string, [string, string, string]> = {
    requested: ['Waiting for the build PC', 'مستني الجهاز', 'bg-amber-100 text-amber-800'],
    running: ['Publishing now (backup first)', 'بيتنشر دلوقتي (نسخة احتياطية الأول)', 'bg-blue-100 text-blue-800'],
    done: ['Published', 'اتنشر', 'bg-emerald-100 text-emerald-800'],
    failed: ['Failed', 'فشل', 'bg-red-100 text-red-800'],
};

/**
 * Publish to production: the project's main branch (every merged change) goes to the live server, done by the build
 * PC, with a database backup taken first. Typed on purpose; while it runs the page looks again every few seconds.
 */
export function PublishProduction({ uuid, state }: { uuid: string; state: ImportState }) {
    const production = state.production ?? { status: null, note: null, requested_at: null, finished_at: null };
    const busy = production.status === 'requested' || production.status === 'running';
    React.useEffect(() => {
        if (!busy) return;
        const timer = setInterval(() => router.reload({ only: ['import'] }), 5000);
        return () => clearInterval(timer);
    }, [busy]);
    const publish = () => {
        const word = window.prompt(t('This changes the live system the customers use: every change merged into main goes out at once. A database backup is taken first. Type PUBLISH to confirm.', 'ده بيغيّر النظام الحقيقي اللي العملاء شغالين عليه: كل التعديلات اللي اتدمجت في main هتنزل مرة واحدة. بتتاخد نسخة احتياطية من قاعدة البيانات الأول. اكتب PUBLISH للتأكيد.'));
        if (word) router.post(`/admin/builder/${uuid}/production`, { confirm: word }, { preserveScroll: true });
    };

    return (
        <div className="space-y-2 rounded-lg border border-slate-200 p-3">
            <div className="flex flex-wrap items-center justify-between gap-2">
                <span className="font-semibold">{t('Publish to production', 'النشر على الإنتاج')}</span>
                {production.status && <span className={`rounded-full px-2 py-0.5 text-xs font-semibold ${PRODUCTION[production.status][2]}`}>{t(PRODUCTION[production.status][0], PRODUCTION[production.status][1])}</span>}
            </div>
            <p className="text-slate-500">{t('Publishes the main branch (everything merged) to the live server, after a database backup.', 'بينشر فرع main (كل اللي اتدمج) على السيرفر الحقيقي، بعد نسخة احتياطية من قاعدة البيانات.')}</p>
            {production.note && <pre className="max-h-48 overflow-auto whitespace-pre-wrap rounded bg-slate-50 p-2 text-xs wrap-anywhere" dir="auto">{production.note}</pre>}
            <button type="button" onClick={publish} disabled={busy} className="min-h-11 rounded-lg bg-red-700 px-5 font-semibold text-white disabled:opacity-60">{busy ? t('Publishing...', 'بيتنشر...') : t('Publish to production', 'انشر على الإنتاج')}</button>
        </div>
    );
}

/** An imported project: where its changes go, what is waiting, the last pull request, and a button to release now. */
export default function ReleasePanel({ uuid, state }: { uuid: string; state: ImportState }) {
    // one press starts one release: the button waits until the page comes back
    const [sending, setSending] = useState(false);
    // with deploy on, a release reaches the customer's live server like a production publish does
    const release = () => confirmAction(
        state.deploy_enabled ? 'Release now? The changes go to GitHub AND the customer\'s live server.' : 'Release now? The changes go to GitHub for review.',
        state.deploy_enabled ? 'ترفع دلوقتي؟ التعديلات هتروح GitHub وكمان السيرفر الحقيقي بتاع العميل.' : 'ترفع دلوقتي؟ التعديلات هتروح GitHub للمراجعة.',
    ) && router.post(`/admin/builder/${uuid}/release`, {}, { preserveScroll: true, onStart: () => setSending(true), onFinish: () => setSending(false) });

    return (
        <section className="space-y-2 rounded-xl border bg-white p-4 text-sm">
            <h2 className="font-semibold">{t('Imported project', 'مشروع مرفوع')}</h2>
            {state.github_repo && <p dir="ltr"><a className="font-semibold text-blue-700" href={`https://github.com/${state.github_repo}`} target="_blank" rel="noopener">github.com/{state.github_repo}</a></p>}
            <p>{t('Changes go out:', 'التعديلات بتترفع:')} {ruleText(state)}</p>
            <p>{state.deploy_enabled
                ? t('Deploys to the server the way the project does', 'بيرفع على السيرفر بنفس طريقة المشروع')
                : t('GitHub review only, no deploy', 'مراجعة على GitHub بس، من غير رفع على السيرفر')}</p>
            <p>{t(`Changes waiting: ${state.changes_waiting}`, `تعديلات مستنية: ${state.changes_waiting}`)}{state.released_at && <> · {t('last release', 'آخر رفع')} <span dir="ltr">{state.released_at}</span></>}</p>
            <OwnWork uuid={uuid} state={state} />
            <PreApproval uuid={uuid} state={state} />
            <StagingLink uuid={uuid} state={state} />
            <PublishProduction uuid={uuid} state={state} />
            {state.pull_request_url && <p dir="ltr"><a className="font-semibold text-blue-700 wrap-anywhere" href={state.pull_request_url} target="_blank" rel="noopener">{state.pull_request_url}</a></p>}
            {state.can_release && (
                <button type="button" onClick={release} disabled={sending} className="min-h-11 rounded-lg bg-slate-900 px-4 py-2 font-semibold text-white disabled:opacity-60">{sending ? t('Starting...', 'بيبدأ...') : state.changes_waiting > 0 ? t('Release now', 'ارفع دلوقتي') : t('Release again', 'ارفع تاني')}</button>
            )}
        </section>
    );
}
