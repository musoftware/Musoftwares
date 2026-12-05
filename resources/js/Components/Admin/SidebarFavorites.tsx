import React from 'react';
import { Link, router } from '@inertiajs/react';
import { ArrowDown, ArrowUp, Check, Pencil, Star, X } from 'lucide-react';
import type { MenuLink } from '@/Components/Admin/adminMenu';
import { __ } from '@/lib/i18n';

/** What a new admin finds at the top before choosing their own. */
export const DEFAULT_FAVORITES = ['/admin/users', '/admin/invoices', '/admin/builder'];

/** Saves the new list on the account; the menu shows it at once, before the server answers. */
export function saveFavorites(urls: string[], show: (urls: string[]) => void) {
    show(urls);
    router.post('/admin/sidebar-favorites', { urls }, { preserveScroll: true, preserveState: true });
}

/** The number of things waiting on a page, such as open tickets. */
export function CountBadge({ value }: { value: number }) {
    if (value <= 0) return null;
    return <span className="ms-auto inline-flex min-w-5 items-center justify-center rounded bg-slate-900 px-1.5 py-0.5 text-[11px] font-semibold text-white dark:bg-white dark:text-slate-900">{value}</span>;
}

const toolClass = 'flex h-8 w-8 shrink-0 items-center justify-center rounded-md text-slate-500 hover:bg-slate-100 hover:text-slate-900 disabled:opacity-30 dark:text-slate-400 dark:hover:bg-white/10 dark:hover:text-white';

/** The star beside every page while the admin arranges the favorites. */
export function StarToggle({ url, favorites, onToggle }: { url: string; favorites: string[]; onToggle: (url: string) => void }) {
    const on = favorites.includes(url);
    return (
        <button type="button" className={toolClass} onClick={() => onToggle(url)} aria-pressed={on} aria-label={__(on ? 'admin.sidebar_favorite_remove' : 'admin.sidebar_favorite_add')}>
            <Star className={`h-4 w-4 ${on ? 'fill-amber-400 text-amber-500' : ''}`} />
        </button>
    );
}

type Props = {
    links: Record<string, MenuLink>;
    favorites: string[];
    editing: boolean;
    onEditing: (editing: boolean) => void;
    onChange: (urls: string[]) => void;
    isActive: (url: string) => boolean;
    count: (key?: string) => number;
};

function FavoriteTools({ index, total, onMove, onRemove }: { index: number; total: number; onMove: (by: number) => void; onRemove: () => void }) {
    return (
        <>
            <button type="button" className={toolClass} disabled={index === 0} onClick={() => onMove(-1)} aria-label={__('admin.sidebar_favorite_up')}><ArrowUp className="h-4 w-4" /></button>
            <button type="button" className={toolClass} disabled={index === total - 1} onClick={() => onMove(1)} aria-label={__('admin.sidebar_favorite_down')}><ArrowDown className="h-4 w-4" /></button>
            <button type="button" className={toolClass} onClick={onRemove} aria-label={__('admin.sidebar_favorite_remove')}><X className="h-4 w-4" /></button>
        </>
    );
}

/** The admin's own pages on the home tab: one press away, in the order they chose. */
export default function SidebarFavorites({ links, favorites, editing, onEditing, onChange, isActive, count }: Props) {
    const shown = favorites.filter((url) => links[url]);
    const move = (index: number, by: number) => {
        const next = [...shown];
        [next[index], next[index + by]] = [next[index + by], next[index]];
        onChange(next);
    };
    const label = __(editing ? 'admin.sidebar_favorites_done' : 'admin.sidebar_favorites_edit');

    return (
        <div>
            <div className="flex items-center justify-between px-3 pb-2">
                <h2 className="text-base font-semibold text-slate-900 dark:text-white">{__('admin.sidebar_section_favorites')}</h2>
                <button type="button" className={toolClass} onClick={() => onEditing(!editing)} aria-pressed={editing} aria-label={label} title={label}>
                    {editing ? <Check className="h-4 w-4" /> : <Pencil className="h-4 w-4" />}
                </button>
            </div>
            {editing && <p className="px-3 pb-2 text-xs text-slate-500 dark:text-slate-400">{__('admin.sidebar_favorites_hint')}</p>}
            <ul className="space-y-0.5">
                {shown.map((url, index) => {
                    const link = links[url];
                    const active = isActive(url);
                    const value = count(link.badgeCountKey);
                    return (
                        <li key={url} className="flex items-center gap-0.5">
                            <Link href={url} aria-current={active ? 'page' : undefined} className={`flex min-h-10 min-w-0 flex-1 items-center gap-2 rounded-lg px-3 text-sm transition-colors ${active ? 'bg-slate-100 font-semibold text-slate-900 dark:bg-white/10 dark:text-white' : 'text-slate-600 hover:bg-slate-50 hover:text-slate-900 dark:text-slate-300 dark:hover:bg-white/5 dark:hover:text-white'}`}>
                                <link.icon className="h-4 w-4 shrink-0" aria-hidden="true" />
                                <span className="truncate">{__(link.title)}</span>
                                {!editing && <CountBadge value={value} />}
                            </Link>
                            {editing && <FavoriteTools index={index} total={shown.length} onMove={(by) => move(index, by)} onRemove={() => onChange(shown.filter((other) => other !== url))} />}
                        </li>
                    );
                })}
            </ul>
        </div>
    );
}
