<?php

namespace App\Http\Controllers;

use App\Models\Material;
use App\Models\Question;
use App\Models\Quiz;
use App\Models\QuizAnswer;
use App\Models\QuizAttempt;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Response;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class QuizController extends Controller
{
    public function index(): View
    {
        $quizzes = Quiz::with('material:id,material_code,title')
            ->withCount(['questions', 'attempts'])
            ->orderByDesc('id')
            ->get();

        $materis = Material::roots()->orderBy('sort_order')->get(['id', 'material_code', 'title', 'sort_order']);

        return view('pelatih.quiz.index', compact('quizzes', 'materis'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'material_id' => ['required', 'exists:ms_materials,id'],
            'title' => ['required', 'string', 'max:200'],
            'description' => ['nullable', 'string'],
            'duration_minutes' => ['required', 'integer', 'min:1', 'max:180'],
            'passing_score' => ['required', 'integer', 'min:0', 'max:100'],
            'token_code' => ['nullable', 'string', 'min:4', 'max:20', 'alpha_num', 'unique:ms_quizzes,token_code'],
            'start_time' => ['nullable', 'date'],
            'end_time' => ['nullable', 'date', 'after:start_time'],
            'session_status' => ['required', 'in:scheduled,ongoing,completed'],
        ]);

        $token = strtoupper($validated['token_code'] ?? Str::upper(Str::random(6)));
        while (Quiz::where('token_code', $token)->exists()) {
            $token = Str::upper(Str::random(6));
        }

        $startTime = isset($validated['start_time']) ? now()->parse($validated['start_time']) : now();
        $endTime = isset($validated['end_time']) ? now()->parse($validated['end_time']) : $startTime->copy()->addHours(4);

        $quiz = Quiz::create([
            'material_id' => $validated['material_id'],
            'title' => $validated['title'],
            'description' => $validated['description'] ?? null,
            'duration_minutes' => $validated['duration_minutes'],
            'passing_score' => $validated['passing_score'],
            'token_code' => $token,
            'start_time' => $startTime,
            'end_time' => $endTime,
            'session_status' => $validated['session_status'],
            'is_active' => true,
            'created_by' => $request->user()->id,
        ]);

        return redirect()->route('coach.quizzes.show', $quiz)->with('success', "Paket & sesi quiz berhasil dibuat dengan token {$quiz->token_code}.");
    }

    public function show(Quiz $quiz): View
    {
        $quiz->load(['material', 'questions', 'attempts.user']);

        return view('pelatih.quiz.show', compact('quiz'));
    }

    public function updateStatus(Request $request, Quiz $quiz): RedirectResponse
    {
        $validated = $request->validate([
            'session_status' => ['required', 'in:scheduled,ongoing,completed'],
            'token_code' => ['nullable', 'string', 'min:4', 'max:20', 'alpha_num', Rule::unique('ms_quizzes', 'token_code')->ignore($quiz->id)],
            'is_active' => ['nullable', 'boolean'],
        ]);

        $payload = [
            'session_status' => $validated['session_status'],
        ];

        if (! empty($validated['token_code'])) {
            $payload['token_code'] = strtoupper($validated['token_code']);
        }

        if ($request->has('is_active')) {
            $payload['is_active'] = $request->boolean('is_active');
        }

        if ($validated['session_status'] === 'ongoing' && $quiz->end_time->isPast()) {
            $payload['start_time'] = now();
            $payload['end_time'] = now()->addHours(4);
        }

        if ($validated['session_status'] === 'completed') {
            $payload['end_time'] = now();
        }

        $quiz->update($payload);

        return back()->with('success', 'Status sesi ujian diperbarui.');
    }

    public function storeQuestion(Request $request, Quiz $quiz): RedirectResponse
    {
        $validated = $request->validate([
            'question_text' => ['required', 'string'],
            'question_image' => ['nullable', 'string', 'max:255'],
            'points' => ['required', 'integer', 'min:1', 'max:100'],
            'option_a' => ['required', 'string'],
            'option_b' => ['required', 'string'],
            'option_c' => ['nullable', 'string'],
            'option_d' => ['nullable', 'string'],
            'option_e' => ['nullable', 'string'],
            'correct_answer' => ['required', 'in:A,B,C,D,E'],
        ]);

        $selectedKey = $validated['correct_answer'];
        $selectedField = 'option_'.strtolower($selectedKey);

        if (in_array($selectedKey, ['C', 'D', 'E'], true) && blank($validated[$selectedField] ?? null)) {
            return back()
                ->withErrors(['correct_answer' => "Pilihan {$selectedKey} harus diisi jika kunci jawaban adalah {$selectedKey}."])
                ->withInput();
        }

        Question::create([
            'quiz_id' => $quiz->id,
            'question_text' => $validated['question_text'],
            'question_image' => $validated['question_image'] ?? null,
            'option_a' => $validated['option_a'],
            'option_b' => $validated['option_b'],
            'option_c' => filled($validated['option_c'] ?? null) ? $validated['option_c'] : null,
            'option_d' => filled($validated['option_d'] ?? null) ? $validated['option_d'] : null,
            'option_e' => filled($validated['option_e'] ?? null) ? $validated['option_e'] : null,
            'correct_answer' => $selectedKey,
            'points' => $validated['points'],
        ]);

        return back()->with('success', 'Soal berhasil ditambahkan ke bank soal.');
    }

    public function destroyQuestion(Question $question): RedirectResponse
    {
        $question->delete();

        return back()->with('success', 'Soal dihapus.');
    }

    public function monitor(Quiz $quiz): View
    {
        $quiz->load(['material', 'questions', 'attempts.user']);

        return view('pelatih.quiz.monitor', compact('quiz'));
    }

    public function monitorData(Quiz $quiz): JsonResponse
    {
        $totalQuestions = $quiz->questions()->count();
        $attempts = $quiz->attempts()
            ->with('user')
            ->orderByDesc('total_score')
            ->orderBy('started_at')
            ->get()
            ->map(fn (QuizAttempt $attempt) => [
                'id' => $attempt->id,
                'nama' => $attempt->user?->displayName() ?? 'Murid',
                'username' => $attempt->user?->username,
                'grade_class' => $attempt->user?->grade_class,
                'status' => $attempt->status,
                'answered_count' => $attempt->answered_count,
                'total_soal' => $totalQuestions,
                'total_score' => $attempt->total_score,
                'started_at' => $attempt->started_at?->format('H:i:s'),
                'finished_at' => $attempt->finished_at?->format('H:i:s'),
            ]);

        return response()->json([
            'session_status' => $quiz->session_status,
            'total_peserta' => $attempts->count(),
            'sedang_mengerjakan' => $attempts->where('status', 'in_progress')->count(),
            'selesai' => $attempts->whereIn('status', ['completed', 'timed_out'])->count(),
            'attempts' => $attempts->values(),
        ]);
    }

    public function studentIndex(Request $request): View
    {
        $attempts = QuizAttempt::with(['quiz.material'])
            ->where('user_id', $request->user()->id)
            ->latest('started_at')
            ->get();

        $ongoingQuizzes = Quiz::with('material')
            ->where('session_status', 'ongoing')
            ->where('is_active', true)
            ->orderByDesc('id')
            ->get();

        return view('murid.quiz.index', compact('attempts', 'ongoingQuizzes'));
    }

    public function join(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'token_code' => ['required', 'string', 'max:20'],
        ]);

        $token = strtoupper(trim($validated['token_code']));
        $quiz = Quiz::where('token_code', $token)->first();

        if (! $quiz) {
            return back()->withErrors(['token_code' => 'Kode token ujian tidak ditemukan.'])->withInput();
        }

        if (! $quiz->is_active || $quiz->session_status !== 'ongoing') {
            return back()->withErrors(['token_code' => 'Sesi ujian belum dibuka atau sudah selesai.'])->withInput();
        }

        $attempt = QuizAttempt::firstOrCreate(
            [
                'quiz_id' => $quiz->id,
                'user_id' => $request->user()->id,
            ],
            [
                'status' => 'in_progress',
                'answered_count' => 0,
                'total_score' => 0,
                'started_at' => now(),
            ]
        );

        if (in_array($attempt->status, ['completed', 'timed_out'], true)) {
            return redirect()->route('student.quizzes.result', $attempt)->with('success', 'Anda sudah menyelesaikan sesi ujian ini.');
        }

        return redirect()->route('student.quizzes.take', $attempt);
    }

    public function take(Request $request, QuizAttempt $attempt): View|RedirectResponse|Response
    {
        if ($attempt->user_id !== $request->user()->id) {
            abort(403);
        }

        if ($this->attemptIsFinished($attempt)) {
            return redirect()->route('student.quizzes.result', $attempt)
                ->with('warning', 'Ujian sudah dikumpulkan.')
                ->withHeaders($this->quizAttemptNoCacheHeaders());
        }

        $attempt->load(['quiz.questions', 'answers']);
        $answersMap = $attempt->answers->pluck('selected_option', 'question_id')->all();
        $startedAt = $attempt->started_at ?? now();
        $deadline = $startedAt->copy()->addMinutes($attempt->quiz->duration_minutes);
        $remainingSeconds = max(0, (int) now()->diffInSeconds($deadline, false));

        return response()
            ->view('murid.quiz.take', compact('attempt', 'answersMap', 'remainingSeconds'))
            ->withHeaders($this->quizAttemptNoCacheHeaders());
    }

    public function saveAnswer(Request $request, QuizAttempt $attempt): JsonResponse
    {
        if ($attempt->user_id !== $request->user()->id) {
            return response()->json(['message' => 'Forbidden'], 403);
        }

        if ($this->attemptIsFinished($attempt)) {
            return response()->json(['message' => 'Ujian sudah dikumpulkan.'], 403);
        }

        if ($attempt->quiz->session_status === 'completed') {
            return response()->json(['message' => 'Sesi ujian telah berakhir.'], 422);
        }

        $validated = $request->validate([
            'question_id' => ['required', 'exists:ms_questions,id'],
            'selected_option' => ['required', 'in:A,B,C,D,E'],
        ]);

        $question = Question::where('quiz_id', $attempt->quiz_id)
            ->where('id', $validated['question_id'])
            ->firstOrFail();

        $selectedOption = strtoupper($validated['selected_option']);
        if ($selectedOption === 'E' && blank($question->option_e)) {
            return response()->json(['message' => 'Opsi jawaban E tidak tersedia untuk soal ini.'], 422);
        }

        $isCorrect = $selectedOption === strtoupper($question->correct_answer);

        $result = DB::transaction(function () use ($attempt, $question, $selectedOption, $isCorrect) {
            $lockedAttempt = QuizAttempt::query()
                ->lockForUpdate()
                ->findOrFail($attempt->id);

            if ($this->attemptIsFinished($lockedAttempt)) {
                return null;
            }

            QuizAnswer::updateOrCreate(
                [
                    'attempt_id' => $lockedAttempt->id,
                    'question_id' => $question->id,
                ],
                [
                    'selected_option' => $selectedOption,
                    'is_correct' => $isCorrect,
                    'answered_at' => now(),
                ]
            );

            $answeredCount = QuizAnswer::where('attempt_id', $lockedAttempt->id)->count();
            $totalScore = (int) QuizAnswer::query()
                ->join('ms_questions', 'tb_quiz_answers.question_id', '=', 'ms_questions.id')
                ->where('tb_quiz_answers.attempt_id', $lockedAttempt->id)
                ->where('tb_quiz_answers.is_correct', true)
                ->sum('ms_questions.points');

            $lockedAttempt->update([
                'answered_count' => $answeredCount,
                'total_score' => $totalScore,
            ]);

            return ['answered_count' => $answeredCount, 'total_score' => $totalScore];
        });

        if ($result === null) {
            return response()->json(['message' => 'Ujian sudah dikumpulkan.'], 403);
        }

        return response()->json([
            'saved' => true,
            'answered_count' => $result['answered_count'],
        ]);
    }

    public function submitAttempt(Request $request, QuizAttempt $attempt): RedirectResponse
    {
        if ($attempt->user_id !== $request->user()->id) {
            abort(403);
        }

        if ($this->attemptIsFinished($attempt)) {
            abort(403, 'Ujian sudah dikumpulkan.');
        }

        $submitted = DB::transaction(function () use ($request, $attempt): bool {
            $lockedAttempt = QuizAttempt::query()
                ->lockForUpdate()
                ->findOrFail($attempt->id);

            if ($this->attemptIsFinished($lockedAttempt) || $lockedAttempt->status !== 'in_progress') {
                return false;
            }

            $status = $request->boolean('timed_out') ? 'timed_out' : 'completed';
            $lockedAttempt->update([
                'status' => $status,
                'finished_at' => now(),
            ]);

            return true;
        });

        if (! $submitted) {
            abort(403, 'Ujian sudah dikumpulkan.');
        }

        return redirect()->route('student.quizzes.result', $attempt)->with('success', 'Jawaban ujian telah dikumpulkan.');
    }

    public function result(Request $request, QuizAttempt $attempt): View
    {
        if ($attempt->user_id !== $request->user()->id && ! $request->user()->isPelatih()) {
            abort(403);
        }

        $attempt->load(['quiz.questions', 'answers', 'user']);

        return view('murid.quiz.result', compact('attempt'));
    }

    private function attemptIsFinished(QuizAttempt $attempt): bool
    {
        return in_array($attempt->status, ['completed', 'timed_out'], true) || $attempt->finished_at !== null;
    }

    /**
     * @return array<string, string>
     */
    private function quizAttemptNoCacheHeaders(): array
    {
        return [
            'Cache-Control' => 'no-store, no-cache, must-revalidate, max-age=0',
            'Pragma' => 'no-cache',
            'Expires' => 'Sat, 01 Jan 2000 00:00:00 GMT',
        ];
    }
}
