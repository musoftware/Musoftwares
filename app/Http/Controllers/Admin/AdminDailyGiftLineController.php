<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\DailyGiftLine;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Inertia\Inertia;
use Inertia\Response;

/** The tips and jokes of the app's daily gift: the owner adds, edits, switches off and deletes them. */
class AdminDailyGiftLineController extends Controller
{
    public function index(): Response
    {
        return Inertia::render('Admin/DailyGiftLines/Index', [
            'lines' => DailyGiftLine::orderBy('kind')->orderByDesc('id')->get(['id', 'kind', 'text_ar', 'text_en', 'is_active']),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        DailyGiftLine::create($this->validated($request));

        return back()->with('success', __('daily_gift.admin.saved'));
    }

    public function update(Request $request, DailyGiftLine $dailyGiftLine): RedirectResponse
    {
        $dailyGiftLine->update($this->validated($request));

        return back()->with('success', __('daily_gift.admin.saved'));
    }

    public function destroy(DailyGiftLine $dailyGiftLine): RedirectResponse
    {
        $dailyGiftLine->delete();

        return back()->with('success', __('daily_gift.admin.deleted'));
    }

    /** @return array{kind: string, text_ar: string, text_en: ?string, is_active: bool} */
    private function validated(Request $request): array
    {
        $data = $request->validate([
            'kind' => ['required', Rule::in(DailyGiftLine::KINDS)],
            'text_ar' => ['required', 'string', 'max:300'],
            'text_en' => ['nullable', 'string', 'max:300'],
            'is_active' => ['boolean'],
        ]);

        return [...$data, 'is_active' => $request->boolean('is_active', true)];
    }
}
