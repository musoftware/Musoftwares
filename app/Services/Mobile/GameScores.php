<?php

declare(strict_types=1);

namespace App\Services\Mobile;

use App\Models\GameScore;
use App\Models\User;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;

/**
 * The weekly score tables of the phone score games (config/game_scores.php). Each player keeps their best score
 * of the week; sending the same or a lower score again changes nothing, so a retry is always safe.
 */
class GameScores
{
    public const NAME_CHOICES = ['full', 'first', 'hidden'];

    /** @return array{name: string, name_en: string, base: int, per_second: int}|null */
    public function game(string $game): ?array
    {
        $config = config("game_scores.games.{$game}");

        return is_array($config) ? $config : null;
    }

    /** The week a moment falls in, like "2026-W49"; weeks start on Saturday in Cairo time. */
    public function week(?Carbon $at = null): string
    {
        $cairo = ($at ?? Carbon::now())->copy()->setTimezone((string) config('game_scores.timezone'));

        // shifting by two days makes ISO weeks (Monday to Sunday) run Saturday to Friday
        return $cairo->addDays(2)->format('o-\WW');
    }

    /** Whether a score can be real for the time played. */
    public function believable(string $game, int $score, int $seconds): bool
    {
        $config = $this->game($game);

        return $config !== null && $score <= $config['base'] + $config['per_second'] * max($seconds, 1);
    }

    /**
     * The week a score belongs to: the week it was made in, when the phone says so and that is this week or last
     * week (a score made offline can arrive days later); otherwise this week.
     */
    public function weekOf(?Carbon $playedAt): string
    {
        $now = Carbon::now();
        $believable = $playedAt !== null && $playedAt->lte($now->copy()->addMinutes(10)) && $playedAt->gte($now->copy()->subDays(8));

        return $this->week($believable ? $playedAt : $now);
    }

    /** Keeps the better of the saved and the new score of the week ([$week], this week by default). */
    public function record(User $user, string $game, int $score, int $seconds, ?string $week = null): GameScore
    {
        return DB::transaction(function () use ($user, $game, $score, $seconds, $week) {
            $row = GameScore::lockForUpdate()->firstOrNew(['user_id' => $user->id, 'game' => $game, 'week' => $week ?? $this->week()]);
            if ($row->exists && $row->score >= $score) {
                return $row;
            }
            $row->fill(['score' => $score, 'seconds' => $seconds])->save();

            return $row;
        });
    }

    /** Players with a better score this week, plus one. */
    public function rankOf(GameScore $row): int
    {
        return GameScore::where('game', $row->game)->where('week', $row->week)->where('score', '>', $row->score)->count() + 1;
    }

    /**
     * This week's top list, and the player's own line when they have one. The phone games are in Arabic, so the
     * API asks for 'ar'; the website page uses its own language.
     *
     * @return array{week: string, top: list<array{rank: int, name: string, score: int, mine: bool}>, me: array{rank: int, name: string, score: int}|null}
     */
    public function board(string $game, ?User $viewer, ?string $locale = null): array
    {
        $week = $this->week();
        $rows = GameScore::with('user:id,name,game_name_shown')->where('game', $game)->where('week', $week)
            ->orderByDesc('score')->orderBy('updated_at')->orderBy('id')->limit((int) config('game_scores.top'))->get();

        return ['week' => $week, 'top' => $this->ranked($rows->all(), $viewer, $locale), 'me' => $this->mine($game, $week, $viewer, $locale)];
    }

    /**
     * Ranks that share a score share a place (1, 2, 2, 4).
     *
     * @param  list<GameScore>  $rows
     * @return list<array{rank: int, name: string, score: int, mine: bool}>
     */
    private function ranked(array $rows, ?User $viewer, ?string $locale): array
    {
        $lines = [];
        foreach ($rows as $index => $row) {
            $same = $index > 0 && $rows[$index - 1]->score === $row->score;
            $rank = $same ? $lines[$index - 1]['rank'] : $index + 1;
            $lines[] = ['rank' => $rank, 'name' => $this->shownName($row->user, $locale), 'score' => $row->score, 'mine' => $viewer !== null && $row->user_id === $viewer->id];
        }

        return $lines;
    }

    /** @return array{rank: int, name: string, score: int}|null */
    private function mine(string $game, string $week, ?User $viewer, ?string $locale): ?array
    {
        $row = $viewer === null ? null : GameScore::where(['user_id' => $viewer->id, 'game' => $game, 'week' => $week])->first();

        return $row === null ? null : ['rank' => $this->rankOf($row), 'name' => $this->shownName($viewer, $locale), 'score' => $row->score];
    }

    /** The name as the player chose to show it: full, the first word, or just "لاعب". */
    public function shownName(?User $user, ?string $locale = null): string
    {
        $name = trim((string) preg_replace('/\s+/u', ' ', (string) $user?->name));
        $choice = $user?->game_name_shown ?? 'first';
        if ($name === '' || $choice === 'hidden') {
            return __('game_scores.hidden_player', [], $locale);
        }

        return $choice === 'full' ? $name : explode(' ', $name)[0];
    }
}
