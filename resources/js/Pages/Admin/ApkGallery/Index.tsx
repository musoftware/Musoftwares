import React, { useState } from 'react';
import AdminSidebarLayout from '@/Layouts/AdminSidebarLayout';
import { Head, Link, router } from '@inertiajs/react';
import { Button } from '@/Components/ui/button';
import { Input } from '@/Components/ui/input';
import { Table, TableBody, TableCell, TableHead, TableHeader, TableRow } from '@/Components/ui/table';
import { Plus, Edit, Trash2, Smartphone, Search, Download, Star, Users } from 'lucide-react';
import { __ } from '@/lib/i18n';
import type { AccessSettings } from '@/Components/Admin/ApkAccessCard';

interface ApkItem {
    id: number;
    name: string;
    slug: string;
    package_name: string | null;
    version_name: string;
    version_code: number;
    category: string | null;
    summary: string | null;
    icon_url: string | null;
    apk_filename: string;
    apk_size: number;
    downloads_count: number;
    /** Phones that opened the app; null when the APK is not one of our licensed phone apps. */
    phones_count: number | null;
    /** How people may use the app; null when it is not one of our licensed phone apps. */
    access: AccessSettings | null;
    is_published: boolean;
    is_featured: boolean;
    sort_order: number;
}

interface PaginatedApks {
    data: ApkItem[];
    links: { url: string | null; label: string; active: boolean }[];
}

function formatBytes(bytes: number): string {
    if (!bytes || bytes <= 0) return '0 MB';
    const mb = bytes / (1024 * 1024);
    return mb >= 1 ? `${mb.toFixed(1)} MB` : `${Math.max(1, Math.round(bytes / 1024))} KB`;
}

export default function Index({ apks, filters }: { apks: PaginatedApks; filters: { q: string } }) {
    const [search, setSearch] = useState(filters.q ?? '');

    const handleSearch = (e: React.FormEvent) => {
        e.preventDefault();
        router.get(route('admin.apk-gallery.index'), { q: search }, { preserveState: true, replace: true });
    };

    const handleDelete = (apk: ApkItem) => {
        if (!window.confirm(__('apk_gallery.confirm_delete'))) return;
        router.delete(route('admin.apk-gallery.destroy', apk.id), { preserveScroll: true });
    };

    return (
        <AdminSidebarLayout
            header={__('apk_gallery.title')}
            actions={
                <Link href={route('admin.apk-gallery.create')}>
                    <Button>
                        <Plus className="w-4 h-4 me-2" />
                        {__('apk_gallery.add_apk')}
                    </Button>
                </Link>
            }
        >
            <Head title={__('apk_gallery.title')} />

            <div className="space-y-4">
                <div className="flex flex-wrap items-center justify-between gap-3">
                    <p className="text-sm text-slate-600">{__('apk_gallery.subtitle')}</p>
                    <form onSubmit={handleSearch} className="flex items-center gap-2 w-full sm:w-80">
                        <div className="relative flex-1">
                            <Search className="w-4 h-4 text-slate-400 absolute start-3 top-1/2 -translate-y-1/2 pointer-events-none" />
                            <Input
                                value={search}
                                onChange={(e) => setSearch(e.target.value)}
                                placeholder={__('apk_gallery.search_placeholder')}
                                className="ps-9"
                            />
                        </div>
                        <Button type="submit" variant="outline" size="sm">
                            {__('general.search')}
                        </Button>
                    </form>
                </div>

                <div className="bg-white rounded-xl shadow-sm border border-slate-200 overflow-x-auto">
                    <Table>
                        <TableHeader>
                            <TableRow>
                                <TableHead>{__('apk_gallery.name')}</TableHead>
                                <TableHead>{__('apk_gallery.version_name')}</TableHead>
                                <TableHead>{__('apk_gallery.category')}</TableHead>
                                <TableHead>{__('apk_gallery.size')}</TableHead>
                                <TableHead>{__('apk_gallery.downloads')}</TableHead>
                                <TableHead>{__('apk_gallery.users_column')}</TableHead>
                                <TableHead>{__('apk_gallery.status')}</TableHead>
                                <TableHead className="text-end">{__('general.actions')}</TableHead>
                            </TableRow>
                        </TableHeader>
                        <TableBody>
                            {apks.data.length === 0 ? (
                                <TableRow>
                                    <TableCell colSpan={8} className="text-center py-12 text-slate-500">
                                        <Smartphone className="w-8 h-8 mx-auto mb-2 text-slate-300" />
                                        <p>{__('apk_gallery.empty')}</p>
                                    </TableCell>
                                </TableRow>
                            ) : (
                                apks.data.map((apk) => (
                                    <TableRow key={apk.id}>
                                        <TableCell>
                                            <div className="flex items-center gap-3 min-w-[200px]">
                                                {apk.icon_url ? (
                                                    <img
                                                        src={apk.icon_url}
                                                        alt={apk.name}
                                                        className="w-10 h-10 rounded-lg object-cover border border-slate-200 shrink-0"
                                                    />
                                                ) : (
                                                    <div className="w-10 h-10 rounded-lg bg-slate-100 border border-slate-200 flex items-center justify-center text-slate-500 shrink-0">
                                                        <Smartphone className="w-5 h-5" />
                                                    </div>
                                                )}
                                                <div className="min-w-0">
                                                    <div className="font-medium text-slate-900 flex items-center gap-1.5">
                                                        <span className="truncate">{apk.name}</span>
                                                        {apk.is_featured && (
                                                            <Star className="w-3.5 h-3.5 text-amber-500 fill-amber-500 shrink-0" />
                                                        )}
                                                    </div>
                                                    {apk.package_name && (
                                                        <div className="text-xs text-slate-500 font-mono truncate">
                                                            {apk.package_name}
                                                        </div>
                                                    )}
                                                </div>
                                            </div>
                                        </TableCell>
                                        <TableCell className="whitespace-nowrap">
                                            <span className="font-medium">v{apk.version_name}</span>
                                            <span className="text-xs text-slate-400 ms-1">({apk.version_code})</span>
                                        </TableCell>
                                        <TableCell className="text-slate-600">{apk.category || '—'}</TableCell>
                                        <TableCell className="whitespace-nowrap text-slate-600">
                                            {formatBytes(apk.apk_size)}
                                        </TableCell>
                                        <TableCell className="whitespace-nowrap">
                                            <span className="inline-flex items-center gap-1 text-slate-700">
                                                <Download className="w-3.5 h-3.5 text-slate-400" />
                                                {apk.downloads_count}
                                            </span>
                                        </TableCell>
                                        <TableCell className="whitespace-nowrap">
                                            {apk.phones_count === null ? <span className="text-slate-400">—</span> : (
                                                <Link href={route('admin.apk-gallery.users', apk.id)} className="inline-flex min-h-9 items-center gap-1 font-medium text-slate-900 underline-offset-4 hover:underline dark:text-white">
                                                    <Users className="w-3.5 h-3.5 text-slate-400" aria-hidden="true" />
                                                    {__('apk_gallery.users_phones', { count: apk.phones_count })}
                                                </Link>
                                            )}
                                            {apk.access && <p className="text-xs text-slate-500 dark:text-slate-400">{__(`apk_gallery.access_mode_${apk.access.mode}`)}</p>}
                                        </TableCell>
                                        <TableCell>
                                            <span
                                                className={`text-xs font-medium ${
                                                    apk.is_published ? 'text-emerald-700' : 'text-slate-500'
                                                }`}
                                            >
                                                {apk.is_published ? __('apk_gallery.published') : __('apk_gallery.draft')}
                                            </span>
                                        </TableCell>
                                        <TableCell className="text-end whitespace-nowrap">
                                            <div className="inline-flex items-center gap-1">
                                                {apk.phones_count !== null && (
                                                    <Link href={route('admin.apk-gallery.users', apk.id)} aria-label={__('apk_gallery.users_title', { name: apk.name })}>
                                                        <Button variant="ghost" size="sm"><Users className="w-4 h-4" /></Button>
                                                    </Link>
                                                )}
                                                <Link href={route('admin.apk-gallery.edit', apk.id)}>
                                                    <Button variant="ghost" size="sm">
                                                        <Edit className="w-4 h-4" />
                                                    </Button>
                                                </Link>
                                                <Button
                                                    variant="ghost"
                                                    size="sm"
                                                    className="text-red-600 hover:text-red-700 hover:bg-red-50"
                                                    onClick={() => handleDelete(apk)}
                                                >
                                                    <Trash2 className="w-4 h-4" />
                                                </Button>
                                            </div>
                                        </TableCell>
                                    </TableRow>
                                ))
                            )}
                        </TableBody>
                    </Table>
                </div>
            </div>
        </AdminSidebarLayout>
    );
}
