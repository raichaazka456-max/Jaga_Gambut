<?php

namespace Tests\Feature;

use App\Models\Score;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ScoreLeaderboardTest extends TestCase
{
    use RefreshDatabase;

    public function test_subbab_evaluasi_and_quiz_scores_are_capped_at_100_and_saved_to_leaderboard(): void
    {
        $user = User::factory()->create(['name' => 'Penjaga Gambut']);

        
        $gambutAnswers = array_column(config('gambut.subbab_quizzes.gambut'), 'answer');
        $this->actingAs($user)
            ->postJson(route('score.store'), [
                'type' => 'subbab_gambut',
                'answers' => $gambutAnswers,
            ])
            ->assertStatus(200)
            ->assertJson(['ok' => true, 'points' => 100, 'max' => 100]);

        
        $hidroAnswers = array_column(config('gambut.subbab_quizzes.hidrologi'), 'answer');
        $hidroAnswers[0] = ($hidroAnswers[0] + 1) % 4;
        $this->actingAs($user)
            ->postJson(route('score.store'), [
                'type' => 'subbab_hidrologi',
                'answers' => $hidroAnswers,
            ])
            ->assertStatus(200)
            ->assertJson(['ok' => true, 'points' => 80, 'max' => 100]);

        
        $evalAnswers = array_column(config('gambut.evaluasi_quiz'), 'answer');
        $this->actingAs($user)
            ->postJson(route('score.store'), [
                'type' => 'evaluasi',
                'answers' => $evalAnswers,
            ])
            ->assertStatus(200)
            ->assertJson(['ok' => true, 'points' => 100, 'max' => 100]);

        
        $quizAnswers = array_column(config('gambut.quiz'), 'answer');
        $this->actingAs($user)
            ->postJson(route('score.store'), [
                'type' => 'quiz',
                'answers' => $quizAnswers,
            ])
            ->assertStatus(200)
            ->assertJson(['ok' => true, 'points' => 100, 'max' => 100]);

        
        $this->actingAs($user)
            ->postJson(route('score.store'), [
                'type' => 'dragdrop',
                'points' => 999,
            ])
            ->assertStatus(200)
            ->assertJson(['ok' => true, 'points' => 100, 'max' => 100]);

        $board = Score::leaderboard();
        $this->assertCount(1, $board);
        $this->assertSame(100, $board[0]['dragdrop']);
        $this->assertSame(180, $board[0]['subbab']);
        $this->assertSame(2, $board[0]['subbab_done']);
        $this->assertSame(100, $board[0]['evaluasi']);
        $this->assertSame(100, $board[0]['quiz']);
        $this->assertSame(480, $board[0]['total']);

        $this->get(route('leaderboard'))
            ->assertStatus(200)
            ->assertSee('Penjaga Gambut')
            ->assertSee('480');

        $this->actingAs($user)
            ->get(route('dashboard'))
            ->assertStatus(200)
            ->assertSee('Sub-Bab: Apa Itu Gambut?')
            ->assertSee('Kuis Evaluasi Akhir');
    }
}
