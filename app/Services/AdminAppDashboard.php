<?php

namespace App\Services;

use App\Models\Invoice;
use App\Models\Transaction;
use App\Models\User;
use App\Support\BusinessMoney;
use App\Support\MobileAdminRows;
use Illuminate\Support\Carbon;
use Illuminate\Support\Collection;

/** The numbers on the first page an admin sees in the app, all in the business currency. */
class AdminAppDashboard
{
    private const TOP = 5;

    public function __construct(private readonly ClientDues $dues, private readonly BusinessMoney $money) {}

    /** @return array<string, mixed> */
    public function summary(): array
    {
        $owing = $this->dues->of()->filter(fn (array $owed) => $owed['lines'] !== []);
        $month = Carbon::now('Africa/Cairo')->startOfMonth()->utc();
        $open = Invoice::query()->whereIn('status', ['unpaid', 'partially_paid'])->where('is_suspended', false);

        return [
            'currency' => $this->money->code(),
            'dues' => $this->dues->totals($owing),
            'clients_with_dues' => $owing->count(),
            'received_month' => $this->received($month),
            'received_last_month' => $this->received($month->copy()->setTimezone('Africa/Cairo')->subMonth()->utc(), $month),
            'open_invoices' => $open->count(),
            'suspended_invoices' => Invoice::query()->where('is_suspended', true)->count(),
            'clients' => User::query()->count(),
            'new_clients_month' => User::query()->where('created_at', '>=', $month)->count(),
            'top_owing' => $this->topOwing($owing),
            'latest_invoices' => Invoice::query()->with(['items:id,invoice_id,item_title', 'user:id,name'])->latest('id')->limit(self::TOP)->get()
                ->map(fn (Invoice $invoice) => MobileAdminRows::invoice($invoice) + ['client' => ['id' => $invoice->user_id, 'name' => $invoice->user?->name]]),
        ];
    }

    /** Money clients paid in this period, from the same entries the admin records. */
    private function received(Carbon $from, ?Carbon $until = null): float
    {
        return round((float) Transaction::query()->where('type', 'received')->where('amount', '>', 0)
            ->where('created_at', '>=', $from)
            ->when($until, fn ($q) => $q->where('created_at', '<', $until))
            ->toBase()->select('currency_id')->selectRaw('SUM(amount) as amount')->groupBy('currency_id')->get()
            ->sum(fn (object $sum) => $this->money->show((float) $sum->amount, $sum->currency_id)['amount']), 2);
    }

    /**
     * @param  Collection<int, array<string, mixed>>  $owing
     * @return Collection<int, array<string, mixed>>
     */
    private function topOwing(Collection $owing): Collection
    {
        $top = $owing->sortByDesc(fn (array $owed) => $owed['lines'][0]['amount'])->take(self::TOP);
        $users = User::query()->whereIn('id', $top->keys())->get(['id', 'name', 'whatsapp_number', 'mobile_1'])->keyBy('id');

        return $top->keys()->map(fn (int $id) => [
            'id' => $id,
            'name' => $users->get($id)?->name,
            'whatsapp' => $users->get($id)?->whatsapp_number ?: $users->get($id)?->mobile_1,
            'dues' => $top[$id]['lines'],
        ])->values();
    }
}
