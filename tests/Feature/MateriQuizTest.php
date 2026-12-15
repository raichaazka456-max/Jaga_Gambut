<?php

namespace Tests\Feature;

use Tests\TestCase;

class MateriQuizTest extends TestCase
{
    public function test_materi_index_renders_all_subbabs_and_evaluasi_banner(): void
    {
        $response = $this->get(route('materi'));

        $response->assertStatus(200);
        foreach (config('gambut.materi') as $item) {
            $response->assertSee($item['title']);
        }
        $response->assertSee('Kuis Evaluasi Akhir Materi Gambut');
        $response->assertSee(route('materi.evaluasi'));
    }

    public function test_each_subbab_detail_renders_cleanly_with_its_own_quiz(): void
    {
        $allMateri = config('gambut.materi');

        foreach ($allMateri as $index => $item) {
            $key = $item['key'];
            $response = $this->get(route('materi.detail', $key));

            $response->assertStatus(200);
            $response->assertSee($item['title']);
            $this->assertNotEmpty($item['image'] ?? null, "Image missing for {$key}");
            $this->assertFileExists(public_path($item['image']));
            $response->assertSee('materi-hero-figure', false);
            $response->assertSee($item['image']);
            $response->assertSee('js/quiz.js');
            $response->assertDontSee('js/subbab-quiz.js');
            $response->assertSee('subbab_' . $key);

            $quizQuestions = config("gambut.subbab_quizzes.{$key}");
            $this->assertCount(5, $quizQuestions);

            
            $firstQuestionSnippet = substr($quizQuestions[0]['q'], 0, 35);
            $response->assertSee($firstQuestionSnippet);

            if ($index === count($allMateri) - 1) {
                $response->assertSee(route('materi.evaluasi'));
            }
        }

        
        $this->get(route('materi.detail', 'gambut'))
            ->assertSee('Simulator Kubah Gambut')
            ->assertDontSee('1. Simulator Kubah Gambut');

        $this->get(route('materi.detail', 'hidrologi'))
            ->assertSee('Simulator Penampang Lahan Gambut')
            ->assertDontSee('2. Simulator Penampang Lahan Gambut');
    }

    public function test_evaluasi_akhir_renders_combined_quiz_from_bab_1_to_6(): void
    {
        $response = $this->get(route('materi.evaluasi'));

        $response->assertStatus(200);
        $response->assertSee('Kuis Evaluasi Akhir (Bab 1 – 6)');
        $response->assertSee('js/quiz.js');
        $response->assertSee('evaluasi_akhir');

        $evaluasi = config('gambut.evaluasi_quiz');
        $this->assertCount(12, $evaluasi);

        foreach (range(1, 6) as $babNumber) {
            $response->assertSee("Bab {$babNumber}");
        }
    }

    public function test_quiz_data_configs_have_valid_answers_and_explanations(): void
    {
        foreach (config('gambut.subbab_quizzes') as $key => $questions) {
            foreach ($questions as $idx => $q) {
                $this->assertNotEmpty($q['q'], "Question text missing for {$key}#{$idx}");
                $this->assertCount(4, $q['options'], "Expected 4 options for {$key}#{$idx}");
                $this->assertArrayHasKey($q['answer'], $q['options'], "Invalid answer index for {$key}#{$idx}");
                $this->assertNotEmpty($q['exp'], "Explanation missing for {$key}#{$idx}");
            }
        }

        foreach (config('gambut.evaluasi_quiz') as $idx => $q) {
            $this->assertNotEmpty($q['bab'], "Bab label missing for evaluasi#{$idx}");
            $this->assertNotEmpty($q['q'], "Question text missing for evaluasi#{$idx}");
            $this->assertCount(4, $q['options'], "Expected 4 options for evaluasi#{$idx}");
            $this->assertArrayHasKey($q['answer'], $q['options'], "Invalid answer index for evaluasi#{$idx}");
            $this->assertNotEmpty($q['exp'], "Explanation missing for evaluasi#{$idx}");
        }
    }

    public function test_existing_kuis_3r_and_simulasi_routes_still_work(): void
    {
        $this->get(route('kuis'))
            ->assertStatus(200)
            ->assertSee('Kuis aksi 3R')
            ->assertSee('js/quiz.js');

        $this->get(route('simulasi'))
            ->assertStatus(200)
            ->assertSee('1. Simulator Kubah Gambut')
            ->assertSee('2. Simulator Penampang Lahan Gambut');
    }

    public function test_sidebar_renders_collapsible_subbab_children(): void
    {
        $nonMateriResponse = $this->get(route('simulasi'));
        $nonMateriResponse->assertStatus(200);
        $nonMateriResponse->assertSee('data-sidebar-group="materi"', false);
        $nonMateriResponse->assertSee('id="sidebar-materi-sub" data-sidebar-submenu hidden', false);

        $materiResponse = $this->get(route('materi'));
        $materiResponse->assertStatus(200);
        $materiResponse->assertSee('sidebar-group is-open', false);
        $materiResponse->assertDontSee('id="sidebar-materi-sub" data-sidebar-submenu hidden', false);
        $materiResponse->assertSee('Evaluasi Akhir');

        $detailResponse = $this->get(route('materi.detail', 'hidrologi'));
        $detailResponse->assertStatus(200);
        $detailResponse->assertSee('sidebar-subitem is-sub-active" href="' . route('materi.detail', 'hidrologi') . '"', false);
    }
}
