<?php

namespace Tests\Feature;

use App\Models\Assessment;
use App\Models\AttendanceSession;
use App\Models\Competency;
use App\Models\DutySchedule;
use App\Models\Material;
use App\Models\Quiz;
use App\Models\QuizAnswer;
use App\Models\QuizAttempt;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class RedMateTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(DatabaseSeeder::class);
    }

    public function test_public_and_guest_can_read_seven_materi_but_cannot_access_role_routes(): void
    {
        $this->get(route('home'))->assertOk()->assertSee('Alur penggunaan per peran');
        $this->get(route('materials.index'))->assertOk()->assertSee('7 Materi Kepalangmerahan')->assertSee('Gerakan Kepalangmerahan');

        $guest = User::where('role', 'guest')->firstOrFail();
        $this->actingAs($guest)
            ->get(route('materials.index'))
            ->assertOk();

        $this->actingAs($guest)
            ->get(route('coach.dashboard'))
            ->assertForbidden();

        $this->actingAs($guest)
            ->get(route('student.quizzes.index'))
            ->assertForbidden();

        $this->actingAs($guest)
            ->get(route('student.duty_schedules.index'))
            ->assertForbidden();
    }

    public function test_public_signup_creates_murid_user_in_ms_users(): void
    {
        $response = $this->post(route('register.store'), [
            'username' => 'budi01',
            'email' => 'budi@smkwikrama.sch.id',
            'grade_class' => 'X PPLG 1',
            'password' => 'password123',
            'password_confirmation' => 'password123',
        ]);

        $response->assertRedirect(route('student.dashboard'));

        $this->assertDatabaseHas('ms_users', [
            'username' => 'budi01',
            'email' => 'budi@smkwikrama.sch.id',
            'grade_class' => 'X PPLG 1',
            'role' => 'murid',
            'is_active' => true,
        ]);
    }

    public function test_login_works_with_email_or_username_and_redirects_by_role(): void
    {
        $this->post(route('login.store'), [
            'email' => 'pelatih@redmate.sch.id',
            'password' => 'password123',
        ])->assertRedirect(route('coach.dashboard'));

        $this->post(route('logout'));

        $this->post(route('login.store'), [
            'email' => 'murid01',
            'password' => 'password123',
        ])->assertRedirect(route('student.dashboard'));
    }

    public function test_pelatih_can_crud_and_restore_materi_absensi_penilaian_and_duty_schedules(): void
    {
        $pelatih = User::where('role', 'pelatih')->firstOrFail();
        $murid = User::where('role', 'murid')->firstOrFail();
        $materi = Material::roots()->firstOrFail();
        $kompetensi = Competency::firstOrFail();

        // Materi update + self-referencing sub-materi + soft delete + restore
        $this->actingAs($pelatih)
            ->put(route('coach.materials.update', $materi), [
                'material_code' => $materi->material_code,
                'title' => 'Gerakan Kepalangmerahan Revisi',
                'content' => 'Konten materi kepalangmerahan yang sudah diperbarui oleh pelatih.',
                'sort_order' => $materi->sort_order,
            ])->assertRedirect();

        $this->assertDatabaseHas('ms_materials', ['title' => 'Gerakan Kepalangmerahan Revisi']);

        $this->actingAs($pelatih)
            ->post(route('coach.materials.sub.store', $materi), [
                'material_code' => 'PMR-01.9',
                'title' => 'Sub-bab Tambahan',
                'content' => 'Pembahasan sub-bab menggunakan parent_id self-referencing.',
                'sort_order' => 9,
            ])->assertRedirect();

        $this->assertDatabaseHas('ms_materials', [
            'parent_id' => $materi->id,
            'material_code' => 'PMR-01.9',
            'title' => 'Sub-bab Tambahan',
        ]);

        $this->actingAs($pelatih)->delete(route('coach.materials.destroy', $materi))->assertRedirect();
        $this->assertSoftDeleted('ms_materials', ['id' => $materi->id]);

        $this->actingAs($pelatih)->post(route('coach.materials.restore', $materi->id))->assertRedirect();
        $this->assertDatabaseHas('ms_materials', ['id' => $materi->id, 'deleted_at' => null]);

        // Absensi create + update + soft delete + restore
        $this->actingAs($pelatih)->post(route('coach.attendances.store'), [
            'activity_type' => 'Latihan Khusus',
            'activity_points' => 20,
            'session_name' => 'Latihan Khusus Evakuasi',
            'date' => '2026-12-03',
            'location' => 'Lapangan',
            'statuses' => [$murid->id => 'present'],
        ])->assertRedirect();

        $sesi = AttendanceSession::where('session_name', 'Latihan Khusus Evakuasi')->firstOrFail();
        $this->assertDatabaseHas('tb_attendances', ['session_id' => $sesi->id, 'user_id' => $murid->id, 'status' => 'present']);

        $this->actingAs($pelatih)->put(route('coach.attendances.update', $sesi), [
            'activity_type' => 'Latihan Khusus',
            'activity_points' => 20,
            'session_name' => 'Latihan Khusus Evakuasi Revisi',
            'date' => '2026-12-03',
            'location' => 'Lapangan Utama',
            'statuses' => [$murid->id => 'excused'],
        ])->assertRedirect();

        $this->assertDatabaseHas('tb_attendances', ['session_id' => $sesi->id, 'user_id' => $murid->id, 'status' => 'excused']);

        $this->actingAs($pelatih)->delete(route('coach.attendances.destroy', $sesi))->assertRedirect();
        $this->assertSoftDeleted('tb_attendance_sessions', ['id' => $sesi->id]);

        $this->actingAs($pelatih)->post(route('coach.attendances.restore', $sesi->id))->assertRedirect();
        $this->assertDatabaseHas('tb_attendance_sessions', ['id' => $sesi->id, 'deleted_at' => null]);

        // Penilaian create + edit + soft delete + restore
        $this->actingAs($pelatih)->post(route('coach.assessments.store'), [
            'user_id' => $murid->id,
            'competency_id' => $kompetensi->id,
            'score' => 88,
            'feedback' => 'Sangat baik dalam praktik.',
            'date' => '2026-12-03',
        ])->assertRedirect();

        $nilai = Assessment::where('user_id', $murid->id)->where('score', 88)->firstOrFail();
        $this->actingAs($pelatih)->put(route('coach.assessments.update', $nilai), [
            'user_id' => $murid->id,
            'competency_id' => $kompetensi->id,
            'score' => 94,
            'feedback' => 'Revisi nilai setelah cek rubrik.',
            'date' => '2026-12-03',
        ])->assertRedirect();

        $this->assertDatabaseHas('tb_assessments', ['id' => $nilai->id, 'score' => 94, 'grade_predicate' => 'Sangat Baik']);

        $this->actingAs($pelatih)->delete(route('coach.assessments.destroy', $nilai))->assertRedirect();
        $this->assertSoftDeleted('tb_assessments', ['id' => $nilai->id]);

        $this->actingAs($pelatih)->post(route('coach.assessments.restore', $nilai->id))->assertRedirect();
        $this->assertDatabaseHas('tb_assessments', ['id' => $nilai->id, 'deleted_at' => null]);

        // Jadwal Piket (tb_duty_schedules) full CRUD
        $this->actingAs($pelatih)->post(route('coach.duty_schedules.store'), [
            'user_id' => $murid->id,
            'duty_type' => 'infirmary',
            'duty_date' => '2026-12-20',
            'start_time' => '09:00',
            'end_time' => '12:00',
            'post_assignment' => 'Ruang UKS Utama',
            'status' => 'scheduled',
            'notes' => 'Jaga istirahat pertama.',
        ])->assertRedirect(route('coach.duty_schedules.index'));

        $duty = DutySchedule::where('user_id', $murid->id)
            ->where('duty_type', 'infirmary')
            ->whereDate('duty_date', '2026-12-20')
            ->firstOrFail();

        $this->actingAs($pelatih)->put(route('coach.duty_schedules.update', $duty), [
            'user_id' => $murid->id,
            'duty_type' => 'infirmary',
            'duty_date' => '2026-12-20',
            'start_time' => '09:00',
            'end_time' => '12:30',
            'post_assignment' => 'Ruang UKS Lantai 1',
            'status' => 'present',
            'notes' => 'Hadir tepat waktu.',
        ])->assertRedirect(route('coach.duty_schedules.index'));

        $this->assertDatabaseHas('tb_duty_schedules', [
            'id' => $duty->id,
            'post_assignment' => 'Ruang UKS Lantai 1',
            'status' => 'present',
        ]);

        $this->actingAs($pelatih)->delete(route('coach.duty_schedules.destroy', $duty))->assertRedirect(route('coach.duty_schedules.index'));
        $this->assertDatabaseMissing('tb_duty_schedules', ['id' => $duty->id]);
    }

    public function test_murid_quiz_is_idempotent_and_visible_on_pelatih_live_monitor(): void
    {
        $murid = User::where('role', 'murid')->firstOrFail();
        $pelatih = User::where('role', 'pelatih')->firstOrFail();
        $quiz = Quiz::where('token_code', 'PMR2026')->firstOrFail();

        $this->actingAs($murid)
            ->post(route('student.quizzes.join'), ['token_code' => 'PMR2026'])
            ->assertRedirect();

        $attempt = QuizAttempt::where('quiz_id', $quiz->id)
            ->where('user_id', $murid->id)
            ->firstOrFail();

        $question = $quiz->questions()->firstOrFail();
        $wrongLetter = collect(['A', 'B', 'C', 'D'])->first(fn (string $opt) => $opt !== $question->correct_answer);
        $rightLetter = $question->correct_answer;

        // First answer (wrong)
        $this->actingAs($murid)
            ->postJson(route('student.quizzes.answer', $attempt), [
                'question_id' => $question->id,
                'selected_option' => $wrongLetter,
            ])
            ->assertOk()
            ->assertJson(['saved' => true, 'answered_count' => 1]);

        // Change answer to right option -> must update existing row, not duplicate
        $this->actingAs($murid)
            ->postJson(route('student.quizzes.answer', $attempt), [
                'question_id' => $question->id,
                'selected_option' => $rightLetter,
            ])
            ->assertOk()
            ->assertJson(['saved' => true, 'answered_count' => 1]);

        $this->assertSame(1, QuizAnswer::where('attempt_id', $attempt->id)->count());
        $this->assertSame($question->points, $attempt->fresh()->total_score);

        // Pelatih live monitor endpoint sees progress
        $this->actingAs($pelatih)
            ->getJson(route('coach.quizzes.monitor.data', $quiz))
            ->assertOk()
            ->assertJsonPath('total_peserta', 1)
            ->assertJsonPath('attempts.0.answered_count', 1)
            ->assertJsonPath('attempts.0.total_score', $question->points);

        // Murid submits quiz
        $this->actingAs($murid)
            ->post(route('student.quizzes.submit', $attempt))
            ->assertRedirect(route('student.quizzes.result', $attempt));

        $this->assertSame('completed', $attempt->fresh()->status);
    }

    public function test_all_screens_render_cleanly_for_each_role(): void
    {
        $pelatih = User::where('role', 'pelatih')->firstOrFail();
        $murid = User::where('role', 'murid')->firstOrFail();
        $materi = Material::roots()->firstOrFail();
        $sesi = AttendanceSession::firstOrFail();
        $nilai = Assessment::firstOrFail();
        $quiz = Quiz::firstOrFail();
        $duty = DutySchedule::firstOrFail();

        // Public
        $this->get(route('home'))->assertOk();
        $this->get(route('login'))->assertOk();
        $this->get(route('register'))->assertOk();
        $this->get(route('materials.index'))->assertOk();
        $this->get(route('materials.show', $materi))->assertOk();

        // Murid
        $this->actingAs($murid)->get(route('student.dashboard'))->assertOk();
        $this->actingAs($murid)->get(route('student.attendances.index'))->assertOk();
        $this->actingAs($murid)->get(route('student.duty_schedules.index'))->assertOk();
        $this->actingAs($murid)->get(route('student.assessments.index'))->assertOk();
        $this->actingAs($murid)->get(route('student.quizzes.index'))->assertOk();

        // Pelatih
        $this->actingAs($pelatih)->get(route('coach.dashboard'))->assertOk();
        $this->actingAs($pelatih)->get(route('coach.materials.index'))->assertOk();
        $this->actingAs($pelatih)->get(route('coach.materials.create'))->assertOk();
        $this->actingAs($pelatih)->get(route('coach.materials.edit', $materi))->assertOk();
        $this->actingAs($pelatih)->get(route('coach.attendances.index'))->assertOk();
        $this->actingAs($pelatih)->get(route('coach.attendances.edit', $sesi))->assertOk();
        $this->actingAs($pelatih)->get(route('coach.duty_schedules.index'))->assertOk();
        $this->actingAs($pelatih)->get(route('coach.duty_schedules.edit', $duty))->assertOk();
        $this->actingAs($pelatih)->get(route('coach.assessments.index'))->assertOk();
        $this->actingAs($pelatih)->get(route('coach.assessments.edit', $nilai))->assertOk();
        $this->actingAs($pelatih)->get(route('coach.quizzes.index'))->assertOk();
        $this->actingAs($pelatih)->get(route('coach.quizzes.show', $quiz))->assertOk();
        $this->actingAs($pelatih)->get(route('coach.quizzes.monitor', $quiz))->assertOk();
        $this->actingAs($pelatih)->get(route('coach.users.index'))->assertOk();
    }

    public function test_pelatih_can_crud_and_restore_master_users(): void
    {
        $pelatih = User::where('role', 'pelatih')->firstOrFail();

        $this->actingAs($pelatih)->post(route('coach.users.store'), [
            'username' => 'anggota_baru',
            'email' => 'anggota.baru@sekolah.sch.id',
            'password' => 'password123',
            'role' => 'murid',
            'grade_class' => 'Kelas VIII-B',
            'is_active' => '1',
        ])->assertRedirect(route('coach.users.index'));

        $created = User::where('username', 'anggota_baru')->firstOrFail();

        $this->actingAs($pelatih)->get(route('coach.users.edit', $created))->assertOk();

        $this->actingAs($pelatih)->put(route('coach.users.update', $created), [
            'username' => 'anggota_baru',
            'email' => 'anggota.baru@sekolah.sch.id',
            'role' => 'murid',
            'grade_class' => 'Kelas IX-A',
            'is_active' => '0',
        ])->assertRedirect(route('coach.users.index'));

        $this->assertDatabaseHas('ms_users', [
            'id' => $created->id,
            'grade_class' => 'Kelas IX-A',
            'is_active' => false,
        ]);

        $this->actingAs($pelatih)->delete(route('coach.users.destroy', $created))->assertRedirect(route('coach.users.index'));
        $this->assertSoftDeleted('ms_users', ['id' => $created->id]);

        $this->actingAs($pelatih)->post(route('coach.users.restore', $created->id))->assertRedirect(route('coach.users.index'));
        $this->assertDatabaseHas('ms_users', ['id' => $created->id, 'deleted_at' => null]);
    }

    public function test_coach_can_export_excel_and_pdf_reports_while_students_are_forbidden(): void
    {
        $pelatih = User::where('role', 'pelatih')->firstOrFail();
        $murid = User::where('role', 'murid')->firstOrFail();
        $quiz = Quiz::firstOrFail();

        $this->actingAs($murid)->get(route('coach.attendances.export.excel'))->assertForbidden();
        $this->actingAs($murid)->get(route('coach.assessments.export.pdf'))->assertForbidden();

        $this->actingAs($pelatih)->get(route('coach.attendances.export.excel'))->assertOk();
        $this->actingAs($pelatih)->get(route('coach.attendances.export.pdf'))->assertOk();
        $this->actingAs($pelatih)->get(route('coach.assessments.export.excel'))->assertOk();
        $this->actingAs($pelatih)->get(route('coach.assessments.export.pdf'))->assertOk();
        $this->actingAs($pelatih)->get(route('coach.quizzes.export.excel', $quiz))->assertOk();
        $this->actingAs($pelatih)->get(route('coach.quizzes.export.pdf', $quiz))->assertOk();
    }

    public function test_ceremony_duty_allows_null_times_and_dynamic_question_options_work(): void
    {
        $pelatih = User::where('role', 'pelatih')->firstOrFail();
        $murid = User::where('role', 'murid')->firstOrFail();
        $quiz = Quiz::where('token_code', 'PMR2026')->firstOrFail();

        // Revisi 1: Upacara clears start_time & end_time and hides time range
        $this->actingAs($pelatih)->post(route('coach.duty_schedules.store'), [
            'user_id' => $murid->id,
            'duty_type' => 'ceremony',
            'duty_date' => '2026-12-28',
            'start_time' => '07:00',
            'end_time' => '08:30',
            'post_assignment' => 'Lapangan Upacara',
            'status' => 'scheduled',
        ])->assertRedirect(route('coach.duty_schedules.index'));

        $ceremony = DutySchedule::where('user_id', $murid->id)
            ->where('duty_type', 'ceremony')
            ->whereDate('duty_date', '2026-12-28')
            ->firstOrFail();

        $this->assertNull($ceremony->start_time);
        $this->assertNull($ceremony->end_time);
        $this->assertNull($ceremony->timeRangeLabel());

        // Revisi 3: Two-option question (A & B only) succeeds; empty C with key C fails
        $this->actingAs($pelatih)->post(route('coach.quizzes.questions.store', $quiz), [
            'question_text' => 'Pertanyaan uji dua opsi?',
            'points' => 10,
            'option_a' => 'Benar',
            'option_b' => 'Salah',
            'correct_answer' => 'C',
        ])->assertSessionHasErrors('correct_answer');

        $this->actingAs($pelatih)->post(route('coach.quizzes.questions.store', $quiz), [
            'question_text' => 'Apakah prinsip dasar berjumlah tujuh?',
            'points' => 10,
            'option_a' => 'Ya',
            'option_b' => 'Tidak',
            'correct_answer' => 'A',
        ])->assertRedirect();

        $twoOptionQuestion = $quiz->questions()->where('question_text', 'Apakah prinsip dasar berjumlah tujuh?')->firstOrFail();
        $this->assertSame(['A' => 'Ya', 'B' => 'Tidak'], $twoOptionQuestion->optionsArray());

        // Coach show page renders dynamic "+ Tambah Pilihan" & student take view renders cleanly
        $this->actingAs($pelatih)
            ->get(route('coach.quizzes.show', $quiz))
            ->assertOk()
            ->assertSee('+ Tambah Pilihan');

        $this->actingAs($murid)
            ->post(route('student.quizzes.join'), ['token_code' => 'PMR2026'])
            ->assertRedirect();

        $attempt = QuizAttempt::where('quiz_id', $quiz->id)->where('user_id', $murid->id)->firstOrFail();
        $this->actingAs($murid)
            ->get(route('student.quizzes.take', $attempt))
            ->assertOk()
            ->assertHeader('Cache-Control', 'no-store, no-cache, must-revalidate, max-age=0')
            ->assertHeader('Pragma', 'no-cache')
            ->assertHeader('Expires', 'Sat, 01 Jan 2000 00:00:00 GMT')
            ->assertSee('Apakah prinsip dasar berjumlah tujuh?')
            ->assertSee('break-words');
    }

    public function test_completed_quiz_attempt_cannot_be_reopened_saved_or_submitted(): void
    {
        $murid = User::where('role', 'murid')->firstOrFail();
        $quiz = Quiz::where('token_code', 'PMR2026')->firstOrFail();
        $question = $quiz->questions()->firstOrFail();
        $attempt = QuizAttempt::create([
            'quiz_id' => $quiz->id,
            'user_id' => $murid->id,
            'status' => 'in_progress',
            'answered_count' => 0,
            'total_score' => 0,
            'started_at' => now(),
        ]);

        $this->actingAs($murid)
            ->postJson(route('student.quizzes.answer', $attempt), [
                'question_id' => $question->id,
                'selected_option' => 'A',
            ])
            ->assertOk();

        $savedAnswer = QuizAnswer::where('attempt_id', $attempt->id)
            ->where('question_id', $question->id)
            ->firstOrFail();
        $attempt->update(['status' => 'completed', 'finished_at' => now()]);

        $this->get(route('student.quizzes.take', $attempt))
            ->assertRedirect(route('student.quizzes.result', $attempt))
            ->assertSessionHas('warning', 'Ujian sudah dikumpulkan.');

        $this->get(route('student.quizzes.result', $attempt))
            ->assertOk()
            ->assertSee('Ujian sudah dikumpulkan.');

        $this->postJson(route('student.quizzes.answer', $attempt), [
            'question_id' => $question->id,
            'selected_option' => $savedAnswer->selected_option === 'A' ? 'B' : 'A',
        ])
            ->assertForbidden()
            ->assertJson(['message' => 'Ujian sudah dikumpulkan.']);

        $this->post(route('student.quizzes.submit', $attempt))
            ->assertForbidden();

        $this->assertDatabaseHas('tb_quiz_answers', [
            'id' => $savedAnswer->id,
            'selected_option' => $savedAnswer->selected_option,
        ]);
        $this->assertDatabaseHas('tb_quiz_attempts', [
            'id' => $attempt->id,
            'status' => 'completed',
        ]);
    }

    public function test_quiz_attempt_with_finished_at_cannot_be_saved_even_if_status_is_in_progress(): void
    {
        $murid = User::where('role', 'murid')->firstOrFail();
        $quiz = Quiz::where('token_code', 'PMR2026')->firstOrFail();
        $question = $quiz->questions()->firstOrFail();
        $attempt = QuizAttempt::create([
            'quiz_id' => $quiz->id,
            'user_id' => $murid->id,
            'status' => 'in_progress',
            'answered_count' => 0,
            'total_score' => 0,
            'started_at' => now(),
            'finished_at' => now(),
        ]);

        $this->actingAs($murid)
            ->postJson(route('student.quizzes.answer', $attempt), [
                'question_id' => $question->id,
                'selected_option' => 'A',
            ])
            ->assertForbidden()
            ->assertJson(['message' => 'Ujian sudah dikumpulkan.']);

        $this->assertDatabaseMissing('tb_quiz_answers', [
            'attempt_id' => $attempt->id,
            'question_id' => $question->id,
        ]);
    }
}
