<?php

namespace App\Http\Controllers;

use App\Models\QuizQuestion;
use App\Support\QuizBank;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;

class GuruSoalController extends Controller
{
    public function index(Request $request)
    {
        $scopes = QuizBank::scopes();
        $activeScope = (string) $request->query('scope', 'quiz');

        abort_unless(QuizBank::isValidScope($activeScope), 404);

        $activeMeta = QuizBank::meta($activeScope);
        $isCustomized = QuizBank::isCustomized($activeScope);
        $questions = QuizBank::forScope($activeScope);

        return view('guru.soal', [
            'scopes' => $scopes,
            'activeScope' => $activeScope,
            'activeMeta' => $activeMeta,
            'isCustomized' => $isCustomized,
            'questions' => $questions,
        ]);
    }

    public function store(Request $request, string $scope)
    {
        abort_unless(QuizBank::isValidScope($scope), 404);

        $meta = QuizBank::meta($scope);
        $validated = $this->validateQuestion($request, (bool) $meta['has_bab']);

        QuizBank::ensureSeededFromDefault($scope);

        $nextOrder = ((int) QuizQuestion::query()->where('scope', $scope)->max('sort_order')) + 1;

        QuizQuestion::create([
            'scope' => $scope,
            'bab_label' => $meta['has_bab'] ? ($validated['bab_label'] ?: 'Umum') : null,
            'question' => $validated['question'],
            'options' => $validated['options'],
            'answer' => $validated['answer'],
            'explanation' => $validated['explanation'],
            'sort_order' => $nextOrder,
        ]);

        return redirect()
            ->route('guru.soal.index', ['scope' => $scope])
            ->with('status', 'Soal baru berhasil ditambahkan.');
    }

    public function editScope(string $scope)
    {
        abort_unless(QuizBank::isValidScope($scope), 404);

        QuizBank::ensureSeededFromDefault($scope);

        return redirect()
            ->route('guru.soal.index', ['scope' => $scope])
            ->with('status', 'Mode edit kustom aktif. Anda dapat mengubah atau menghapus setiap soal di bawah ini.');
    }

    public function update(Request $request, QuizQuestion $question)
    {
        $meta = QuizBank::meta($question->scope);
        abort_unless($meta !== null, 404);

        $validated = $this->validateQuestion($request, (bool) $meta['has_bab']);

        $question->update([
            'bab_label' => $meta['has_bab'] ? ($validated['bab_label'] ?: 'Umum') : null,
            'question' => $validated['question'],
            'options' => $validated['options'],
            'answer' => $validated['answer'],
            'explanation' => $validated['explanation'],
        ]);

        return redirect()
            ->route('guru.soal.index', ['scope' => $question->scope])
            ->with('status', 'Soal berhasil diperbarui.');
    }

    public function destroy(QuizQuestion $question)
    {
        $scope = $question->scope;
        $remaining = QuizQuestion::query()->where('scope', $scope)->count();

        if ($remaining <= 1) {
            return redirect()
                ->route('guru.soal.index', ['scope' => $scope])
                ->withErrors(['soal' => 'Minimal harus ada 1 soal aktif pada kategori ini. Gunakan tombol Reset ke Soal Bawaan jika ingin mengembalikan soal awal.']);
        }

        $question->delete();

        return redirect()
            ->route('guru.soal.index', ['scope' => $scope])
            ->with('status', 'Soal berhasil dihapus.');
    }

    public function reset(string $scope)
    {
        abort_unless(QuizBank::isValidScope($scope), 404);

        QuizBank::resetScope($scope);

        return redirect()
            ->route('guru.soal.index', ['scope' => $scope])
            ->with('status', 'Soal berhasil dikembalikan ke setelan bawaan Jaga Gambut.');
    }

    private function validateQuestion(Request $request, bool $hasBab): array
    {
        $rules = [
            'question' => 'required|string|max:1000',
            'options' => 'required|array|min:2|max:6',
            'options.*' => 'required|string|max:500',
            'answer' => 'required|integer|min:0',
            'explanation' => 'required|string|max:1500',
        ];

        if ($hasBab) {
            $rules['bab_label'] = 'nullable|string|max:80';
        }

        $validated = $request->validate($rules);
        $options = array_values(array_map('trim', $validated['options']));
        $answer = (int) $validated['answer'];

        if ($answer >= count($options)) {
            throw ValidationException::withMessages([
                'answer' => 'Indeks jawaban benar melebihi jumlah pilihan jawaban.',
            ]);
        }

        $validated['options'] = $options;
        $validated['answer'] = $answer;
        $validated['question'] = trim($validated['question']);
        $validated['explanation'] = trim($validated['explanation']);
        $validated['bab_label'] = isset($validated['bab_label']) ? trim((string) $validated['bab_label']) : null;

        return $validated;
    }
}
