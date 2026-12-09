import React, { useState } from 'react';
import { Head, useForm, Link, usePage } from '@inertiajs/react';
import { Button } from '@/Components/ui/button';
import { Input } from '@/Components/ui/input';
import { Label } from '@/Components/ui/label';
import { Textarea } from '@/Components/ui/textarea';
import { Switch } from '@/Components/ui/switch';
import { UserSearchCombobox } from '@/Components/Admin/UserSearchCombobox';
import { Select, SelectContent, SelectItem, SelectTrigger, SelectValue } from '@/Components/ui/select';
import { ArrowLeft, Save, Plus, Trash2, Image as ImageIcon, ChevronDown } from 'lucide-react';
import { __ } from '@/lib/i18n';
import { toast } from 'sonner';

interface Category { id: number; name: string }
interface Currency { id: number; currency: string; symbol?: string }
interface Faq { question: string; answer: string }
interface Extra { id?: number; title: string; price: number | string; duration_days: number | string }

interface Package {
    id?: number;
    features?: string[];
    name: string;
    description: string;
    price: number | string;
    currency_id: number | string;
    delivery_days: number | string;
    old_price?: number | string | null;
    revisions?: number | string | null;
}

interface Service {
    id: number;
    seller_id: number;
    title: string;
    tagline?: string;
    description: string;
    auto_reply?: string;
    auto_complete?: boolean;
    tags?: string[];
    requirements?: string[];
    video_url?: string;
    title_translations?: any;
    tagline_translations?: any;
    description_translations?: any;
    auto_reply_translations?: any;
    category_id: number;
    status: string;
    packages: Package[];
    extras?: Extra[];
    faq?: Faq[];
    gallery?: string[];
    is_free?: boolean;
    service_link?: string;
    generate_serials?: boolean;
    allow_random_serial?: boolean;
    validity_days?: number;
    referral_commission_from?: string;
    referral_commission_percentage?: number;
}

interface Props {
    auth: any;
    service: Service | null;
    categories: Category[];
    currencies: Currency[];
    mode: 'admin' | 'seller';
    backUrl: string;
    needsReview?: boolean;
    adminUrl?: string | null;
}

const MAX_PICTURES = 5;
const MAX_PACKAGES = 3;

/** Errors on these fields show on the first card; any other error opens "More options". */
const ESSENTIAL_FIELDS = ['seller_id', 'status', 'title', 'title_translations', 'description', 'description_translations', 'category_id', 'gallery', 'kept_gallery'];
const ESSENTIAL_PACKAGE_FIELDS = ['packages.0.price', 'packages.0.delivery_days', 'packages.0.currency_id'];

function isEssentialError(field: string): boolean {
    return ESSENTIAL_FIELDS.includes(field.split('.')[0]) || ESSENTIAL_PACKAGE_FIELDS.includes(field);
}

/** Older services have only the plain text: show it as the English version. */
function initialTranslations(plain?: string, translations?: any) {
    return { en: translations?.en ?? plain ?? '', ar: translations?.ar ?? '' };
}

function splitList(value: string, separator: string): string[] {
    return value.split(separator).map((item) => item.trim()).filter(Boolean);
}

function picturePath(path: string): string {
    if (path.startsWith('http') || path.startsWith('/')) return path;
    return `/uploads/${path.replace(/^storage\//, '').replace(/^uploads\//, '')}`;
}

const card = 'bg-white p-5 sm:p-6 rounded-2xl border border-slate-200 shadow-sm space-y-4';

/**
 * The service form, one page like a simple shop: name, category, price, delivery time, pictures and
 * description. Everything else sits under a closed "More options". Admins and sellers share it; owner,
 * status, auto complete and referral settings are admin decisions, so sellers do not see them.
 */
export default function ServiceForm({ auth, service, categories, currencies, mode, backUrl, needsReview = false, adminUrl = null }: Props) {
    const isNew = service === null;
    const isAdminMode = mode === 'admin';
    const pageLocale = (usePage().props as any).locale;
    // A saved service keeps its text on the English tab. A new one starts in the language of the page.
    const [locale, setLocale] = useState<'en' | 'ar'>(isNew && pageLocale === 'ar' ? 'ar' : 'en');
    const [moreOpen, setMoreOpen] = useState(false);
    const defaultCurrencyId = currencies[0]?.id ?? 1;
    const emptyPackage = (): Package => ({ name: '', description: '', price: '', currency_id: defaultCurrencyId, delivery_days: '', old_price: '', revisions: 2, features: [] });

    const { data, setData, post, processing, errors, transform } = useForm({
        _method: isNew ? 'post' : 'put',
        full_form: true,
        seller_id: (service?.seller_id ?? auth?.user?.id ?? '') as number | string,
        title: service?.title || '',
        title_translations: initialTranslations(service?.title, service?.title_translations),
        tagline: service?.tagline || '',
        tagline_translations: initialTranslations(service?.tagline, service?.tagline_translations),
        description: service?.description || '',
        description_translations: initialTranslations(service?.description, service?.description_translations),
        auto_reply: service?.auto_reply || '',
        auto_reply_translations: initialTranslations(service?.auto_reply, service?.auto_reply_translations),
        auto_complete: service?.auto_complete || false,
        category_id: service?.category_id ? String(service.category_id) : '',
        status: service?.status || 'active',
        packages: (service?.packages?.length ? service.packages : [emptyPackage()]) as Package[],
        // Extras are not edited here; sending the saved ones back keeps them.
        extras: (service?.extras ?? []) as Extra[],
        faq: service?.faq || [],
        tags: service?.tags || [],
        requirements: service?.requirements || [],
        video_url: service?.video_url || '',
        kept_gallery: service?.gallery || [],
        gallery: [] as File[],
        gallery_order: [] as string[],
        is_free: service?.is_free || false,
        service_link: service?.service_link || '',
        generate_serials: service?.generate_serials || false,
        allow_random_serial: service?.allow_random_serial || false,
        validity_days: service?.validity_days || '',
        referral_commission_from: service?.referral_commission_from || 'fee',
        referral_commission_percentage: service?.referral_commission_percentage || '',
    });

    const save = (e: React.FormEvent) => {
        e.preventDefault();
        // a package left without a name is the basic one
        transform((form) => ({ ...form, packages: form.packages.map((pkg) => ({ ...pkg, name: pkg.name || __('marketplace.form.default_package') })) }));
        const routePrefix = isAdminMode ? 'admin.marketplace' : 'marketplace';
        const url = isNew ? route(`${routePrefix}.services.store`) : route(`${routePrefix}.services.update`, service.id);
        post(url, {
            onError: (found) => {
                toast.error(__('admin.marketplace_fix_errors'));
                if (Object.keys(found).some((field) => !isEssentialError(field))) setMoreOpen(true);
            },
        });
    };

    const updatePackage = (index: number, field: keyof Package, value: any) => {
        setData('packages', data.packages.map((pkg, i) => (i === index ? { ...pkg, [field]: value } : pkg)));
    };

    const writeTranslated = (field: 'title' | 'tagline' | 'description' | 'auto_reply', value: string) => {
        const key = `${field}_translations` as const;
        setData((form) => ({ ...form, [key]: { ...form[key], [locale]: value }, ...(locale === 'en' ? { [field]: value } : {}) }));
    };

    const pageTitle = isNew ? __('admin.marketplace_create_service') : __('general.edit_service');
    const saveLabel = processing ? __('general.saving') : (isNew ? __('marketplace.form.save_new') : __('general.save_changes'));

    return (
        <>
            <Head title={isNew ? pageTitle : __('admin.marketplace_edit_service_title', { title: service.title })} />

            <div className="py-8 bg-slate-50 min-h-screen">
                <form onSubmit={save} className="mx-auto w-full max-w-3xl px-4 sm:px-6 space-y-6">
                    <div className="flex min-w-0 items-center gap-4">
                        <Link href={backUrl} className="p-2 bg-white border border-slate-200 rounded-lg text-slate-500 hover:text-slate-900 shadow-sm" aria-label={__('general.back')} title={__('general.back')}>
                            <ArrowLeft className="w-5 h-5 rtl:rotate-180" />
                        </Link>
                        <div className="min-w-0">
                            <h1 className="text-2xl font-bold text-slate-900">{isNew ? pageTitle : __('admin.marketplace_edit_service_heading', { id: service.id })}</h1>
                            {isNew && <p className="text-sm text-slate-500">{__('marketplace.form.create_hint')}</p>}
                        </div>
                    </div>

                    {needsReview && (
                        <p className="bg-amber-50 border border-amber-200 text-amber-900 rounded-xl p-4 text-sm">{__(isNew ? 'marketplace.service_create_review_hint' : 'marketplace.service_edit_review_hint')}</p>
                    )}
                    {adminUrl && (
                        <Link href={adminUrl} className="inline-block text-sm font-semibold text-[#0071e3] hover:underline">{__('marketplace.service_edit_admin_link')}</Link>
                    )}
                    {Object.keys(errors).length > 0 && (
                        <div role="alert" className="bg-red-50 border border-red-200 text-red-800 rounded-xl p-4 text-sm">
                            <p className="font-semibold">{__('admin.marketplace_fix_errors')}</p>
                            <ul className="mt-1 list-disc ps-5">
                                {Object.entries(errors).map(([field, message]) => <li key={field}>{message as string}</li>)}
                            </ul>
                        </div>
                    )}

                    {isAdminMode && <OwnerCard data={data} setData={setData} />}

                    <section className={card}>
                        <h2 className="text-lg font-semibold text-slate-900">{__('marketplace.form.essentials')}</h2>
                        <Field id="title" label={__('marketplace.form.title')} required>
                            <Input id="title" value={data.title_translations[locale] || ''} onChange={(e) => writeTranslated('title', e.target.value)} dir={locale === 'ar' ? 'rtl' : 'ltr'} />
                        </Field>
                        <Field id="category_id" label={__('marketplace.form.category')} required>
                            <Select items={Object.fromEntries(categories.map((c) => [String(c.id), c.name]))} value={data.category_id} onValueChange={(val) => setData('category_id', val || '')}>
                                <SelectTrigger id="category_id" className="w-full"><SelectValue placeholder={__('general.select_category')} /></SelectTrigger>
                                <SelectContent>
                                    {categories.map((c) => <SelectItem key={c.id} value={String(c.id)}>{c.name}</SelectItem>)}
                                </SelectContent>
                            </Select>
                        </Field>
                        <PriceFields pkg={data.packages[0]} currencies={currencies} onChange={(field, value) => updatePackage(0, field, value)} />
                        <Pictures data={data} setData={setData} />
                        <Field id="description" label={__('marketplace.form.description')} required>
                            <Textarea id="description" value={data.description_translations[locale] || ''} onChange={(e) => writeTranslated('description', e.target.value)} rows={6} dir={locale === 'ar' ? 'rtl' : 'ltr'} />
                        </Field>
                    </section>

                    <details open={moreOpen} onToggle={(e) => setMoreOpen((e.target as HTMLDetailsElement).open)} className="group bg-white rounded-2xl border border-slate-200 shadow-sm">
                        <summary className="flex min-h-14 cursor-pointer list-none items-center justify-between gap-3 p-5 sm:p-6">
                            <span>
                                <span className="block text-lg font-semibold text-slate-900">{__('marketplace.form.more')}</span>
                                <span className="block text-sm text-slate-500">{__('marketplace.form.more_hint')}</span>
                            </span>
                            <ChevronDown className="h-5 w-5 shrink-0 text-slate-400 transition-transform group-open:rotate-180" aria-hidden="true" />
                        </summary>
                        <div className="space-y-6 border-t border-slate-100 p-5 sm:p-6">
                            <LanguageAndTagline locale={locale} setLocale={setLocale} data={data} writeTranslated={writeTranslated} />
                            <Packages packages={data.packages} currencies={currencies} updatePackage={updatePackage} setPackages={(packages) => setData('packages', packages)} emptyPackage={emptyPackage} />
                            <FaqEditor faq={data.faq} setFaq={(faq) => setData('faq', faq)} />
                            <SearchAndMedia data={data} setData={setData} />
                            <AfterOrder data={data} setData={setData} locale={locale} writeTranslated={writeTranslated} isAdminMode={isAdminMode} />
                        </div>
                    </details>

                    <div className="flex justify-end">
                        <Button type="submit" disabled={processing} className="min-h-11 gap-2 px-6">
                            <Save className="w-4 h-4" /> {saveLabel}
                        </Button>
                    </div>
                </form>
            </div>
        </>
    );
}

function Field({ id, label, required = false, hint, children }: { id?: string; label: string; required?: boolean; hint?: string; children: React.ReactNode }) {
    return (
        <div className="space-y-2">
            <Label htmlFor={id}>{label}{required && <span className="text-red-500"> *</span>}</Label>
            {children}
            {hint && <p className="text-xs text-slate-500">{hint}</p>}
        </div>
    );
}

function OwnerCard({ data, setData }: { data: any; setData: any }) {
    return (
        <section className={`${card} grid grid-cols-1 md:grid-cols-2 gap-4 space-y-0`}>
            <Field label={__('admin.marketplace_owner')} required hint={__('admin.marketplace_owner_hint')}>
                <UserSearchCombobox value={data.seller_id} onChange={(value) => setData('seller_id', value ?? '')} />
            </Field>
            <Field label={__('admin.marketplace_service_status')} required>
                <Select items={{ active: __('admin.active'), draft: __('admin.pending'), suspended: __('admin.suspended'), rejected: __('admin.rejected') }} value={data.status} onValueChange={(val) => setData('status', val || 'draft')}>
                    <SelectTrigger className="w-full"><SelectValue /></SelectTrigger>
                    <SelectContent>
                        <SelectItem value="active">{__('admin.active')}</SelectItem>
                        <SelectItem value="draft">{__('admin.pending')}</SelectItem>
                        <SelectItem value="suspended">{__('admin.suspended')}</SelectItem>
                        <SelectItem value="rejected">{__('admin.rejected')}</SelectItem>
                    </SelectContent>
                </Select>
            </Field>
        </section>
    );
}

/** Price, currency and delivery days of one package. */
function PriceFields({ pkg, currencies, onChange, idPrefix = 'package-0' }: { pkg: Package; currencies: Currency[]; onChange: (field: keyof Package, value: any) => void; idPrefix?: string }) {
    return (
        <div className="grid grid-cols-2 sm:grid-cols-3 gap-4">
            <Field id={`${idPrefix}-price`} label={__('marketplace.form.price')} required>
                <Input id={`${idPrefix}-price`} type="number" inputMode="decimal" min="1" value={pkg.price} onChange={(e) => onChange('price', e.target.value)} />
            </Field>
            {currencies.length > 1 && (
                <Field id={`${idPrefix}-currency`} label={__('marketplace.form.currency')}>
                    <Select items={Object.fromEntries(currencies.map((c) => [String(c.id), c.currency]))} value={String(pkg.currency_id ?? currencies[0]?.id)} onValueChange={(val) => onChange('currency_id', val)}>
                        <SelectTrigger id={`${idPrefix}-currency`} className="w-full"><SelectValue /></SelectTrigger>
                        <SelectContent>
                            {currencies.map((c) => <SelectItem key={c.id} value={String(c.id)}>{c.currency}</SelectItem>)}
                        </SelectContent>
                    </Select>
                </Field>
            )}
            <Field id={`${idPrefix}-days`} label={__('marketplace.form.delivery_days')} required>
                <Input id={`${idPrefix}-days`} type="number" inputMode="numeric" min="1" value={pkg.delivery_days} onChange={(e) => onChange('delivery_days', e.target.value)} />
            </Field>
        </div>
    );
}

function Pictures({ data, setData }: { data: any; setData: any }) {
    const count = data.kept_gallery.length + data.gallery.length;
    const addPictures = (e: React.ChangeEvent<HTMLInputElement>) => {
        const files = Array.from(e.target.files ?? []);
        if (count + files.length > MAX_PICTURES) {
            toast.error(__('general.max_5_images_allowed'));
            return;
        }
        setData('gallery', [...data.gallery, ...files]);
    };
    const removeButton = (onClick: () => void) => (
        <button type="button" onClick={onClick} aria-label={__('admin.marketplace_remove_image')} title={__('admin.marketplace_remove_image')} className="absolute top-1 end-1 flex h-9 w-9 items-center justify-center rounded-lg bg-white text-red-500 shadow">
            <Trash2 className="w-4 h-4" />
        </button>
    );

    return (
        <Field label={__('marketplace.form.pictures')} hint={__('marketplace.form.pictures_hint')}>
            <div className="grid grid-cols-2 sm:grid-cols-3 gap-3">
                {data.kept_gallery.map((path: string) => (
                    <div key={path} className="relative aspect-video overflow-hidden rounded-xl border border-slate-200 bg-slate-100">
                        <img src={picturePath(path)} alt="" className="h-full w-full object-cover" />
                        {removeButton(() => setData('kept_gallery', data.kept_gallery.filter((p: string) => p !== path)))}
                    </div>
                ))}
                {data.gallery.map((file: File, index: number) => (
                    <div key={`new-${index}`} className="relative aspect-video overflow-hidden rounded-xl border border-slate-200 bg-slate-100">
                        <img src={URL.createObjectURL(file)} alt="" className="h-full w-full object-cover" />
                        {removeButton(() => setData('gallery', data.gallery.filter((_: File, i: number) => i !== index)))}
                    </div>
                ))}
                {count < MAX_PICTURES && (
                    <label className="flex aspect-video cursor-pointer flex-col items-center justify-center rounded-xl border-2 border-dashed border-slate-200 bg-slate-50 text-slate-500 hover:bg-slate-100">
                        <ImageIcon className="mb-1 h-6 w-6" aria-hidden="true" />
                        <span className="text-xs">{__('marketplace.form.add_picture')}</span>
                        <input type="file" multiple accept="image/*" className="sr-only" onChange={addPictures} />
                    </label>
                )}
            </div>
        </Field>
    );
}

function LanguageAndTagline({ locale, setLocale, data, writeTranslated }: { locale: 'en' | 'ar'; setLocale: (l: 'en' | 'ar') => void; data: any; writeTranslated: (field: any, value: string) => void }) {
    return (
        <div className="space-y-4">
            <Field label={__('marketplace.form.language')} hint={__('marketplace.form.language_hint')}>
                <div className="flex gap-2">
                    <Button type="button" variant={locale === 'ar' ? 'default' : 'outline'} onClick={() => setLocale('ar')} aria-pressed={locale === 'ar'}>{__('general.arabic')}</Button>
                    <Button type="button" variant={locale === 'en' ? 'default' : 'outline'} onClick={() => setLocale('en')} aria-pressed={locale === 'en'}>{__('general.english')}</Button>
                </div>
            </Field>
            <Field id="tagline" label={__('marketplace.form.tagline')}>
                <Input id="tagline" value={data.tagline_translations[locale] || ''} onChange={(e) => writeTranslated('tagline', e.target.value)} dir={locale === 'ar' ? 'rtl' : 'ltr'} />
            </Field>
        </div>
    );
}

function Packages({ packages, currencies, updatePackage, setPackages, emptyPackage }: { packages: Package[]; currencies: Currency[]; updatePackage: (i: number, f: keyof Package, v: any) => void; setPackages: (p: Package[]) => void; emptyPackage: () => Package }) {
    return (
        <div className="space-y-3">
            <div className="flex flex-wrap items-center justify-between gap-2">
                <h3 className="font-semibold text-slate-900">{__('marketplace.form.packages')}</h3>
                {packages.length < MAX_PACKAGES && (
                    <Button type="button" variant="outline" onClick={() => setPackages([...packages, emptyPackage()])} className="gap-1">
                        <Plus className="w-4 h-4" />{__('general.add_package')}
                    </Button>
                )}
            </div>
            <p className="text-xs text-slate-500">{__('marketplace.form.packages_hint')}</p>
            {packages.map((pkg, index) => (
                <div key={pkg.id ?? `new-${index}`} className="space-y-3 rounded-xl border border-slate-200 bg-slate-50 p-4">
                    <div className="flex items-end gap-2">
                        <div className="flex-1">
                            <Field id={`package-${index}-name`} label={__('marketplace.form.package_name')}>
                                <Input id={`package-${index}-name`} value={pkg.name} placeholder={__('marketplace.form.default_package')} onChange={(e) => updatePackage(index, 'name', e.target.value)} />
                            </Field>
                        </div>
                        {packages.length > 1 && (
                            <Button type="button" variant="outline" onClick={() => setPackages(packages.filter((_, i) => i !== index))} aria-label={__('general.remove_package')} title={__('general.remove_package')} className="h-10 w-10 p-0 text-red-500">
                                <Trash2 className="w-4 h-4" />
                            </Button>
                        )}
                    </div>
                    {index > 0 && <PriceFields pkg={pkg} currencies={currencies} idPrefix={`package-${index}`} onChange={(field, value) => updatePackage(index, field, value)} />}
                    <Field id={`package-${index}-description`} label={__('marketplace.form.package_description')}>
                        <Textarea id={`package-${index}-description`} value={pkg.description} onChange={(e) => updatePackage(index, 'description', e.target.value)} rows={2} />
                    </Field>
                    <Field id={`package-${index}-features`} label={__('admin.marketplace_package_features')} hint={__('admin.marketplace_package_features_hint')}>
                        <Textarea id={`package-${index}-features`} defaultValue={(pkg.features ?? []).join('\n')} onChange={(e) => updatePackage(index, 'features', splitList(e.target.value, '\n'))} rows={3} />
                    </Field>
                </div>
            ))}
        </div>
    );
}

function FaqEditor({ faq, setFaq }: { faq: Faq[]; setFaq: (f: Faq[]) => void }) {
    const update = (index: number, field: keyof Faq, value: string) => setFaq(faq.map((item, i) => (i === index ? { ...item, [field]: value } : item)));

    return (
        <div className="space-y-3">
            <div className="flex flex-wrap items-center justify-between gap-2">
                <h3 className="font-semibold text-slate-900">{__('general.frequently_asked_questions')}</h3>
                <Button type="button" variant="outline" onClick={() => setFaq([...faq, { question: '', answer: '' }])} className="gap-1">
                    <Plus className="w-4 h-4" />{__('general.add_faq')}
                </Button>
            </div>
            {faq.map((item, index) => (
                <div key={index} className="space-y-3 rounded-xl border border-slate-200 bg-slate-50 p-4">
                    <div className="flex items-end gap-2">
                        <div className="flex-1">
                            <Field id={`faq-${index}-q`} label={__('general.question')}>
                                <Input id={`faq-${index}-q`} value={item.question} onChange={(e) => update(index, 'question', e.target.value)} />
                            </Field>
                        </div>
                        <Button type="button" variant="outline" onClick={() => setFaq(faq.filter((_, i) => i !== index))} aria-label={__('admin.marketplace_remove_faq')} title={__('admin.marketplace_remove_faq')} className="h-10 w-10 p-0 text-red-500">
                            <Trash2 className="w-4 h-4" />
                        </Button>
                    </div>
                    <Field id={`faq-${index}-a`} label={__('general.answer')}>
                        <Textarea id={`faq-${index}-a`} value={item.answer} onChange={(e) => update(index, 'answer', e.target.value)} rows={2} />
                    </Field>
                </div>
            ))}
        </div>
    );
}

function SearchAndMedia({ data, setData }: { data: any; setData: any }) {
    return (
        <div className="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <Field id="tags" label={__('admin.marketplace_tags')} hint={__('admin.marketplace_tags_hint')}>
                <Input id="tags" defaultValue={data.tags.join(', ')} onChange={(e) => setData('tags', splitList(e.target.value, ','))} />
            </Field>
            <Field id="video_url" label={__('admin.marketplace_video_url')}>
                <Input id="video_url" dir="ltr" value={data.video_url} onChange={(e) => setData('video_url', e.target.value)} placeholder="https://..." />
            </Field>
        </div>
    );
}

/** What happens after an order: the auto reply, what the buyer must send, serials, a free service and a link. */
function AfterOrder({ data, setData, locale, writeTranslated, isAdminMode }: { data: any; setData: any; locale: 'en' | 'ar'; writeTranslated: (field: any, value: string) => void; isAdminMode: boolean }) {
    const toggle = (id: string, label: string, field: string) => (
        <div className="flex min-h-11 items-center justify-between gap-4">
            <Label htmlFor={id} className="cursor-pointer">{label}</Label>
            <Switch id={id} checked={data[field]} onCheckedChange={(checked) => setData(field, checked)} />
        </div>
    );

    return (
        <div className="space-y-4">
            <Field id="auto_reply" label={__('general.auto_reply_message')} hint={__('admin.marketplace_auto_reply_hint')}>
                <Textarea id="auto_reply" value={data.auto_reply_translations[locale] || ''} onChange={(e) => writeTranslated('auto_reply', e.target.value)} rows={3} dir={locale === 'ar' ? 'rtl' : 'ltr'} />
            </Field>
            <Field id="requirements" label={__('admin.marketplace_requirements')} hint={__('admin.marketplace_requirements_hint')}>
                <Textarea id="requirements" defaultValue={data.requirements.join('\n')} onChange={(e) => setData('requirements', splitList(e.target.value, '\n'))} rows={3} />
            </Field>
            {isAdminMode && toggle('auto_complete', __('admin.marketplace_auto_complete'), 'auto_complete')}
            {toggle('generate_serials', __('general.generate_serials'), 'generate_serials')}
            {data.generate_serials && (
                <div className="space-y-4 border-s-2 border-slate-100 ps-4">
                    {toggle('allow_random_serial', __('general.allow_random_serial'), 'allow_random_serial')}
                    <Field id="validity_days" label={__('general.validity_days')}>
                        <Input id="validity_days" type="number" value={data.validity_days} onChange={(e) => setData('validity_days', e.target.value)} />
                    </Field>
                </div>
            )}
            {toggle('is_free', __('general.is_free_service'), 'is_free')}
            <Field id="service_link" label={__('general.service_link')}>
                <Input id="service_link" dir="ltr" value={data.service_link} onChange={(e) => setData('service_link', e.target.value)} placeholder="https://..." />
            </Field>
            {isAdminMode && <ReferralFields data={data} setData={setData} />}
        </div>
    );
}

function ReferralFields({ data, setData }: { data: any; setData: any }) {
    return (
        <Field label={__('general.referral_commission')}>
            <div className="flex gap-3">
                <Select items={{ fee: __('general.from_fee'), seller: __('general.from_seller') }} value={data.referral_commission_from} onValueChange={(val) => setData('referral_commission_from', val || '')}>
                    <SelectTrigger className="w-[140px]"><SelectValue /></SelectTrigger>
                    <SelectContent>
                        <SelectItem value="fee">{__('general.from_fee')}</SelectItem>
                        <SelectItem value="seller">{__('general.from_seller')}</SelectItem>
                    </SelectContent>
                </Select>
                <div className="relative flex-1">
                    <Input type="number" value={data.referral_commission_percentage} onChange={(e) => setData('referral_commission_percentage', e.target.value)} placeholder="%" className="pe-8" aria-label={__('general.referral_commission')} />
                    <span className="absolute end-3 top-1/2 -translate-y-1/2 text-slate-500" aria-hidden="true">%</span>
                </div>
            </div>
        </Field>
    );
}
