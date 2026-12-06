<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Models\GameScore;
use App\Models\User;
use App\Services\Mobile\GameScores;
use App\Services\MobileSignIn;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Carbon;
use Illuminate\Testing\TestResponse;
use Tests\TestCase;

/** Phone score games keep a weekly table: best score per player, names shown the way each player chose. */
class MobileGameScoresTest extends TestCase
{
    use RefreshDatabase;

    protected function tearDown(): void
    {
        Carbon::setTestNow();
        parent::tearDown();
    }

    private function player(string $name, string $shown = 'first'): User
    {
        return User::factory()->create(['name' => $name, 'game_name_shown' => $shown, 'email_verified_at' => now(), 'onboarding_completed' => true]);
    }

    /** @return array<string, string> */
    private function bearer(User $user): array
    {
        $this->app['auth']->forgetGuards();

        return ['Authorization' => 'Bearer '.app(MobileSignIn::class)->token($user, 'test')];
    }

    /** @param  array<string, mixed>  $extra */
    private function send(User $user, int $score, int $seconds = 120, array $extra = []): TestResponse
    {
        return $this->postJson('/api/mobile/games/rassa/scores', ['score' => $score, 'seconds' => $seconds] + $extra, $this->bearer($user));
    }

    public function test_a_player_keeps_only_their_best_score_of_the_week(): void
    {
        $user = $this->player('منى سامي');

        $this->send($user, 900)->assertOk()->assertJson(['best' => 900, 'rank' => 1]);
        $this->send($user, 400)->assertOk()->assertJson(['best' => 900]);
        $this->send($user, 1500)->assertOk()->assertJson(['best' => 1500]);

        $this->assertSame(1, GameScore::count());
        $this->assertSame(1500, GameScore::firstOrFail()->score);
    }

    public function test_the_table_ranks_players_and_shows_names_as_each_chose(): void
    {
        [$full, $first, $hidden] = [$this->player('أحمد محمد علي', 'full'), $this->player('سارة حسن'), $this->player('كريم عادل', 'hidden')];
        $this->send($full, 3000);
        $this->send($first, 2000);
        $this->send($hidden, 2000);

        $top = $this->getJson('/api/mobile/games/rassa/leaderboard')->assertOk()->json('top');

        $this->assertSame([[1, 'أحمد محمد علي', 3000], [2, 'سارة', 2000], [2, 'لاعب', 2000]], array_map(fn ($l) => [$l['rank'], $l['name'], $l['score']], $top));
        $this->getJson('/api/mobile/games/rassa/leaderboard', $this->bearer($first))->assertJsonPath('me.rank', 2)->assertJsonPath('me.name', 'سارة');
    }

    public function test_the_name_choice_is_saved_with_a_score_or_on_its_own(): void
    {
        $user = $this->player('ليلى فؤاد');

        $this->send($user, 100, 60, ['name_shown' => 'full', 'request_id' => '6f1c2b3a-4d5e-4f60-8a7b-9c0d1e2f3a4b'])->assertOk();
        $this->assertSame('full', $user->refresh()->game_name_shown);

        $this->postJson('/api/mobile/games/name-shown', ['name_shown' => 'hidden'], $this->bearer($user))->assertOk();
        $this->assertSame('hidden', $user->refresh()->game_name_shown);
        $this->postJson('/api/mobile/games/name-shown', ['name_shown' => 'nickname'], $this->bearer($user))->assertStatus(422);
    }

    public function test_a_score_too_big_for_the_time_played_is_refused(): void
    {
        $user = $this->player('عمر');

        $this->send($user, 50000, 10)->assertStatus(422)->assertJsonPath('message', __('game_scores.not_real', [], 'ar'));
        $this->assertSame(0, GameScore::count());
    }

    public function test_a_new_week_starts_on_saturday_in_cairo(): void
    {
        $scores = app(GameScores::class);

        Carbon::setTestNow(Carbon::parse('2026-12-04 21:59', 'UTC'));
        $friday = $scores->week();
        Carbon::setTestNow(Carbon::parse('2026-12-04 22:01', 'UTC'));

        $this->assertNotSame($friday, $scores->week());
        $this->assertSame($scores->week(), $scores->week(Carbon::parse('2026-12-10 12:00', 'UTC')));
    }

    public function test_a_score_made_offline_last_week_counts_for_last_week(): void
    {
        $user = $this->player('ياسر');
        Carbon::setTestNow(Carbon::parse('2026-12-07 10:00', 'UTC'));
        $scores = app(GameScores::class);

        $this->send($user, 900, 600, ['played_at' => '2026-12-03T18:00:00Z'])->assertOk();
        $this->send($user, 50, 600, ['played_at' => '2025-01-01T00:00:00Z'])->assertOk();

        $this->assertSame(900, GameScore::where('week', $scores->week(Carbon::parse('2026-12-03 18:00', 'UTC')))->value('score'));
        $this->assertSame(50, GameScore::where('week', $scores->week())->value('score'));
    }

    public function test_hafez_has_its_own_page_words(): void
    {
        $this->postJson('/api/mobile/games/hafez/scores', ['score' => 120, 'seconds' => 60], $this->bearer($this->player('نور')))->assertOk();

        $this->get('/games/hafez/leaderboard')->assertOk()->assertSee(__('game_scores.hifz.score'))->assertSee('120');
    }

    public function test_guests_cannot_send_and_unknown_games_are_404(): void
    {
        $this->postJson('/api/mobile/games/rassa/scores', ['score' => 1, 'seconds' => 1])->assertUnauthorized();
        $this->getJson('/api/mobile/games/other/leaderboard')->assertNotFound();
        $this->get('/games/other/leaderboard')->assertNotFound();
    }

    public function test_the_public_page_lists_this_weeks_table(): void
    {
        $this->send($this->player('هبة رضا'), 777);

        $this->get('/games/rassa/leaderboard')->assertOk()->assertSee('هبة')->assertSee('777')->assertDontSee('رضا');
    }
}
