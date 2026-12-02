<?php

namespace Tests\Feature;

use App\Models\DailyGiftLine;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Sanctum\Sanctum;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

/** The tips and jokes of the app's daily gift come from the admin, not from code. */
class DailyGiftLinesTest extends TestCase
{
    use RefreshDatabase;

    private function client(): User
    {
        return User::factory()->create(['email_verified_at' => now(), 'onboarding_completed' => true]);
    }

    private function admin(): User
    {
        Role::firstOrCreate(['name' => 'admin', 'guard_name' => 'web']);
        $admin = $this->client();
        $admin->assignRole('admin');

        return $admin;
    }

    /** Opens today's gift and returns its line. */
    private function todaysLine(User $user, string $language = 'ar'): ?array
    {
        Sanctum::actingAs($user);
        $this->withHeaders(['Accept-Language' => $language])->postJson('/api/mobile/daily')->assertOk();

        return $this->withHeaders(['Accept-Language' => $language])->getJson('/api/mobile/daily')->json('surprise');
    }

    public function test_there_is_a_line_for_every_day_of_the_year_and_none_twice(): void
    {
        foreach ((array) trans('daily_gift.tips', [], 'ar') as $old) {
            $this->assertDatabaseHas('daily_gift_lines', ['kind' => 'tip', 'text_ar' => $old]);
        }
        $this->assertSame(365, DailyGiftLine::active()->count());
        $this->assertSame(243, DailyGiftLine::where('kind', 'tip')->count());
        $this->assertSame(122, DailyGiftLine::where('kind', 'joke')->count());
        $this->assertSame(0, DailyGiftLine::whereNull('text_en')->count());

        (require database_path('migrations/2026_12_02_150000_add_a_year_of_daily_gift_lines.php'))->up();
        $this->assertSame(365, DailyGiftLine::count(), 'running it again adds nothing');
        $this->assertSame(365, DailyGiftLine::distinct()->count('text_ar'));
    }

    public function test_the_app_shows_a_line_the_owner_added_in_both_languages(): void
    {
        DailyGiftLine::query()->delete();
        DailyGiftLine::create(['kind' => 'tip', 'text_ar' => 'اشرب مية كتير.', 'text_en' => 'Drink a lot of water.']);

        $this->assertSame(['kind' => 'tip', 'text' => 'اشرب مية كتير.'], $this->todaysLine($this->client()));
        $this->assertSame('Drink a lot of water.', $this->todaysLine($this->client(), 'en')['text']);
    }

    public function test_a_switched_off_line_never_shows_and_no_lines_means_no_surprise(): void
    {
        DailyGiftLine::query()->delete();
        DailyGiftLine::create(['kind' => 'joke', 'text_ar' => 'نكتة مقفولة', 'is_active' => false]);
        DailyGiftLine::create(['kind' => 'tip', 'text_ar' => 'نصيحة شغالة']);

        $this->assertSame('نصيحة شغالة', $this->todaysLine($this->client())['text']);

        DailyGiftLine::query()->update(['is_active' => false]);
        $this->assertNull($this->todaysLine($this->client()));
    }

    public function test_the_owner_adds_edits_and_deletes_lines_and_others_cannot(): void
    {
        $admin = $this->admin();
        $this->actingAs($admin)->get('/admin/daily-gift-lines')->assertOk();

        $this->actingAs($admin)->post('/admin/daily-gift-lines', ['kind' => 'joke', 'text_ar' => 'نكتة جديدة', 'text_en' => ''])->assertSessionHasNoErrors();
        $line = DailyGiftLine::where('text_ar', 'نكتة جديدة')->firstOrFail();
        $this->assertTrue($line->is_active);

        $this->actingAs($admin)->put("/admin/daily-gift-lines/{$line->id}", ['kind' => 'joke', 'text_ar' => 'نكتة معدّلة', 'is_active' => false])->assertSessionHasNoErrors();
        $this->assertFalse($line->refresh()->is_active);
        $this->assertSame('نكتة معدّلة', $line->text_ar);

        $this->actingAs($admin)->post('/admin/daily-gift-lines', ['kind' => 'poem', 'text_ar' => ''])->assertSessionHasErrors(['kind', 'text_ar']);
        $this->actingAs($admin)->delete("/admin/daily-gift-lines/{$line->id}");
        $this->assertSoftDeleted($line);

        $this->actingAs($this->client())->get('/admin/daily-gift-lines')->assertForbidden();
    }
}
