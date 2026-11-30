import React from 'react';
import AdminSidebarLayout from '@/Layouts/AdminSidebarLayout';
import { Head, Link, useForm } from '@inertiajs/react';
import { Button } from '@/Components/ui/button';
import { Input } from '@/Components/ui/input';
import { Label } from '@/Components/ui/label';
import { Textarea } from '@/Components/ui/textarea';
import { ArrowLeft, Upload, Smartphone } from 'lucide-react';
import { __ } from '@/lib/i18n';

interface ApkData {
    id: number;
    name: string;
    package_name: string | null;
    version_name: string;
    version_code: number;
    category: string | null;
    summary: string | null;
    description: string | null;
    changelog: string | null;
    icon_url: string | null;
    apk_filename: string;
    is_published: boolean;
    is_featured: boolean;
    sort_order: number;
}

export default function Form({ apk }: { apk: ApkData | null }) {
    const isEdit = apk !== null;

    const { data, setData, post, processing, progress, errors } = useForm<{
        _method?: string;
        name: string;
        package_name: string;
        version_name: string;
        version_code: string | number;
        category: string;
        summary: string;
        description: string;
        changelog: string;
        sort_order: string | number;
        is_published: boolean;
        is_featured: boolean;
        icon: File | null;
        apk_file: File | null;
    }>({
        ...(isEdit ? { _method: 'PUT' } : {}),
        name: apk?.name ?? '',
        package_name: apk?.package_name ?? '',
        version_name: apk?.version_name ?? '1.0.0',
        version_code: apk?.version_code ?? 1,
        category: apk?.category ?? '',
        summary: apk?.summary ?? '',
        description: apk?.description ?? '',
        changelog: apk?.changelog ?? '',
        sort_order: apk?.sort_order ?? 0,
        is_published: apk?.is_published ?? true,
        is_featured: apk?.is_featured ?? false,
        icon: null,
        apk_file: null,
    });

    const submit = (e: React.FormEvent) => {
        e.preventDefault();
        const url = isEdit ? route('admin.apk-gallery.update', apk.id) : route('admin.apk-gallery.store');
        post(url, { forceFormData: true });
    };

    return (
        <AdminSidebarLayout
            header={isEdit ? __('apk_gallery.edit_apk') : __('apk_gallery.add_apk')}
            actions={
                <Link href={route('admin.apk-gallery.index')}>
                    <Button variant="outline">
                        <ArrowLeft className="w-4 h-4 me-2" />
                        {__('general.back')}
                    </Button>
                </Link>
            }
        >
            <Head title={isEdit ? __('apk_gallery.edit_apk') : __('apk_gallery.add_apk')} />

            <form onSubmit={submit} className="max-w-3xl bg-white rounded-xl shadow-sm border border-slate-200 p-6 space-y-6">
                <div className="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div className="space-y-1.5">
                        <Label htmlFor="name">{__('apk_gallery.name')} *</Label>
                        <Input id="name" value={data.name} onChange={(e) => setData('name', e.target.value)} required />
                        {errors.name && <p className="text-xs text-red-600">{errors.name}</p>}
                    </div>

                    <div className="space-y-1.5">
                        <Label htmlFor="category">{__('apk_gallery.category')}</Label>
                        <Input
                            id="category"
                            value={data.category}
                            onChange={(e) => setData('category', e.target.value)}
                            placeholder="POS, Business, Tools..."
                        />
                        {errors.category && <p className="text-xs text-red-600">{errors.category}</p>}
                    </div>
                </div>

                <div className="grid grid-cols-1 md:grid-cols-3 gap-4">
                    <div className="space-y-1.5 md:col-span-1">
                        <Label htmlFor="version_name">{__('apk_gallery.version_name')} *</Label>
                        <Input
                            id="version_name"
                            value={data.version_name}
                            onChange={(e) => setData('version_name', e.target.value)}
                            placeholder="1.0.0"
                            required
                        />
                        {errors.version_name && <p className="text-xs text-red-600">{errors.version_name}</p>}
                    </div>

                    <div className="space-y-1.5">
                        <Label htmlFor="version_code">{__('apk_gallery.version_code')} *</Label>
                        <Input
                            id="version_code"
                            type="number"
                            min={1}
                            value={data.version_code}
                            onChange={(e) => setData('version_code', e.target.value)}
                            required
                        />
                        {errors.version_code && <p className="text-xs text-red-600">{errors.version_code}</p>}
                    </div>

                    <div className="space-y-1.5">
                        <Label htmlFor="sort_order">{__('apk_gallery.sort_order')}</Label>
                        <Input
                            id="sort_order"
                            type="number"
                            value={data.sort_order}
                            onChange={(e) => setData('sort_order', e.target.value)}
                        />
                        {errors.sort_order && <p className="text-xs text-red-600">{errors.sort_order}</p>}
                    </div>
                </div>

                <div className="space-y-1.5">
                    <Label htmlFor="package_name">{__('apk_gallery.package_name')}</Label>
                    <Input
                        id="package_name"
                        value={data.package_name}
                        onChange={(e) => setData('package_name', e.target.value)}
                        placeholder="com.musoftwares.example"
                        className="font-mono"
                    />
                    <p className="text-xs text-slate-500">{__('apk_gallery.package_name_hint')}</p>
                    {errors.package_name && <p className="text-xs text-red-600">{errors.package_name}</p>}
                </div>

                <div className="space-y-1.5">
                    <Label htmlFor="summary">{__('apk_gallery.summary')}</Label>
                    <Input id="summary" value={data.summary} onChange={(e) => setData('summary', e.target.value)} maxLength={255} />
                    {errors.summary && <p className="text-xs text-red-600">{errors.summary}</p>}
                </div>

                <div className="space-y-1.5">
                    <Label htmlFor="description">{__('apk_gallery.description')}</Label>
                    <Textarea
                        id="description"
                        rows={4}
                        value={data.description}
                        onChange={(e) => setData('description', e.target.value)}
                    />
                    {errors.description && <p className="text-xs text-red-600">{errors.description}</p>}
                </div>

                <div className="space-y-1.5">
                    <Label htmlFor="changelog">{__('apk_gallery.changelog')}</Label>
                    <Textarea
                        id="changelog"
                        rows={3}
                        value={data.changelog}
                        onChange={(e) => setData('changelog', e.target.value)}
                    />
                    {errors.changelog && <p className="text-xs text-red-600">{errors.changelog}</p>}
                </div>

                <div className="grid grid-cols-1 md:grid-cols-2 gap-6 pt-2 border-t border-slate-100">
                    <div className="space-y-2">
                        <Label htmlFor="icon">{__('apk_gallery.icon')}</Label>
                        {apk?.icon_url && (
                            <div className="flex items-center gap-3">
                                <img
                                    src={apk.icon_url}
                                    alt={apk.name}
                                    className="w-12 h-12 rounded-xl object-cover border border-slate-200"
                                />
                            </div>
                        )}
                        <Input
                            id="icon"
                            type="file"
                            accept="image/png,image/jpeg,image/webp"
                            onChange={(e) => setData('icon', e.target.files?.[0] ?? null)}
                        />
                        {errors.icon && <p className="text-xs text-red-600">{errors.icon}</p>}
                    </div>

                    <div className="space-y-2">
                        <Label htmlFor="apk_file">
                            {__('apk_gallery.apk_file')} {!isEdit && '*'}
                        </Label>
                        {isEdit && (
                            <div className="flex items-center gap-2 text-xs text-slate-600">
                                <Smartphone className="w-4 h-4 text-slate-400" />
                                <span className="font-mono truncate">{apk.apk_filename}</span>
                            </div>
                        )}
                        <Input
                            id="apk_file"
                            type="file"
                            accept=".apk,application/vnd.android.package-archive"
                            required={!isEdit}
                            onChange={(e) => setData('apk_file', e.target.files?.[0] ?? null)}
                        />
                        {isEdit && <p className="text-xs text-slate-500">{__('apk_gallery.apk_file_replace_hint')}</p>}
                        {errors.apk_file && <p className="text-xs text-red-600">{errors.apk_file}</p>}
                    </div>
                </div>

                <div className="flex flex-wrap items-center gap-6 pt-2 border-t border-slate-100">
                    <label className="inline-flex items-center gap-2 text-sm text-slate-700 cursor-pointer">
                        <input
                            type="checkbox"
                            checked={data.is_published}
                            onChange={(e) => setData('is_published', e.target.checked)}
                            className="rounded border-slate-300"
                        />
                        {__('apk_gallery.published')}
                    </label>

                    <label className="inline-flex items-center gap-2 text-sm text-slate-700 cursor-pointer">
                        <input
                            type="checkbox"
                            checked={data.is_featured}
                            onChange={(e) => setData('is_featured', e.target.checked)}
                            className="rounded border-slate-300"
                        />
                        {__('apk_gallery.featured')}
                    </label>
                </div>

                {progress && (
                    <div className="space-y-1">
                        <div className="h-2 w-full bg-slate-100 rounded-full overflow-hidden">
                            <div
                                className="h-full bg-blue-600 transition-all duration-150"
                                style={{ width: `${progress.percentage}%` }}
                            />
                        </div>
                        <p className="text-xs text-slate-500">{progress.percentage}%</p>
                    </div>
                )}

                <div className="flex items-center justify-end gap-3 pt-2">
                    <Link href={route('admin.apk-gallery.index')}>
                        <Button type="button" variant="outline">
                            {__('general.cancel')}
                        </Button>
                    </Link>
                    <Button type="submit" disabled={processing}>
                        <Upload className="w-4 h-4 me-2" />
                        {isEdit ? __('general.save') : __('apk_gallery.add_apk')}
                    </Button>
                </div>
            </form>
        </AdminSidebarLayout>
    );
}
