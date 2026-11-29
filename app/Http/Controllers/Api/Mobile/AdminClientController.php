<?php

namespace App\Http\Controllers\Api\Mobile;

use App\Http\Controllers\Controller;
use App\Models\Currency;
use App\Models\User;
use App\Services\ClientDues;
use App\Support\MobileAdminRows;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Arr;
use Illuminate\Validation\Rule;

class AdminClientController extends Controller
{
    private const PREVIEW = 5;

    public const COLUMNS = ['id', 'name', 'email', 'whatsapp_number', 'mobile_1', 'currency_id', 'account_status'];

    private const FILTERS = ['all', 'due', 'customers', 'leads', 'blocked'];

    private const SORTS = ['newest' => ['id', 'desc'], 'oldest' => ['id', 'asc'], 'name' => ['name', 'asc']];

    public function __construct(private readonly ClientDues $dues) {}

    public function overview(): JsonResponse
    {
        $owing = $this->dues->of()->filter(fn (array $owed) => $owed['lines'] !== []);

        return response()->json([
            'dues' => $this->dues->totals($owing),
            'clients_with_dues' => $owing->count(),
            'clients' => User::count(),
            'currencies' => Currency::query()->orderBy('id')->get(['id', 'currency']),
        ]);
    }

    public function index(Request $request): JsonResponse
    {
        $input = $request->validate([
            'search' => ['nullable', 'string', 'max:100'],
            'filter' => ['nullable', Rule::in(self::FILTERS)],
            'sort' => ['nullable', Rule::in(array_keys(self::SORTS))],
            'currency_id' => ['nullable', 'integer'],
        ]);
        [$column, $direction] = self::SORTS[$input['sort'] ?? 'newest'];

        $page = User::query()
            ->when($input['search'] ?? null, fn (Builder $query, string $text) => $this->search($query, $text))
            ->when($input['currency_id'] ?? null, fn (Builder $query, $id) => $query->where('currency_id', $id))
            ->tap(fn (Builder $query) => $this->filter($query, $input['filter'] ?? 'all'))
            ->orderBy($column, $direction)
            ->when($column !== 'id', fn (Builder $query) => $query->orderBy('id'))
            ->paginate(MobileAdminRows::PER_PAGE, self::COLUMNS);
        $dues = $this->dues->of($page->pluck('id')->all());

        return response()->json([
            'rows' => $page->getCollection()->map(fn (User $user) => $this->row($user) + ['dues' => $dues->get($user->id)['lines'] ?? []]),
            'total' => $page->total(),
            'next' => $page->hasMorePages() ? (string) ($page->currentPage() + 1) : null,
        ]);
    }

    /** The client with the newest few of each history; the full lists are paged on their own. */
    public function show(User $user): JsonResponse
    {
        $invoices = MobileAdminRows::invoicesOf($user);
        $transactions = MobileAdminRows::transactionsOf($user);
        $owed = $this->dues->ofClient($user);

        return response()->json([
            'client' => $this->row($user) + [
                'currency' => $user->currency_id ? $user->currency_name() : null,
                'balance' => round((float) $user->user_balance, 2),
            ],
            'dues' => $owed['lines'],
            // how the due is reached: unpaid invoices minus the balance
            'owed' => Arr::except($owed, 'lines'),
            'invoices_count' => $invoices->clone()->count(),
            'invoices' => $invoices->limit(self::PREVIEW)->get()->map(MobileAdminRows::invoice(...)),
            'transactions_count' => $transactions->clone()->count(),
            'transactions' => $transactions->limit(self::PREVIEW)->get()->map(MobileAdminRows::transaction(...)),
            'payment_links' => MobileAdminRows::paymentLinks()->where('client_id', $user->id)->limit(self::PREVIEW)->get()
                ->map(MobileAdminRows::link(...)),
        ]);
    }

    public function invoices(Request $request, User $user): JsonResponse
    {
        $open = $request->boolean('open');
        $query = MobileAdminRows::invoicesOf($user)
            ->when($open, fn (Builder $q) => $q->whereIn('status', ['unpaid', 'partially_paid']));

        return response()->json(MobileAdminRows::page($query, MobileAdminRows::invoice(...)));
    }

    public function transactions(User $user): JsonResponse
    {
        return response()->json(MobileAdminRows::page(MobileAdminRows::transactionsOf($user), MobileAdminRows::transaction(...)));
    }

    private function search(Builder $query, string $text): void
    {
        $like = '%'.$text.'%';
        $query->where(function (Builder $q) use ($like, $text) {
            $q->where('name', 'like', $like)
                ->orWhere('email', 'like', $like)
                ->orWhereHas('emails', fn (Builder $emails) => $emails->where('email', 'like', $like));
            $q->orWhere('whatsapp_number', 'like', $like)->orWhere('mobile_1', 'like', $like);
            if (ctype_digit($text)) {
                $q->orWhere('id', (int) $text);
            }
        });
    }

    private function filter(Builder $query, string $filter): void
    {
        $customers = fn (Builder $q) => $q->whereHas('transactions')->orWhereHas('invoices');

        match ($filter) {
            'due' => $query->whereIn('id', $this->dues->of()->filter(fn (array $owed) => $owed['lines'] !== [])->keys()),
            'customers' => $query->where($customers),
            'leads' => $query->whereDoesntHave('transactions')->whereDoesntHave('invoices'),
            'blocked' => $query->where('account_status', 'blocked'),
            default => null,
        };
    }

    /** @return array<string, mixed> */
    private function row(User $user): array
    {
        return [
            'id' => $user->id,
            'name' => $user->name,
            'email' => $user->email,
            'whatsapp' => $user->whatsapp_number ?: $user->mobile_1,
            'currency_id' => $user->currency_id,
            'blocked' => $user->account_status === 'blocked',
        ];
    }
}
