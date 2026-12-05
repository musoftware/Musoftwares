import React, { useEffect, useMemo, useState } from 'react';
import { Link, usePage } from '@inertiajs/react';
import { Search } from 'lucide-react';
import SidebarFavorites, { CountBadge, DEFAULT_FAVORITES, StarToggle, saveFavorites } from '@/Components/Admin/SidebarFavorites';
import { MenuItem, MenuLink, Section, SubItem, isSubActive, isUnder, limitedRole, locate, menuLinks, sectionsFor } from '@/Components/Admin/adminMenu';
import { __ } from '@/lib/i18n';

type Counts = Record<string, unknown> | undefined;

const countOf = (counts: Counts, key?: string): number => {
  const value = key ? counts?.[key] : 0;
  return typeof value === 'number' && value > 0 ? value : 0;
};

const itemCount = (counts: Counts, item: MenuItem) =>
  countOf(counts, item.badgeCountKey) + (item.subItems ?? []).reduce((sum, sub) => sum + countOf(counts, sub.badgeCountKey), 0);

const sectionCount = (counts: Counts, section: Section) => section.items.reduce((sum, item) => sum + itemCount(counts, item), 0);

function Dot({ show }: { show: boolean }) {
  if (!show) return null;
  return <span className="absolute -top-0.5 end-0 h-2 w-2 rounded-full bg-red-500" aria-hidden="true" />;
}

/** Where the admin is and what they are looking at: the section of the open page, or the one they picked to browse. */
export function useAdminNav() {
  const { url, props } = usePage<any>();
  const path = url.split('?')[0];
  const role = limitedRole(props.auth?.user?.roles ?? []);
  const visible = useMemo(() => sectionsFor(role), [role]);
  const links = useMemo(() => menuLinks(visible), [visible]);
  const here = useMemo(() => locate(path, visible), [path, visible]);
  const [picked, setPicked] = useState<string | null>(null);
  useEffect(() => setPicked(null), [path]);

  const section = visible.find((s) => s.key === picked) ?? here.section ?? visible[0] ?? null;

  return {
    path, role, visible, links, section, counts: props.admin_counts as Counts,
    savedFavorites: props.auth?.user?.workspace_settings?.admin_favorites,
    pickSection: (key: string) => setPicked(key),
  };
}

export type AdminNavState = ReturnType<typeof useAdminNav>;

const railClass = (active: boolean) =>
  `relative flex w-full flex-col items-center gap-1 rounded-xl px-1 py-2.5 text-center text-[11px] font-medium leading-tight transition-colors ${active ? 'bg-slate-900 text-white dark:bg-white dark:text-slate-900' : 'text-slate-600 hover:bg-slate-100 dark:text-slate-300 dark:hover:bg-white/5'}`;

/** The column of icons: one per part of the admin's work. Choosing one shows its pages in the list beside it. */
export function NavRail({ nav }: { nav: AdminNavState }) {
  return (
    <nav aria-label={__('admin.nav_sections')} className="flex w-24 shrink-0 flex-col gap-1 overflow-y-auto border-e border-slate-200 p-2 dark:border-white/10">
      {nav.visible.map((section) => {
        const active = section === nav.section;
        return (
          <button key={section.key} type="button" onClick={() => nav.pickSection(section.key)} aria-pressed={active} className={railClass(active)}>
            <span className="relative"><section.icon className="h-5 w-5" aria-hidden="true" /><Dot show={sectionCount(nav.counts, section) > 0} /></span>
            <span className="line-clamp-3 break-words">{__(section.label)}</span>
          </button>
        );
      })}
    </nav>
  );
}

function PageLink({ link, active, count, trailing }: { link: Pick<MenuLink, 'title' | 'url' | 'fullReload'>; active: boolean; count: number; trailing?: React.ReactNode }) {
  const className = `flex min-h-10 min-w-0 flex-1 items-center gap-2 rounded-lg px-3 text-sm transition-colors ${active ? 'bg-slate-100 font-semibold text-slate-900 dark:bg-white/10 dark:text-white' : 'text-slate-600 hover:bg-slate-50 hover:text-slate-900 dark:text-slate-300 dark:hover:bg-white/5 dark:hover:text-white'}`;
  const body = <><span className="truncate">{__(link.title)}</span><CountBadge value={count} /></>;
  return (
    <li className="flex items-center gap-0.5">
      {link.fullReload ? <a href={link.url} className={className}>{body}</a> : <Link href={link.url} aria-current={active ? 'page' : undefined} className={className}>{body}</Link>}
      {trailing}
    </li>
  );
}

/** Pages whose name holds the typed words, from every section, so a page is found without knowing where it lives. */
function FoundPages({ nav, query }: { nav: AdminNavState; query: string }) {
  const words = query.toLowerCase();
  const found = Object.values(nav.links).filter((link) => __(link.title).toLowerCase().includes(words));
  if (found.length === 0) return <p className="px-3 py-4 text-sm text-slate-500 dark:text-slate-400">{__('admin.nav_no_match')}</p>;
  return <ul className="space-y-0.5">{found.map((link) => <PageLink key={link.url} link={link} active={isUnder(nav.path, link.url)} count={countOf(nav.counts, link.badgeCountKey)} />)}</ul>;
}

/** One entry with pages: its name as a heading, then its pages. */
function EntryGroup({ nav, item, star }: { nav: AdminNavState; item: MenuItem; star: (url: string) => React.ReactNode }) {
  return (
    <div>
      <h3 className="flex items-center gap-2 px-3 pb-1.5 text-xs font-semibold text-slate-500 dark:text-slate-400">
        <item.icon className="h-4 w-4" aria-hidden="true" />
        {__(item.title)}
      </h3>
      <ul className="space-y-0.5">
        {(item.subItems ?? []).map((sub: SubItem) => <PageLink key={sub.url} link={sub} active={isSubActive(nav.path, sub)} count={countOf(nav.counts, sub.badgeCountKey)} trailing={star(sub.url)} />)}
      </ul>
    </div>
  );
}

/** Every page of the chosen section: the single pages first, then each entry's pages under its name. */
function SectionPages({ nav, star }: { nav: AdminNavState; star: (url: string) => React.ReactNode }) {
  const items = nav.section?.items ?? [];
  const singles = items.filter((item) => !item.subItems?.length);
  return (
    <div className="space-y-4">
      {singles.length > 0 && (
        <ul className="space-y-0.5">
          {singles.map((item) => <PageLink key={item.url} link={item} active={isUnder(nav.path, item.url)} count={countOf(nav.counts, item.badgeCountKey)} trailing={star(item.url)} />)}
        </ul>
      )}
      {items.filter((item) => item.subItems?.length).map((item) => <EntryGroup key={item.url} nav={nav} item={item} star={star} />)}
    </div>
  );
}

/** The list beside the rail: a page finder, the admin's favorites on the home section, and the pages of the chosen section. */
export function NavPanel({ nav }: { nav: AdminNavState }) {
  const [query, setQuery] = useState('');
  const [favorites, setFavorites] = useState<string[]>(Array.isArray(nav.savedFavorites) ? nav.savedFavorites : DEFAULT_FAVORITES);
  const [editing, setEditing] = useState(false);
  const toggle = (url: string) => saveFavorites(favorites.includes(url) ? favorites.filter((other) => other !== url) : [...favorites, url], setFavorites);
  const star = (url: string) => editing && !nav.role ? <StarToggle url={url} favorites={favorites} onToggle={toggle} /> : null;
  const trimmed = query.trim();

  return (
    <div className="flex min-w-0 flex-1 flex-col overflow-hidden">
      <div className="p-3">
        <label className="relative block">
          <span className="sr-only">{__('admin.nav_filter')}</span>
          <Search className="pointer-events-none absolute start-3 top-1/2 h-4 w-4 -translate-y-1/2 text-slate-400" aria-hidden="true" />
          <input type="search" value={query} onChange={(e) => setQuery(e.target.value)} placeholder={__('admin.nav_filter')} className="h-10 w-full rounded-lg border border-slate-200 bg-slate-50 ps-9 pe-3 text-sm text-slate-900 placeholder:text-slate-400 focus:border-slate-400 focus:outline-none focus:ring-2 focus:ring-slate-200 dark:border-white/10 dark:bg-white/5 dark:text-white dark:focus:ring-white/10" />
        </label>
      </div>
      <div className="flex-1 space-y-5 overflow-y-auto px-3 pb-6">
        {trimmed !== '' ? <FoundPages nav={nav} query={trimmed} /> : (
          <>
            {nav.section?.key === 'home' && !nav.role && (
              <SidebarFavorites links={nav.links} favorites={favorites} editing={editing} onEditing={setEditing} onChange={(urls) => saveFavorites(urls, setFavorites)} isActive={(url) => isUnder(nav.path, url)} count={(key) => countOf(nav.counts, key)} />
            )}
            <div>
              <h2 className="px-3 pb-2 text-base font-semibold text-slate-900 dark:text-white">{__(nav.section?.label ?? 'general.admin_panel')}</h2>
              <SectionPages nav={nav} star={star} />
            </div>
          </>
        )}
      </div>
    </div>
  );
}
