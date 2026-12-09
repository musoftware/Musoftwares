import { useState } from 'react';
import axios from 'axios';
import { router } from '@inertiajs/react';
import { Check, Mail, RefreshCw, Sparkles, Star } from 'lucide-react';
import { Button } from '@/Components/ui/button';
import { formatMoney } from '@/lib/utils';
import { __ } from '@/lib/i18n';
import { toast } from 'sonner';

interface Currency {
    id: number;
    currency: string;
    symbol: string | null;
}

interface RatingInfo {
    id: number;
    client_rating?: number | null;
    client_rating_note?: string | null;
    rating_requested_at?: string | null;
    client_has_email?: boolean;
}

interface Suggestion {
    market_minutes: number;
    price: number;
    reason: string;
    sessions_total: number;
}

interface Props {
    item: RatingInfo;
    currency: Currency | null;
    approvedAdjustment: number | null;
    hasUnsavedSessions: boolean;
    aiAvailable: boolean;
    disabled: boolean;
}

/** The final price of a timed task: Claude suggests it, the admin approves it, and it becomes one invoice line. */
export default function ServicePriceCard({ item, currency, approvedAdjustment, hasUnsavedSessions, aiAvailable, disabled }: Props) {
    const [suggestion, setSuggestion] = useState<Suggestion | null>(null);
    const [isEvaluating, setIsEvaluating] = useState(false);
    const [isApproving, setIsApproving] = useState(false);

    const evaluate = async () => {
        setIsEvaluating(true);
        try {
            const { data } = await axios.post<Suggestion>(route('admin.invoices.timer-details.ai-price', item.id));
            setSuggestion(data);
        } catch (error) {
            const message = axios.isAxiosError(error) ? error.response?.data?.message : null;
            toast.error(message || __('service_pricing.ai_failed'));
        } finally {
            setIsEvaluating(false);
        }
    };

    const approve = () => {
        if (!suggestion) return;
        setIsApproving(true);
        router.post(route('admin.invoices.timer-details.approve-price', item.id), {
            price: suggestion.price,
            market_minutes: suggestion.market_minutes,
        }, {
            preserveScroll: true,
            onSuccess: (page) => {
                setSuggestion(null);
                showFlash(page.props.flash as Flash | undefined);
            },
            onError: () => toast.error(__('general.error_occurred')),
            onFinish: () => setIsApproving(false),
        });
    };

    const blockedReason = !aiAvailable ? __('service_pricing.ai_not_configured') : (hasUnsavedSessions ? __('service_pricing.save_sessions_first') : null);

    return (
        <section className="border border-gray-200 rounded-xl p-4 mb-6" aria-labelledby="service-price-title">
            <h2 id="service-price-title" className="text-sm font-bold text-gray-900 mb-1">{__('service_pricing.section_title')}</h2>
            <p className="text-xs text-gray-500 mb-4">{__('service_pricing.ai_intro')}</p>

            {approvedAdjustment !== null && (
                <p className="text-sm text-gray-700 mb-4">
                    {__('service_pricing.approved_line', { amount: formatMoney(approvedAdjustment, currency) })}
                </p>
            )}

            {suggestion && <SuggestionView suggestion={suggestion} currency={currency} />}

            <div className="flex flex-wrap items-center gap-3">
                {suggestion && (
                    <Button type="button" onClick={approve} disabled={disabled || isApproving || hasUnsavedSessions} className="bg-slate-900 hover:bg-slate-800 text-white">
                        <Check className="w-4 h-4 me-2" /> {__('service_pricing.approve')}
                    </Button>
                )}
                <Button type="button" variant={suggestion ? 'outline' : 'default'} onClick={evaluate} disabled={disabled || isEvaluating || blockedReason !== null}>
                    {suggestion ? <RefreshCw className="w-4 h-4 me-2" /> : <Sparkles className="w-4 h-4 me-2" />}
                    {isEvaluating ? __('service_pricing.evaluating') : (suggestion ? __('service_pricing.evaluate_again') : __('service_pricing.evaluate'))}
                </Button>
                {blockedReason && <span className="text-xs text-amber-700">{blockedReason}</span>}
            </div>

            <RatingRow item={item} />
        </section>
    );
}

function SuggestionView({ suggestion, currency }: { suggestion: Suggestion; currency: Currency | null }) {
    const difference = Math.round((suggestion.price - suggestion.sessions_total) * 100) / 100;
    const differenceText = difference === 0
        ? __('service_pricing.difference_none')
        : __(difference > 0 ? 'service_pricing.difference_up' : 'service_pricing.difference_down', { amount: formatMoney(Math.abs(difference), currency) });

    return (
        <div className="rounded-lg bg-gray-50 border border-gray-100 p-4 mb-4" aria-live="polite">
            <div className="flex flex-wrap items-baseline justify-between gap-2">
                <span className="text-xs font-semibold text-gray-600">{__('service_pricing.suggested_price')}</span>
                <span className="text-2xl font-black text-gray-900 font-mono" dir="ltr">{formatMoney(suggestion.price, currency)}</span>
            </div>
            <p className="text-xs text-gray-500 mt-1">
                {__('service_pricing.market_time_value', { hours: +(suggestion.market_minutes / 60).toFixed(2) })} · {differenceText}
            </p>
            <p className="text-sm text-gray-700 mt-3 whitespace-pre-line">{suggestion.reason}</p>
        </div>
    );
}

function RatingRow({ item }: { item: RatingInfo }) {
    const askRating = () => router.post(route('admin.invoices.timer-details.ask-rating', item.id), {}, {
        preserveScroll: true,
        onSuccess: (page) => showFlash(page.props.flash as Flash | undefined),
        onError: () => toast.error(__('general.error_occurred')),
    });
    const askLabel = item.rating_requested_at ? __('service_pricing.ask_rating_again') : __('service_pricing.ask_rating');

    return (
        <div className="flex flex-wrap items-center gap-3 mt-4 pt-4 border-t border-gray-100">
            {item.client_rating ? (
                <span className="inline-flex items-center gap-1.5 text-sm font-semibold text-gray-900">
                    <Star className="w-4 h-4 fill-amber-400 text-amber-400" aria-hidden="true" />
                    {__('service_pricing.client_rated', { rating: item.client_rating })}
                </span>
            ) : item.rating_requested_at && (
                <span className="text-xs text-gray-500">{__('service_pricing.rating_asked_on', { date: item.rating_requested_at })}</span>
            )}
            {item.client_rating_note && <p className="basis-full text-sm text-gray-600">{item.client_rating_note}</p>}
            <Button type="button" variant="outline" onClick={askRating} disabled={!item.client_has_email} className="ms-auto">
                <Mail className="w-4 h-4 me-2" /> {askLabel}
            </Button>
        </div>
    );
}

type Flash = { success?: string; error?: string };

/** Admin pages have no global flash toast, so the result is shown here. */
function showFlash(flash: Flash | undefined): void {
    if (flash?.error) {
        toast.error(flash.error);
        return;
    }
    if (flash?.success) toast.success(flash.success);
}
