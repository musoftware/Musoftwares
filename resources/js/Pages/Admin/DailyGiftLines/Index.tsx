import React, { useState } from 'react';
import { Head, router } from '@inertiajs/react';
import AdminSidebarLayout from '@/Layouts/AdminSidebarLayout';
import { Button } from '@/Components/ui/button';
import { Textarea } from '@/Components/ui/textarea';
import { Label } from '@/Components/ui/label';
import { Switch } from '@/Components/ui/switch';
import { ConfirmModal } from '@/Components/ui/ConfirmModal';
import { Lightbulb, Pencil, Smile, Trash2 } from 'lucide-react';
import { t } from '@/Components/Admin/SoftwareStore/t';

type Kind = 'tip' | 'joke';

interface Line {
    id: number;
    kind: Kind;
    text_ar: string;
    text_en: string | null;
    is_active: boolean;
}

const KINDS: Record<Kind, { label: [string, string]; icon: typeof Lightbulb }> = {
    tip: { label: ['Tip', 'نصيحة'], icon: Lightbulb },
    joke: { label: ['Joke', 'نكتة'], icon: Smile },
};

const EMPTY = { kind: 'tip' as Kind, text_ar: '', text_en: '', is_active: true };

/** The tips and jokes the app shows with the daily gift: one a day per person, a joke one day in three. */
export default function DailyGiftLines({ lines }: { lines: Line[] }) {
    const [form, setForm] = useState(EMPTY);
    const [editing, setEditing] = useState<number | null>(null);
    const [deleting, setDeleting] = useState<Line | null>(null);
    const [errors, setErrors] = useState<Record<string, string>>({});

    const save = () => {
        const done = { preserveScroll: true, onSuccess: () => (setForm(EMPTY), setEditing(null), setErrors({})), onError: setErrors };
        if (editing) router.put(`/admin/daily-gift-lines/${editing}`, form, done);
        else router.post('/admin/daily-gift-lines', form, done);
    };

    const edit = (line: Line) => {
        setEditing(line.id);
        setForm({ kind: line.kind, text_ar: line.text_ar, text_en: line.text_en ?? '', is_active: line.is_active });
        window.scrollTo({ top: 0, behavior: 'smooth' });
    };

    const toggle = (line: Line) => router.put(`/admin/daily-gift-lines/${line.id}`, { ...line, text_en: line.text_en ?? '', is_active: !line.is_active }, { preserveScroll: true });

    const title = t('Daily gift lines', 'جمل هدية اليوم');
    return (
        <AdminSidebarLayout title={title} header={title}>
            <Head title={title} />
            <div className="max-w-4xl space-y-6">
                <p className="text-sm text-muted-foreground">
                    {t(
                        'The app shows one line with each daily gift: the same all day for a person, another one the next day. A joke one day in three, a tip on the others.',
                        'التطبيق بيعرض جملة واحدة مع كل هدية: نفس الجملة طول اليوم للشخص، وجملة تانية تاني يوم. نكتة يوم من كل تلات أيام، ونصيحة في الباقي.',
                    )}
                </p>
                <LineForm form={form} setForm={setForm} errors={errors} editing={editing !== null} onSave={save} onCancel={() => (setEditing(null), setForm(EMPTY))} />
                {(['tip', 'joke'] as Kind[]).map((kind) => (
                    <LineList key={kind} kind={kind} lines={lines.filter((l) => l.kind === kind)} onEdit={edit} onToggle={toggle} onDelete={setDeleting} />
                ))}
            </div>
            <ConfirmModal
                isOpen={deleting !== null}
                title={t('Delete this line?', 'تمسح الجملة دي؟')}
                description={deleting?.text_ar}
                variant="danger"
                onConfirm={() => deleting && router.delete(`/admin/daily-gift-lines/${deleting.id}`, { preserveScroll: true, onFinish: () => setDeleting(null) })}
                onCancel={() => setDeleting(null)}
            />
        </AdminSidebarLayout>
    );
}

function LineForm({ form, setForm, errors, editing, onSave, onCancel }: {
    form: typeof EMPTY; setForm: (f: typeof EMPTY) => void; errors: Record<string, string>; editing: boolean; onSave: () => void; onCancel: () => void;
}) {
    return (
        <div className="rounded-md border p-4 space-y-4">
            <h3 className="font-semibold">{editing ? t('Edit line', 'عدّل الجملة') : t('Add a line', 'ضيف جملة')}</h3>
            <div className="flex flex-wrap gap-2">
                {(Object.keys(KINDS) as Kind[]).map((kind) => (
                    <Button key={kind} type="button" variant={form.kind === kind ? 'default' : 'outline'} size="sm" onClick={() => setForm({ ...form, kind })}>
                        {t(...KINDS[kind].label)}
                    </Button>
                ))}
            </div>
            <div className="space-y-1">
                <Label htmlFor="text_ar">{t('Arabic text', 'النص بالعربي')}</Label>
                <Textarea id="text_ar" dir="rtl" rows={2} value={form.text_ar} onChange={(e) => setForm({ ...form, text_ar: e.target.value })} />
                {errors.text_ar && <p className="text-sm text-red-600">{errors.text_ar}</p>}
            </div>
            <div className="space-y-1">
                <Label htmlFor="text_en">{t('English text (optional)', 'النص بالإنجليزي (اختياري)')}</Label>
                <Textarea id="text_en" dir="ltr" rows={2} value={form.text_en} onChange={(e) => setForm({ ...form, text_en: e.target.value })} />
            </div>
            <div className="flex flex-wrap items-center gap-2">
                <Button type="button" onClick={onSave} disabled={!form.text_ar.trim()}>{t('Save', 'احفظ')}</Button>
                {editing && <Button type="button" variant="ghost" onClick={onCancel}>{t('Cancel', 'إلغاء')}</Button>}
            </div>
        </div>
    );
}

function LineList({ kind, lines, onEdit, onToggle, onDelete }: {
    kind: Kind; lines: Line[]; onEdit: (l: Line) => void; onToggle: (l: Line) => void; onDelete: (l: Line) => void;
}) {
    const Icon = KINDS[kind].icon;
    return (
        <section className="space-y-2">
            <h3 className="flex items-center gap-2 font-semibold">
                <Icon className="h-4 w-4" /> {kind === 'tip' ? t('Tips', 'النصايح') : t('Jokes', 'النكت')}
                <span className="text-sm font-normal text-muted-foreground">({lines.filter((l) => l.is_active).length} / {lines.length})</span>
            </h3>
            {lines.length === 0 && <p className="text-sm text-muted-foreground">{t('None yet.', 'لسه مفيش.')}</p>}
            <ul className="divide-y rounded-md border">
                {lines.map((line) => (
                    <li key={line.id} className={`flex flex-wrap items-start gap-3 p-3 ${line.is_active ? '' : 'opacity-50'}`}>
                        <div className="min-w-0 flex-1 basis-60 space-y-1">
                            <p dir="rtl" className="break-words">{line.text_ar}</p>
                            {line.text_en && <p dir="ltr" className="break-words text-sm text-muted-foreground">{line.text_en}</p>}
                        </div>
                        <div className="flex items-center gap-1">
                            <Switch checked={line.is_active} onCheckedChange={() => onToggle(line)} aria-label={t('Shown in the app', 'بتظهر في التطبيق')} />
                            <Button type="button" variant="ghost" size="icon" onClick={() => onEdit(line)} aria-label={t('Edit', 'عدّل')}><Pencil className="h-4 w-4" /></Button>
                            <Button type="button" variant="ghost" size="icon" onClick={() => onDelete(line)} aria-label={t('Delete', 'امسح')}><Trash2 className="h-4 w-4" /></Button>
                        </div>
                    </li>
                ))}
            </ul>
        </section>
    );
}
