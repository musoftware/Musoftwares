import React, { useState, useMemo } from 'react';
import { Head, Link, router } from '@inertiajs/react';
import AdminSidebarLayout from '@/Layouts/AdminSidebarLayout';
import { Badge } from '@/Components/ui/badge';
import { Button } from '@/Components/ui/button';
import { Card, CardContent } from '@/Components/ui/card';
import { Input } from '@/Components/ui/input';
import { Label } from '@/Components/ui/label';
import { Select, SelectContent, SelectItem, SelectTrigger, SelectValue } from '@/Components/ui/select';
import { Table, TableBody, TableCell, TableHead, TableHeader, TableRow } from '@/Components/ui/table';
import { Separator } from '@/Components/ui/separator';
import { Dialog, DialogContent, DialogHeader, DialogTitle } from '@/Components/ui/dialog';
import { PremiumCombobox } from '@/Components/ui/PremiumCombobox';
import {
    DropdownMenu,
    DropdownMenuContent,
    DropdownMenuItem,
    DropdownMenuSeparator,
    DropdownMenuTrigger,
} from '@/Components/ui/dropdown-menu';
import Pagination from '@/Components/Pagination';
import { __ } from '@/lib/i18n';
import { useConfirm } from '@/hooks/useConfirm';
import { toast } from 'sonner';
import {
    Search,
    ArrowUpDown,
    ChevronUp,
    ChevronDown,
    Monitor,
    MoreHorizontal,
    Download,
    ChevronRight,
    X,
    Trash2,
    Filter,
    BarChart3,
    User,
    Key,
    Calendar,
    Clock,
    CheckCircle2,
} from 'lucide-react';

/* ─── Types ─────────────────────────────────────────────────────── */

interface DeviceKey {
    id: number;
    serial_device_id: number;
    serial_software_key_id: number;
    value: string;
}

interface SoftwareKeyItem {
    id: number;
    serial_software_id: number;
    key: string;
    default_value: string | null;
    description: string | null;
}

interface Device {
    id: number;
    device_id: string;
    machine_name: string;
    user_name: string;
    user_domain: string;
    status: string;
    os_version: string | null;
    framework_version: string | null;
    is_64bit_os: boolean | null;
    is_64bit_process: boolean | null;
    current_directory: string | null;
    current_culture: string | null;
    current_ui_culture: string | null;
    last_check_date: string | null;
    last_check_date_full: string | null;
    created_at: string | null;
    software?: {
        id: number;
        name: string;
        custom_keys?: SoftwareKeyItem[];
    } | null;
    userDeviceAssignment?: {
        expires_at?: string | null;
        expires_at_formatted?: string | null;
        is_expired?: boolean;
        remaining_days?: number | null;
        user?: { id: number; name: string; email: string };
    } | null;
    resolved_custom_keys?: Record<string, string>;
    device_keys?: DeviceKey[];
}

interface Software { id: number; name: string; }
interface DevicePerSoftware { id: number; name: string; devices_count: number; active: number; expired: number; inactive: number; blocked: number; }

/** The device states shown in the per-software bars, in bar order, with their colors. */
const DEVICE_STATE_PARTS = [
    { key: 'active', label: 'general.active', color: 'bg-emerald-500' },
    { key: 'expired', label: 'general.expired', color: 'bg-amber-500' },
    { key: 'inactive', label: 'general.inactive', color: 'bg-slate-400' },
    { key: 'blocked', label: 'general.blocked', color: 'bg-red-500' },
] as const;
interface Stats {
    total: number;
    active: number;
    inactive: number;
    blocked: number;
    checked_in_today: number;
    new_this_week: number;
    new_this_month: number;
    never_checked_in: number;
    devices_per_software: DevicePerSoftware[];
}

interface UserSelectorItem { id: number; name: string; email: string; }

interface Props {
    devices: { data: Device[]; links: any[]; meta: any };
    filters: Record<string, any>;
    statuses: string[];
    softwares: Software[];
    stats: Stats;
    perPageOptions: number[];
    osVersions: string[];
    users: UserSelectorItem[];
}

/* ─── Helpers ───────────────────────────────────────────────────── */

const statusVariant: Record<string, 'default' | 'secondary' | 'destructive' | 'outline'> = {
    active:   'default',
    inactive: 'secondary',
    blocked:  'destructive',
};

function SortIcon({ column, currentSort, direction }: { column: string; currentSort: string; direction: string }) {
    if (currentSort !== column) return <ArrowUpDown className="w-3 h-3 ms-1 text-muted-foreground/50" />;
    return direction === 'asc'
        ? <ChevronUp className="w-3 h-3 ms-1" />
        : <ChevronDown className="w-3 h-3 ms-1" />;
}

interface SortThProps {
    column: string;
    sortBy: string;
    direction: string;
    onSort: (column: string) => void;
    children: React.ReactNode;
    className?: string;
}

function SortTh({ column, sortBy, direction, onSort, children, className }: SortThProps) {
    return (
        <TableHead
            className={`cursor-pointer select-none hover:bg-muted/50 transition-colors ${className ?? ''}`}
            onClick={() => onSort(column)}
        >
            <span className="flex items-center">
                {children}
                <SortIcon column={column} currentSort={sortBy} direction={direction} />
            </span>
        </TableHead>
    );
}

function truncateId(id: string, max = 20) {
    if (id.length <= max) return id;
    return `${id.substring(0, 8)}…${id.slice(-8)}`;
}

/* ─── Main Component ────────────────────────────────────────────── */

export default function SerialDevicesIndex({ devices, filters, statuses, softwares, stats, perPageOptions, osVersions, users = [] }: Props) {
    const { confirm, confirmDialog } = useConfirm();
    const [search, setSearch]                     = useState(filters.search ?? '');
    const [user, setUser]                         = useState(filters.user ?? '');

    const [selectedIds, setSelectedIds]            = useState<number[]>([]);
    const [showAdvanced, setShowAdvanced]          = useState(false);
    const [showReports, setShowReports]            = useState(false);
    const [deleteConfirmId, setDeleteConfirmId]    = useState<number | null>(null);
    const [bulkDeleteConfirm, setBulkDeleteConfirm] = useState(false);
    const [bulkAction, setBulkAction]              = useState<string>('');
    const [assignUserDevice, setAssignUserDevice]  = useState<Device | null>(null);
    const [keysDevice, setKeysDevice]              = useState<Device | null>(null);
    const [durationDevice, setDurationDevice]      = useState<Device | null>(null);
    const [durationPreset, setDurationPreset]      = useState<'1m' | '3m' | '6m' | '1y' | 'lifetime' | 'custom'>('1m');
    const [customDate, setCustomDate]              = useState<string>('');

    const computeExpirationDate = (preset: '1m' | '3m' | '6m' | '1y' | 'lifetime' | 'custom', customVal: string): string | null => {
        if (preset === 'lifetime') return null;
        if (preset === 'custom') return customVal || null;
        const now = new Date();
        if (preset === '1m') now.setDate(now.getDate() + 30);
        else if (preset === '3m') now.setDate(now.getDate() + 90);
        else if (preset === '6m') now.setDate(now.getDate() + 180);
        else if (preset === '1y') now.setDate(now.getDate() + 365);
        return now.toISOString().split('T')[0];
    };

    const openActivateWithDuration = (device: Device) => {
        setDurationDevice(device);
        if (device.userDeviceAssignment?.expires_at) {
            setDurationPreset('custom');
            setCustomDate(device.userDeviceAssignment.expires_at);
        } else {
            setDurationPreset('1m');
            setCustomDate('');
        }
    };

    const handleSaveDuration = () => {
        if (!durationDevice) return;
        const isLifetime = durationPreset === 'lifetime';
        const expiresAt = computeExpirationDate(durationPreset, customDate);

        router.patch(route('admin.serial-devices.status', durationDevice.id), {
            status: 'active',
            is_lifetime: isLifetime,
            expires_at: isLifetime ? null : expiresAt,
        }, {
            preserveState: true,
            preserveScroll: true,
            onSuccess: () => {
                setDurationDevice(null);
            },
        });
    };
    const [overrideForm, setOverrideForm]          = useState<{ serial_software_key_id: number | ''; value: string }>({
        serial_software_key_id: '',
        value: '',
    });
    const [keySaving, setKeySaving]                = useState(false);

    const handleSetOverride = (e: React.FormEvent) => {
        e.preventDefault();
        if (!keysDevice || !overrideForm.serial_software_key_id) return;
        setKeySaving(true);
        router.post(
            route('admin.serial-devices.keys.set', keysDevice.id),
            {
                serial_software_key_id: Number(overrideForm.serial_software_key_id),
                value: overrideForm.value,
            },
            {
                preserveState: true,
                preserveScroll: true,
                onSuccess: (page: any) => {
                    const updatedList = page.props.devices?.data as Device[];
                    const updated = updatedList?.find(d => d.id === keysDevice.id);
                    if (updated) {
                        setKeysDevice(updated);
                    }
                    setOverrideForm({ serial_software_key_id: '', value: '' });
                },
                onFinish: () => setKeySaving(false),
            }
        );
    };

    const handleRemoveOverride = async (deviceKeyId: number) => {
        if (!keysDevice) return;
        const accepted = await confirm({
            title: __('general.are_you_sure'),
            description: __('general.confirm_remove_override'),
            variant: 'danger',
            confirmLabel: __('admin.serial_devices_remove_override'),
        });
        if (!accepted) return;
        router.delete(
            route('admin.serial-devices.keys.remove', [keysDevice.id, deviceKeyId]),
            {
                preserveState: true,
                preserveScroll: true,
                onSuccess: (page: any) => {
                    const updatedList = page.props.devices?.data as Device[];
                    const updated = updatedList?.find(d => d.id === keysDevice.id);
                    if (updated) {
                        setKeysDevice(updated);
                    }
                },
            }
        );
    };

    /* ── Filter helpers ──────────────────────────────────────────── */

    const applyFilter = (key: string, value: string | number | null) => {
        router.get(
            route('admin.serial-devices.index'),
            { ...filters, [key]: value || undefined, page: 1 },
            { preserveState: true, replace: true },
        );
    };

    const applyFilters = (updates: Record<string, string | number | null>) => {
        const merged: Record<string, any> = { ...filters, ...updates, page: 1 };
        Object.keys(merged).forEach(k => { if (!merged[k]) merged[k] = undefined; });
        router.get(route('admin.serial-devices.index'), merged, { preserveState: true, replace: true });
    };

    const clearFilters = () => {
        setSearch('');
        setUser('');
        router.get(route('admin.serial-devices.index'), {}, { preserveState: false });
    };

    const hasActiveFilters = useMemo(() => {
        return !!(
            filters.search || filters.user || filters.status || filters.software_id ||
            filters.date_from || filters.date_to || filters.last_check_from || filters.last_check_to ||
            filters.os_version || (filters.is_64bit !== undefined && filters.is_64bit !== null && filters.is_64bit !== '') ||
            filters.has_user
        );
    }, [filters]);

    /* ── Sort helpers ────────────────────────────────────────────── */

    const applySort = (column: string) => {
        const isSame = filters.sort_by === column;
        const newDir = isSame && filters.direction === 'asc' ? 'desc' : 'asc';
        router.get(
            route('admin.serial-devices.index'),
            { ...filters, sort_by: column, direction: newDir, sort: undefined },
            { preserveState: true, replace: true },
        );
    };

    /* ── Row actions ─────────────────────────────────────────────── */

    const updateStatus = (device: Device, status: string) => {
        router.patch(route('admin.serial-devices.status', device.id), { status }, { preserveState: true });
    };

    const destroy = (device: Device) => {
        router.delete(route('admin.serial-devices.destroy', device.id), { preserveState: true });
        setDeleteConfirmId(null);
    };

    /* ── Bulk actions ────────────────────────────────────────────── */

    const allOnPageSelected = (devices.data as any).length > 0 && devices.data.every(d => selectedIds.includes(d.id));

    const toggleAll = () => {
        if (allOnPageSelected) {
            setSelectedIds(prev => prev.filter(id => !devices.data.some(d => d.id === id)));
        } else {
            setSelectedIds(prev => [...new Set([...prev, ...(devices.data as any).map(d => d.id)])]);
        }
    };

    const toggleOne = (id: number) => {
        setSelectedIds(prev => prev.includes(id) ? prev.filter(x => x !== id) : [...prev, id]);
    };

    const applyBulkAction = () => {
        if (selectedIds.length === 0) return;
        if (!bulkAction) {
            toast.error(__('general.please_select_a_bulk_action_first'));
            return;
        }

        if (bulkAction === 'delete') {
            setBulkDeleteConfirm(true);
            return;
        }

        router.post(route('admin.serial-devices.bulk-status'), { ids: selectedIds, status: bulkAction }, {
            preserveState: true,
            onSuccess: () => {
                setSelectedIds([]);
                setBulkAction('');
            },
        });
    };

    const bulkDelete = () => {
        if (selectedIds.length === 0) return;
        router.post(route('admin.serial-devices.bulk-delete'), { ids: selectedIds }, {
            preserveState: true,
            onSuccess: () => { 
                setSelectedIds([]); 
                setBulkDeleteConfirm(false); 
                setBulkAction('');
            },
        });
    };

    /* ── Export URL ───────────────────────────────────────────────── */

    const exportUrl = useMemo(() => {
        const params = new URLSearchParams();
        Object.entries(filters).forEach(([k, v]) => { if (v) params.set(k, String(v)); });
        return route('admin.serial-devices.export') + (params.toString() ? `?${params}` : '');
    }, [filters]);

    /* ── Stats cards ─────────────────────────────────────────────── */

    const statsCards = [
        { label: __('general.total_devices'), value: stats.total, onClick: () => clearFilters() },
        { label: __('general.active'), value: stats.active, className: 'text-green-600', onClick: () => applyFilter('status', 'active') },
        { label: __('general.inactive'), value: stats.inactive, className: 'text-muted-foreground', onClick: () => applyFilter('status', 'inactive') },
        { label: __('general.blocked'), value: stats.blocked, className: 'text-red-600', onClick: () => applyFilter('status', 'blocked') },
        { label: __('general.checked_in_today'), value: stats.checked_in_today, onClick: () => {} },
        { label: __('general.new_this_week'), value: stats.new_this_week, onClick: () => {} },
    ];

    /* ── Reports: devices per software ───────────────────────────── */

    const maxDeviceCount = Math.max(1, ...stats.devices_per_software.map(s => s.devices_count));

    /* ── Render ──────────────────────────────────────────────────── */

    return (
        <AdminSidebarLayout title={__('general.serial_devices')} header={__('general.serial_devices')}>
            <Head title={__('general.serial_devices')} />

            <div className="p-4 md:p-6 space-y-6">

                {/* Header */}
                <div className="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-2">
                    <div>
                        <h1 className="text-2xl font-bold tracking-tight">{__('general.serial_devices')}</h1>
                        <p className="text-muted-foreground text-sm mt-0.5">{__('general.all_registered_client_machines')}</p>
                    </div>
                    <a href={exportUrl} className="inline-flex">
                        <Button variant="outline" size="sm">
                            <Download className="w-4 h-4 me-1.5" />
                            {__('general.export_csv')}
                        </Button>
                    </a>
                </div>

                <Separator />

                {/* Stats Cards */}
                <div className="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-6 gap-3">
                    {statsCards.map(({ label, value, className, onClick }) => (
                        <Card
                            key={label}
                            className="cursor-pointer hover:ring-1 hover:ring-foreground/10 transition-shadow"
                            onClick={onClick}
                        >
                            <CardContent className="p-4">
                                <p className={`text-2xl font-bold ${className ?? 'text-foreground'}`}>{value}</p>
                                <p className="text-xs text-muted-foreground mt-0.5">{label}</p>
                            </CardContent>
                        </Card>
                    ))}
                </div>

                {/* Basic Filters */}
                <div className="flex flex-wrap gap-3">
                    {/* Device/Machine search */}
                    <div className="relative flex-1 min-w-48">
                        <Search className="absolute start-3 top-1/2 -translate-y-1/2 w-4 h-4 text-muted-foreground" />
                        <Input
                            className="ps-9"
                            placeholder={__('general.device_id_or_machine_name')}
                            value={search}
                            onChange={e => setSearch(e.target.value)}
                            onKeyDown={e => e.key === 'Enter' && applyFilter('search', search)}
                        />
                    </div>
                    {/* User search */}
                    <div className="relative min-w-40">
                        <Search className="absolute start-3 top-1/2 -translate-y-1/2 w-4 h-4 text-muted-foreground" />
                        <Input
                            className="ps-9"
                            placeholder={__('general.username')}
                            value={user}
                            onChange={e => setUser(e.target.value)}
                            onKeyDown={e => e.key === 'Enter' && applyFilter('user', user)}
                        />
                    </div>
                    {/* Status */}
                    <Select onValueChange={v => applyFilter('status', v === 'all' ? null : v)} value={filters.status ?? 'all'}>
                        <SelectTrigger className="w-36">
                            <SelectValue placeholder={__('general.status')} />
                        </SelectTrigger>
                        <SelectContent>
                            <SelectItem value="all">{__('general.all_statuses')}</SelectItem>
                            {statuses.map(s => (
                                <SelectItem key={s} value={s}>{__(`general.${s}`)}</SelectItem>
                            ))}
                        </SelectContent>
                    </Select>
                    {/* Software */}
                    <Select onValueChange={v => applyFilter('software_id', v || null)} value={String(filters.software_id ?? '')}>
                        <SelectTrigger className="w-48">
                            <SelectValue placeholder={__('general.all_software')} />
                        </SelectTrigger>
                        <SelectContent>
                            <SelectItem value="">{__('general.all_software')}</SelectItem>
                            {softwares.map(sw => (
                                <SelectItem key={sw.id} value={String(sw.id)}>{sw.name}</SelectItem>
                            ))}
                        </SelectContent>
                    </Select>
                    {/* Per page */}
                    <Select onValueChange={v => applyFilter('per_page', Number(v))} value={String(filters.per_page ?? 20)}>
                        <SelectTrigger className="w-24">
                            <SelectValue />
                        </SelectTrigger>
                        <SelectContent>
                            {perPageOptions.map(n => (
                                <SelectItem key={n} value={String(n)}>{n} / {__('general.page')}</SelectItem>
                            ))}
                        </SelectContent>
                    </Select>

                    {/* Toggle advanced */}
                    <Button variant="outline" size="sm" onClick={() => setShowAdvanced(p => !p)} className="gap-1.5">
                        <Filter className="w-3.5 h-3.5" />
                        {showAdvanced ? __('general.hide_filters') : __('general.more_filters')}
                    </Button>

                    {/* Clear filters */}
                    {hasActiveFilters && (
                        <Button variant="ghost" size="sm" onClick={clearFilters} className="gap-1.5 text-muted-foreground">
                            <X className="w-3.5 h-3.5" />
                            {__('general.clear_filters')}
                        </Button>
                    )}
                </div>

                {/* Advanced Filters (collapsible) */}
                {showAdvanced && (
                    <div className="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-3 p-4 border rounded-lg bg-muted/30">
                        {/* Date From */}
                        <div>
                            <label className="text-xs text-muted-foreground mb-1 block">{__('general.registered_from')}</label>
                            <input
                                type="date"
                                className="w-full rounded-md border border-input bg-background px-3 py-2 text-sm"
                                value={filters.date_from ?? ''}
                                onChange={e => applyFilter('date_from', e.target.value || null)}
                            />
                        </div>
                        {/* Date To */}
                        <div>
                            <label className="text-xs text-muted-foreground mb-1 block">{__('general.registered_to')}</label>
                            <input
                                type="date"
                                className="w-full rounded-md border border-input bg-background px-3 py-2 text-sm"
                                value={filters.date_to ?? ''}
                                onChange={e => applyFilter('date_to', e.target.value || null)}
                            />
                        </div>
                        {/* Last Check From */}
                        <div>
                            <label className="text-xs text-muted-foreground mb-1 block">{__('general.last_check_from')}</label>
                            <input
                                type="date"
                                className="w-full rounded-md border border-input bg-background px-3 py-2 text-sm"
                                value={filters.last_check_from ?? ''}
                                onChange={e => applyFilter('last_check_from', e.target.value || null)}
                            />
                        </div>
                        {/* Last Check To */}
                        <div>
                            <label className="text-xs text-muted-foreground mb-1 block">{__('general.last_check_to')}</label>
                            <input
                                type="date"
                                className="w-full rounded-md border border-input bg-background px-3 py-2 text-sm"
                                value={filters.last_check_to ?? ''}
                                onChange={e => applyFilter('last_check_to', e.target.value || null)}
                            />
                        </div>
                        {/* OS Version */}
                        <div>
                            <label className="text-xs text-muted-foreground mb-1 block">{__('general.os_version')}</label>
                            <Select onValueChange={v => applyFilter('os_version', v || null)} value={filters.os_version ?? ''}>
                                <SelectTrigger>
                                    <SelectValue placeholder={__('general.all')} />
                                </SelectTrigger>
                                <SelectContent>
                                    <SelectItem value="">{__('general.all')}</SelectItem>
                                    {osVersions.map(os => (
                                        <SelectItem key={os} value={os}>{os}</SelectItem>
                                    ))}
                                </SelectContent>
                            </Select>
                        </div>
                        {/* 64-bit */}
                        <div>
                            <label className="text-xs text-muted-foreground mb-1 block">{__('general.64_bit_os')}</label>
                            <Select onValueChange={v => applyFilter('is_64bit', v || null)} value={filters.is_64bit !== undefined && filters.is_64bit !== null && filters.is_64bit !== '' ? String(filters.is_64bit) : ''}>
                                <SelectTrigger>
                                    <SelectValue placeholder={__('general.all')} />
                                </SelectTrigger>
                                <SelectContent>
                                    <SelectItem value="">{__('general.all')}</SelectItem>
                                    <SelectItem value="1">{__('general.yes')}</SelectItem>
                                    <SelectItem value="0">{__('general.no')}</SelectItem>
                                </SelectContent>
                            </Select>
                        </div>
                        {/* Has Linked User */}
                        <div>
                            <label className="text-xs text-muted-foreground mb-1 block">{__('general.has_linked_user')}</label>
                            <Select onValueChange={v => applyFilter('has_user', v || null)} value={filters.has_user ?? ''}>
                                <SelectTrigger>
                                    <SelectValue placeholder={__('general.all')} />
                                </SelectTrigger>
                                <SelectContent>
                                    <SelectItem value="">{__('general.all')}</SelectItem>
                                    <SelectItem value="yes">{__('general.yes')}</SelectItem>
                                    <SelectItem value="no">{__('general.no')}</SelectItem>
                                </SelectContent>
                            </Select>
                        </div>
                    </div>
                )}

                {/* Table */}
                <Card>
                    <CardContent className="p-0">
                        <div className="overflow-x-auto">
                            <Table>
                                <TableHeader>
                                    <TableRow>
                                        <TableHead className="w-10">
                                            <input
                                                type="checkbox"
                                                checked={allOnPageSelected}
                                                onChange={toggleAll}
                                                className="rounded border-muted-foreground/30"
                                            />
                                        </TableHead>
                                        <SortTh sortBy={filters.sort_by ?? ''} direction={filters.direction ?? 'desc'} onSort={applySort} column="device_id">{__('general.device_id')}</SortTh>
                                        <SortTh sortBy={filters.sort_by ?? ''} direction={filters.direction ?? 'desc'} onSort={applySort} column="machine_name">{__('general.machine')}</SortTh>
                                        <SortTh sortBy={filters.sort_by ?? ''} direction={filters.direction ?? 'desc'} onSort={applySort} column="user_name">{__('general.user')}</SortTh>
                                        <SortTh sortBy={filters.sort_by ?? ''} direction={filters.direction ?? 'desc'} onSort={applySort} column="serial_software_id">{__('general.software')}</SortTh>
                                        <SortTh sortBy={filters.sort_by ?? ''} direction={filters.direction ?? 'desc'} onSort={applySort} column="last_check_date">{__('general.last_check')}</SortTh>
                                        <SortTh sortBy={filters.sort_by ?? ''} direction={filters.direction ?? 'desc'} onSort={applySort} column="status">{__('general.status')}</SortTh>
                                        <TableHead className="text-end w-12">{__('general.actions')}</TableHead>
                                    </TableRow>
                                </TableHeader>
                                <TableBody>
                                    {(devices.data as any).length === 0 && (
                                        <TableRow>
                                            <TableCell colSpan={8} className="text-center py-12 text-muted-foreground">
                                                {__('general.no_devices_found')}
                                            </TableCell>
                                        </TableRow>
                                    )}
                                    {(devices.data as any).map(device => (
                                        <TableRow
                                            key={device.id}
                                            className={`cursor-pointer transition-colors ${selectedIds.includes(device.id) ? 'bg-muted/40' : ''}`}
                                            onClick={() => router.visit(route('admin.serial-devices.show', device.id))}
                                        >
                                            <TableCell onClick={e => e.stopPropagation()}>
                                                <input
                                                    type="checkbox"
                                                    checked={selectedIds.includes(device.id)}
                                                    onChange={() => toggleOne(device.id)}
                                                    className="rounded border-muted-foreground/30"
                                                />
                                            </TableCell>
                                            <TableCell className="font-mono text-xs" title={device.device_id}>
                                                {truncateId(device.device_id)}
                                            </TableCell>
                                            <TableCell>
                                                <p className="text-sm font-medium">{device.machine_name}</p>
                                                <p className="text-xs text-muted-foreground">{device.user_domain}</p>
                                            </TableCell>
                                            <TableCell onClick={e => e.stopPropagation()}>
                                                <div className="flex flex-col gap-1">
                                                    <p className="text-xs text-muted-foreground font-semibold uppercase">{__('general.machine_user')}: {device.user_name}</p>
                                                    {device.userDeviceAssignment?.user ? (
                                                        <div className="flex items-center gap-1.5 mt-0.5">
                                                            <Link
                                                                href={route('admin.users.show', device.userDeviceAssignment.user.id)}
                                                                className="text-xs text-blue-600 hover:underline font-medium"
                                                            >
                                                                {device.userDeviceAssignment.user.name}
                                                            </Link>
                                                            <button
                                                                onClick={() => setAssignUserDevice(device)}
                                                                className="text-[10px] text-muted-foreground hover:text-foreground font-mono bg-slate-100 hover:bg-slate-200 px-1.5 py-0.5 rounded transition-colors"
                                                            >
                                                                {__('general.change')}
                                                            </button>
                                                        </div>
                                                    ) : (
                                                        <div className="flex items-center gap-1.5 mt-0.5">
                                                            <span className="text-xs text-muted-foreground italic">{__('general.unassigned')}</span>
                                                            <button
                                                                onClick={() => setAssignUserDevice(device)}
                                                                className="text-[10px] text-blue-600 hover:text-blue-700 font-semibold bg-blue-50 hover:bg-blue-100 px-1.5 py-0.5 rounded transition-colors"
                                                            >
                                                                {__('general.assign')}
                                                            </button>
                                                        </div>
                                                    )}
                                                </div>
                                            </TableCell>
                                            <TableCell className="text-muted-foreground text-xs">
                                                {device.software?.name ?? '—'}
                                            </TableCell>
                                            <TableCell className="text-muted-foreground text-xs" title={device.last_check_date_full ?? ''}>
                                                {device.last_check_date ?? '—'}
                                            </TableCell>
                                            <TableCell onClick={e => e.stopPropagation()}>
                                                <div className="flex flex-col gap-1">
                                                    <Badge variant={statusVariant[device.status] ?? 'outline'} className="capitalize text-xs w-fit">
                                                        {__(`general.${device.status}`)}
                                                    </Badge>
                                                    {device.status === 'active' && (
                                                        device.userDeviceAssignment?.expires_at ? (
                                                            <div className="flex items-center gap-1 text-[11px] text-muted-foreground font-mono" title={device.userDeviceAssignment.expires_at_formatted ?? ''}>
                                                                <span className={device.userDeviceAssignment.is_expired ? 'text-red-500 font-semibold' : 'text-slate-600 dark:text-slate-300'}>
                                                                    {device.userDeviceAssignment.remaining_days !== null && device.userDeviceAssignment.remaining_days !== undefined
                                                                        ? (device.userDeviceAssignment.remaining_days > 0 ? `${device.userDeviceAssignment.remaining_days}d left` : 'Expired')
                                                                        : device.userDeviceAssignment.expires_at}
                                                                </span>
                                                                <button
                                                                    type="button"
                                                                    onClick={() => openActivateWithDuration(device)}
                                                                    className="text-[10px] text-blue-600 hover:text-blue-700 hover:underline ms-0.5"
                                                                >
                                                                    ({__('general.edit')})
                                                                </button>
                                                            </div>
                                                        ) : (
                                                            <div className="flex items-center gap-1 text-[11px] text-emerald-600 dark:text-emerald-400 font-medium">
                                                                <span>{__('general.lifetime')}</span>
                                                                <button
                                                                    type="button"
                                                                    onClick={() => openActivateWithDuration(device)}
                                                                    className="text-[10px] text-muted-foreground hover:text-foreground ms-0.5"
                                                                >
                                                                    ({__('general.edit')})
                                                                </button>
                                                            </div>
                                                        )
                                                    )}
                                                </div>
                                            </TableCell>
                                            <TableCell onClick={e => e.stopPropagation()} className="text-end">
                                                <DropdownMenu>
                                                    <DropdownMenuTrigger render={<Button variant="ghost" className="h-8 w-8 p-0" />}>
                                                        <span className="sr-only">{__('general.open_menu')}</span>
                                                        <MoreHorizontal className="h-4 w-4" />
                                                    </DropdownMenuTrigger>
                                                    <DropdownMenuContent align="end" side="bottom">
                                                        <DropdownMenuItem onClick={() => router.visit(route('admin.serial-devices.show', device.id))}>
                                                            <Monitor className="w-4 h-4 me-2" />
                                                            {__('general.view_details')}
                                                        </DropdownMenuItem>
                                                        <DropdownMenuItem onClick={() => setAssignUserDevice(device)}>
                                                            <User className="w-4 h-4 me-2" />
                                                            {device.userDeviceAssignment?.user ? __('general.change_client') : __('general.assign_client')}
                                                        </DropdownMenuItem>
                                                        <DropdownMenuItem onClick={() => setKeysDevice(device)}>
                                                            <Key className="w-4 h-4 me-2" />
                                                            {__('general.manage_keys')}
                                                        </DropdownMenuItem>
                                                        <DropdownMenuSeparator />
                                                        {device.status !== 'active' && (
                                                            <DropdownMenuItem onClick={() => openActivateWithDuration(device)}>
                                                                <CheckCircle2 className="w-4 h-4 me-2 text-green-600" />
                                                                {__('general.set_active')}
                                                            </DropdownMenuItem>
                                                        )}
                                                        {device.status === 'active' && (
                                                            <DropdownMenuItem onClick={() => openActivateWithDuration(device)}>
                                                                <Calendar className="w-4 h-4 me-2 text-blue-600" />
                                                                {__('general.edit_duration')}
                                                            </DropdownMenuItem>
                                                        )}
                                                        {device.status !== 'inactive' && (
                                                            <DropdownMenuItem onClick={() => updateStatus(device, 'inactive')}>
                                                                {__('general.set_inactive')}
                                                            </DropdownMenuItem>
                                                        )}
                                                        {device.status !== 'blocked' && (
                                                            <DropdownMenuItem onClick={() => updateStatus(device, 'blocked')}>
                                                                {__('general.set_blocked')}
                                                            </DropdownMenuItem>
                                                        )}
                                                        <DropdownMenuSeparator />
                                                        <DropdownMenuItem
                                                            variant="destructive"
                                                            onClick={() => setDeleteConfirmId(device.id)}
                                                        >
                                                            <Trash2 className="w-4 h-4 me-2" />
                                                            {__('general.delete')}
                                                        </DropdownMenuItem>
                                                    </DropdownMenuContent>
                                                </DropdownMenu>
                                            </TableCell>
                                        </TableRow>
                                    ))}
                                </TableBody>
                            </Table>
                        </div>
                    </CardContent>
                </Card>

                {/* Footer Actions & Pagination */}
                <div className="flex flex-col gap-4 md:flex-row md:items-start md:justify-between">
                    {/* Bulk Action Bar */}
                    <div className="w-full md:w-auto">
                        {selectedIds.length > 0 && (
                            <div className="flex flex-wrap items-center gap-2 p-3 border rounded-lg bg-white shadow-sm">
                                <span className="text-sm font-medium">
                                    {__('general.items_selected', { count: selectedIds.length })}
                                </span>
                                <Separator orientation="vertical" className="h-5" />
                                <div className="w-48">
                                    <Select value={bulkAction} onValueChange={(val) => setBulkAction(val || '')}>
                                        <SelectTrigger className="h-9">
                                            <SelectValue placeholder={__('general.bulk_actions')} />
                                        </SelectTrigger>
                                        <SelectContent>
                                            <SelectItem value="active">{__('general.set_active')}</SelectItem>
                                            <SelectItem value="inactive">{__('general.set_inactive')}</SelectItem>
                                            <SelectItem value="blocked">{__('general.set_blocked')}</SelectItem>
                                            <SelectItem value="delete" className="text-red-600 focus:text-red-600 focus:bg-red-50">{__('general.delete_selected')}</SelectItem>
                                        </SelectContent>
                                    </Select>
                                </div>
                                <Button onClick={applyBulkAction} size="sm" className="h-9">
                                    {__('general.apply')}
                                </Button>
                                <Button size="sm" variant="ghost" className="text-muted-foreground" onClick={() => { setSelectedIds([]); setBulkAction(''); }}>
                                    {__('general.deselect_all')}
                                </Button>
                            </div>
                        )}
                    </div>

                    {/* Pagination */}
                    <div className="w-full md:w-auto">
                        <Pagination links={devices.links} />
                    </div>
                </div>

                {/* Reports Panel (collapsible) */}
                <div className="border rounded-lg">
                    <button
                        type="button"
                        className="w-full flex items-center justify-between p-4 text-sm font-medium hover:bg-muted/30 transition-colors"
                        onClick={() => setShowReports(p => !p)}
                    >
                        <span className="flex items-center gap-2">
                            <BarChart3 className="w-4 h-4" />
                            {__('general.devices_per_software')}
                        </span>
                        <ChevronRight className={`w-4 h-4 transition-transform ${showReports ? 'rotate-90' : ''}`} />
                    </button>
                    {showReports && (
                        <div className="px-4 pb-4 space-y-2">
                            <Separator />
                            {stats.devices_per_software.length === 0 && (
                                <p className="text-sm text-muted-foreground py-2">{__('general.no_data_available')}</p>
                            )}
                            {stats.devices_per_software.length > 0 && (
                                <ul className="flex flex-wrap gap-x-4 gap-y-1 text-xs text-muted-foreground pb-1">
                                    {DEVICE_STATE_PARTS.map(part => (
                                        <li key={part.key} className="flex items-center gap-1.5">
                                            <span className={`w-2.5 h-2.5 rounded-sm ${part.color}`} aria-hidden="true" />
                                            {__(part.label)}
                                        </li>
                                    ))}
                                </ul>
                            )}
                            {stats.devices_per_software.map(sw => {
                                const summary = DEVICE_STATE_PARTS.map(part => `${__(part.label)}: ${sw[part.key]}`).join(' · ');
                                return (
                                    <div key={sw.id} className="flex items-center gap-3" title={summary}>
                                        <span className="text-sm w-32 sm:w-48 shrink-0 truncate">{sw.name}</span>
                                        <div className="flex-1 min-w-0 bg-muted rounded-full h-2.5 overflow-hidden" role="img" aria-label={`${sw.name}: ${summary}`}>
                                            <div className="flex h-full rounded-full overflow-hidden transition-all" style={{ width: `${(sw.devices_count / maxDeviceCount) * 100}%` }}>
                                                {DEVICE_STATE_PARTS.map(part => sw[part.key] > 0 && (
                                                    <div key={part.key} className={`h-full ${part.color}`} style={{ width: `${(sw[part.key] / sw.devices_count) * 100}%` }} />
                                                ))}
                                            </div>
                                        </div>
                                        <span className="text-xs text-muted-foreground font-mono w-10 text-end">{sw.devices_count}</span>
                                    </div>
                                );
                            })}
                        </div>
                    )}
                </div>
            </div>

            {/* Activate / Set Duration Dialog */}
            <Dialog open={durationDevice !== null} onOpenChange={open => !open && setDurationDevice(null)}>
                <DialogContent className="sm:max-w-md">
                    <DialogHeader>
                        <DialogTitle className="flex items-center gap-2">
                            <Calendar className="w-5 h-5 text-blue-600" />
                            {durationDevice?.status === 'active'
                                ? (__('general.edit_license_duration'))
                                : (__('general.activate_device_with_duration'))}
                        </DialogTitle>
                    </DialogHeader>
                    {durationDevice && (
                        <div className="space-y-4 pt-2 text-sm">
                            <div className="bg-slate-50 dark:bg-slate-900/50 p-3 rounded-lg border text-xs space-y-1">
                                <div className="flex justify-between">
                                    <span className="text-muted-foreground">{__('general.device_id')}:</span>
                                    <span className="font-mono">{truncateId(durationDevice.device_id)}</span>
                                </div>
                                <div className="flex justify-between">
                                    <span className="text-muted-foreground">{__('general.machine')}:</span>
                                    <span className="font-medium">{durationDevice.machine_name}</span>
                                </div>
                                <div className="flex justify-between">
                                    <span className="text-muted-foreground">{__('general.software')}:</span>
                                    <span className="font-medium">{durationDevice.software?.name ?? '—'}</span>
                                </div>
                            </div>

                            <div className="space-y-2">
                                <Label className="text-xs font-semibold">{__('general.choose_duration')}</Label>
                                <div className="grid grid-cols-3 gap-2">
                                    {[
                                        { key: '1m', label: __('general.one_month') },
                                        { key: '3m', label: __('general.three_months') },
                                        { key: '6m', label: __('general.six_months') },
                                        { key: '1y', label: __('general.one_year') },
                                        { key: 'lifetime', label: __('general.lifetime') },
                                        { key: 'custom', label: __('general.custom_date') },
                                    ].map(item => (
                                        <button
                                            key={item.key}
                                            type="button"
                                            onClick={() => setDurationPreset(item.key as any)}
                                            className={`px-2.5 py-2 rounded-md border text-xs font-medium transition-all text-center ${
                                                durationPreset === item.key
                                                    ? 'bg-blue-600 text-white border-blue-600 shadow-sm'
                                                    : 'bg-card hover:bg-muted text-card-foreground border-border'
                                            }`}
                                        >
                                            {item.label}
                                        </button>
                                    ))}
                                </div>
                            </div>

                            {durationPreset === 'custom' && (
                                <div className="space-y-1.5 pt-1">
                                    <Label className="text-xs">{__('general.select_expiration_date')}</Label>
                                    <Input
                                        type="date"
                                        value={customDate}
                                        min={new Date().toISOString().split('T')[0]}
                                        onChange={e => setCustomDate(e.target.value)}
                                        className="text-xs"
                                    />
                                </div>
                            )}

                            {/* Summary / Preview Box */}
                            <div className="rounded-lg p-3 border bg-blue-50/50 dark:bg-blue-950/20 border-blue-200 dark:border-blue-900 text-xs">
                                <div className="flex items-center gap-2 text-blue-700 dark:text-blue-300 font-medium">
                                    <Clock className="w-4 h-4" />
                                    <span>{__('general.result_preview')}:</span>
                                </div>
                                <p className="mt-1 text-slate-700 dark:text-slate-300">
                                    {durationPreset === 'lifetime' ? (
                                        <span className="font-semibold text-emerald-600 dark:text-emerald-400">
                                            {__('general.permanent_lifetime_no_expiry')}
                                        </span>
                                    ) : (
                                        <span>
                                            {__('general.expires_at')}:{' '}
                                            <strong className="text-slate-900 dark:text-white font-mono">
                                                {computeExpirationDate(durationPreset, customDate) || '—'}
                                            </strong>
                                        </span>
                                    )}
                                </p>
                            </div>

                            <div className="flex justify-end gap-2 pt-2 border-t">
                                <Button variant="outline" size="sm" onClick={() => setDurationDevice(null)}>
                                    {__('general.cancel')}
                                </Button>
                                <Button
                                    size="sm"
                                    className="bg-blue-600 hover:bg-blue-700 text-white"
                                    disabled={durationPreset === 'custom' && !customDate}
                                    onClick={handleSaveDuration}
                                >
                                    <CheckCircle2 className="w-4 h-4 me-1.5" />
                                    {durationDevice.status === 'active'
                                        ? (__('general.save_duration'))
                                        : (__('general.activate_now'))}
                                </Button>
                            </div>
                        </div>
                    )}
                </DialogContent>
            </Dialog>

            {/* Assign User Dialog */}
            <Dialog open={assignUserDevice !== null} onOpenChange={open => !open && setAssignUserDevice(null)}>
                <DialogContent className="sm:max-w-md">
                    <DialogHeader>
                        <DialogTitle className="flex items-center gap-2">
                            <User className="w-5 h-5 text-muted-foreground" />
                            {assignUserDevice?.userDeviceAssignment?.user ? __('general.change_client') : __('general.assign_client')}
                        </DialogTitle>
                    </DialogHeader>
                    {assignUserDevice && (
                        <div className="space-y-4 pt-4 text-sm">
                            <div className="bg-slate-50 dark:bg-slate-900/50 p-3 rounded-lg border space-y-1.5">
                                <div className="flex justify-between gap-4">
                                    <span className="text-muted-foreground shrink-0">{__('general.device_id')}:</span>
                                    <span className="font-mono text-xs font-bold break-all text-end">{assignUserDevice.device_id}</span>
                                </div>
                                <div className="flex justify-between gap-4">
                                    <span className="text-muted-foreground shrink-0">{__('general.machine')}:</span>
                                    <span className="font-medium text-end break-all">{assignUserDevice.machine_name}</span>
                                </div>
                                <div className="flex justify-between gap-4">
                                    <span className="text-muted-foreground shrink-0">{__('general.software')}:</span>
                                    <span className="font-medium text-slate-700 dark:text-slate-300 text-end break-all">{assignUserDevice.software?.name ?? '—'}</span>
                                </div>
                            </div>
                            
                            <div className="space-y-2">
                                <label className="text-xs font-semibold text-muted-foreground uppercase">
                                    {__('general.select_client')}
                                </label>
                                <PremiumCombobox
                                    value={assignUserDevice.userDeviceAssignment?.user?.id ? String(assignUserDevice.userDeviceAssignment.user.id) : ''}
                                    onChange={(val) => {
                                        if (!assignUserDevice) return;
                                        router.post(route('admin.serial-devices.assign-user', assignUserDevice.id), {
                                            user_id: val ? Number(val) : null
                                        }, {
                                            preserveState: true,
                                            onSuccess: (page) => {
                                                const updatedDevices = page.props.devices as any;
                                                const updatedDevice = updatedDevices?.data?.find((d: any) => d.id === assignUserDevice.id);
                                                setAssignUserDevice(updatedDevice || null);
                                            }
                                        });
                                    }}
                                    options={[{ value: '', label: __('general.unassigned') }, ...users.map(u => ({ value: String(u.id), label: `${u.name} (${u.email})` }))]}
                                    placeholder={__('general.unassigned')}
                                    searchPlaceholder={__('general.search_users')}
                                />
                            </div>

                            <div className="flex justify-end gap-2 pt-2">
                                <Button variant="outline" size="sm" onClick={() => setAssignUserDevice(null)}>
                                    {__('general.close')}
                                </Button>
                            </div>
                        </div>
                    )}
                </DialogContent>
            </Dialog>

            {/* Device Key Overrides Dialog */}
            <Dialog open={keysDevice !== null} onOpenChange={open => !open && setKeysDevice(null)}>
                <DialogContent className="sm:max-w-xl max-h-[90vh] overflow-y-auto">
                    <DialogHeader>
                        <DialogTitle className="flex items-center gap-2">
                            <Key className="w-5 h-5 text-muted-foreground" />
                            <span>{__('general.device_key_overrides')}</span>
                        </DialogTitle>
                    </DialogHeader>

                    {keysDevice && (
                        <div className="space-y-5 pt-2 text-sm">
                            <div className="bg-slate-50 dark:bg-slate-900/50 p-3 rounded-lg border space-y-1 text-xs">
                                <div className="flex justify-between gap-4">
                                    <span className="text-muted-foreground">{__('general.machine')}:</span>
                                    <span className="font-medium text-end">{keysDevice.machine_name}</span>
                                </div>
                                <div className="flex justify-between gap-4">
                                    <span className="text-muted-foreground">{__('general.device_id')}:</span>
                                    <span className="font-mono text-[11px] text-end break-all">{keysDevice.device_id}</span>
                                </div>
                                <div className="flex justify-between gap-4">
                                    <span className="text-muted-foreground">{__('general.software')}:</span>
                                    <span className="font-medium text-end">{keysDevice.software?.name ?? '—'}</span>
                                </div>
                            </div>

                            {/* Available Software Keys & Overrides */}
                            <div className="space-y-3">
                                <Label className="text-xs font-semibold uppercase text-muted-foreground">
                                    {__('general.available_keys')}
                                </Label>

                                {(!keysDevice.software?.custom_keys || keysDevice.software.custom_keys.length === 0) ? (
                                    <div className="p-4 border rounded-lg text-center text-xs text-muted-foreground bg-muted/20">
                                        {__('general.no_keys_in_software_yet')}
                                    </div>
                                ) : (
                                    <div className="border rounded-lg overflow-hidden">
                                        <Table>
                                            <TableHeader>
                                                <TableRow className="bg-muted/40">
                                                    <TableHead className="text-xs font-semibold">{__('general.key_name')}</TableHead>
                                                    <TableHead className="text-xs font-semibold">{__('general.default_value')}</TableHead>
                                                    <TableHead className="text-xs font-semibold">{__('general.effective_value')}</TableHead>
                                                    <TableHead className="w-16 text-end"></TableHead>
                                                </TableRow>
                                            </TableHeader>
                                            <TableBody>
                                                {keysDevice.software.custom_keys.map((sk) => {
                                                    const override = keysDevice.device_keys?.find(dk => dk.serial_software_key_id === sk.id);
                                                    const effectiveValue = override ? override.value : (sk.default_value ?? '');

                                                    return (
                                                        <TableRow key={sk.id}>
                                                            <TableCell>
                                                                <div className="font-mono text-xs font-medium">{sk.key}</div>
                                                                {sk.description && (
                                                                    <div className="text-[11px] text-muted-foreground truncate max-w-[140px]" title={sk.description}>
                                                                        {sk.description}
                                                                    </div>
                                                                )}
                                                            </TableCell>
                                                            <TableCell className="font-mono text-xs text-muted-foreground">
                                                                {sk.default_value !== null && sk.default_value !== '' ? sk.default_value : '—'}
                                                            </TableCell>
                                                            <TableCell>
                                                                <div className="flex items-center gap-1.5">
                                                                    <span className="font-mono text-xs font-semibold text-foreground">
                                                                        {effectiveValue || '—'}
                                                                    </span>
                                                                    {override ? (
                                                                        <Badge variant="secondary" className="text-[10px] px-1 py-0 bg-blue-100 text-blue-800">
                                                                            {__('general.override')}
                                                                        </Badge>
                                                                    ) : (
                                                                        <Badge variant="outline" className="text-[10px] px-1 py-0 text-muted-foreground">
                                                                            {__('general.default')}
                                                                        </Badge>
                                                                    )}
                                                                </div>
                                                            </TableCell>
                                                            <TableCell className="text-end">
                                                                {override ? (
                                                                    <Button
                                                                        variant="ghost"
                                                                        size="sm"
                                                                        className="h-7 text-xs text-destructive hover:bg-destructive/10"
                                                                        onClick={() => handleRemoveOverride(override.id)}
                                                                        title={__('general.revert_to_default')}
                                                                        aria-label={__('general.revert_to_default')}
                                                                    >
                                                                        <Trash2 className="w-3.5 h-3.5 me-1" />
                                                                        <span className="text-[10px]">{__('general.revert')}</span>
                                                                    </Button>
                                                                ) : (
                                                                    <Button
                                                                        variant="outline"
                                                                        size="sm"
                                                                        className="h-7 text-xs text-muted-foreground"
                                                                        onClick={() => setOverrideForm({ serial_software_key_id: sk.id, value: sk.default_value ?? '' })}
                                                                    >
                                                                        {__('general.override')}
                                                                    </Button>
                                                                )}
                                                            </TableCell>
                                                        </TableRow>
                                                    );
                                                })}
                                            </TableBody>
                                        </Table>
                                    </div>
                                )}
                            </div>

                            {/* Form to Set/Update Override */}
                            {keysDevice.software?.custom_keys && keysDevice.software.custom_keys.length > 0 && (
                                <form onSubmit={handleSetOverride} className="p-3 border rounded-lg bg-muted/20 space-y-3">
                                    <Label className="text-xs font-semibold uppercase text-muted-foreground">
                                        {__('general.set_key_override')}
                                    </Label>

                                    <div className="grid grid-cols-1 sm:grid-cols-2 gap-3">
                                        <div className="space-y-1">
                                            <Label className="text-xs">{__('general.select_key')}</Label>
                                            <Select
                                                value={overrideForm.serial_software_key_id ? String(overrideForm.serial_software_key_id) : ''}
                                                onValueChange={(v) => {
                                                    const skId = Number(v);
                                                    const sk = keysDevice.software?.custom_keys?.find(k => k.id === skId);
                                                    const existingOverride = keysDevice.device_keys?.find(dk => dk.serial_software_key_id === skId);
                                                    setOverrideForm({
                                                        serial_software_key_id: skId,
                                                        value: existingOverride ? existingOverride.value : (sk?.default_value ?? ''),
                                                    });
                                                }}
                                            >
                                                <SelectTrigger className="h-8 text-xs">
                                                    <SelectValue placeholder={__('general.select_key')} />
                                                </SelectTrigger>
                                                <SelectContent>
                                                    {keysDevice.software.custom_keys.map(sk => (
                                                        <SelectItem key={sk.id} value={String(sk.id)} className="text-xs font-mono">
                                                            {sk.key}
                                                        </SelectItem>
                                                    ))}
                                                </SelectContent>
                                            </Select>
                                        </div>

                                        <div className="space-y-1">
                                            <Label className="text-xs">{__('general.override_value')}</Label>
                                            <Input
                                                placeholder={__('general.custom_value')}
                                                value={overrideForm.value}
                                                onChange={e => setOverrideForm({ ...overrideForm, value: e.target.value })}
                                                className="h-8 font-mono text-xs"
                                                required
                                            />
                                        </div>
                                    </div>

                                    <div className="flex justify-end gap-2 pt-1">
                                        <Button
                                            type="submit"
                                            size="sm"
                                            disabled={keySaving || !overrideForm.serial_software_key_id}
                                            className="h-8 text-xs gap-1.5"
                                        >
                                            <Key className="w-3.5 h-3.5" />
                                            <span>{keySaving ? __('general.saving') : __('general.save_override')}</span>
                                        </Button>
                                    </div>
                                </form>
                            )}

                            <div className="flex justify-end gap-2 pt-1">
                                <Button variant="outline" size="sm" onClick={() => setKeysDevice(null)}>
                                    {__('general.close')}
                                </Button>
                            </div>
                        </div>
                    )}
                </DialogContent>
            </Dialog>

            {/* Delete Confirm Dialog */}
            <Dialog open={deleteConfirmId !== null} onOpenChange={open => !open && setDeleteConfirmId(null)}>
                <DialogContent className="sm:max-w-sm">
                    <DialogHeader>
                        <DialogTitle>{__('general.confirm_delete')}</DialogTitle>
                    </DialogHeader>
                    <p className="text-sm text-muted-foreground mt-2">
                        {__('general.are_you_sure_you_want_to_delete_this_device_this_action_cannot_be_undone')}
                    </p>
                    <div className="flex justify-end gap-2 mt-4">
                        <Button variant="outline" size="sm" onClick={() => setDeleteConfirmId(null)}>
                            {__('general.cancel')}
                        </Button>
                        <Button
                            variant="destructive"
                            size="sm"
                            onClick={() => {
                                const device = devices.data.find(d => d.id === deleteConfirmId);
                                if (device) destroy(device);
                            }}
                        >
                            {__('general.delete')}
                        </Button>
                    </div>
                </DialogContent>
            </Dialog>

            {/* Bulk Delete Confirm Dialog */}
            <Dialog open={bulkDeleteConfirm} onOpenChange={open => !open && setBulkDeleteConfirm(false)}>
                <DialogContent className="sm:max-w-sm">
                    <DialogHeader>
                        <DialogTitle>{__('general.confirm_bulk_delete')}</DialogTitle>
                    </DialogHeader>
                    <p className="text-sm text-muted-foreground mt-2">
                        {__('general.confirm_delete_selected_devices', { count: String(selectedIds.length) })}
                    </p>
                    <div className="flex justify-end gap-2 mt-4">
                        <Button variant="outline" size="sm" onClick={() => setBulkDeleteConfirm(false)}>
                            {__('general.cancel')}
                        </Button>
                        <Button variant="destructive" size="sm" onClick={bulkDelete}>
                            {__('general.delete_all')}
                        </Button>
                    </div>
                </DialogContent>
            </Dialog>

            {confirmDialog}
        </AdminSidebarLayout>
    );
}

function Row({ label, value }: { label: string; value: React.ReactNode }) {
    return (
        <div className="flex justify-between gap-4">
            <span className="text-muted-foreground shrink-0">{label}</span>
            <span className="text-end font-medium">{value}</span>
        </div>
    );
}
