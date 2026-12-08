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
        $this->get(route('materi.index'))->assertOk()->assertSee('7 Materi Kepalangmerahan')->assertSee('Gerakan Kepalangmerahan');

        $guest = User::where('role', 'guest')->firstOrFail();
        $this->actingAs($guest)
            ->get(route('materi.index'))
            ->assertOk();

        $this->actingAs($guest)
            ->get(route('pelatih.dashboard'))
            ->assertForbidden();

        $this->actingAs($guest)
            ->get(route('murid.quiz.index'))
            ->assertForbidden();

        $this->actingAs($guest)
            ->get(route('murid.piket.index'))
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

        $response->assertRedirect(route('murid.dashboard'));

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
        ])->assertRedirect(route('pelatih.dashboard'));

        $this->post(route('logout'));

        $this->post(route('login.store'), [
            'email' => 'murid01',
            'password' => 'password123',
        ])->assertRedirect(route('murid.dashboard'));
    }

    public function test_pelatih_can_crud_and_restore_materi_absensi_penilaian_and_duty_schedules(): void
    {
        $pelatih = User::where('role', 'pelatih')->firstOrFail();
        $murid = User::where('role', 'murid')->firstOrFail();
        $materi = Material::roots()->firstOrFail();
        $kompetensi = Competency::firstOrFail();

        // Materi update + self-referencing sub-materi + soft delete + restore
        $this->actingAs($pelatih)
            ->put(route('pelatih.materi.update', $materi), [
                'material_code' => $materi->material_code,
                'title' => 'Gerakan Kepalangmerahan Revisi',
                'content' => 'Konten materi kepalangmerahan yang sudah diperbarui oleh pelatih.',
                'sort_order' => $materi->sort_order,
            ])->assertRedirect();

        $this->assertDatabaseHas('ms_materials', ['title' => 'Gerakan Kepalangmerahan Revisi']);

        $this->actingAs($pelatih)
            ->post(route('pelatih.materi.sub.store', $materi), [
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

        $this->actingAs($pelatih)->delete(route('pelatih.materi.destroy', $materi))->assertRedirect();
        $this->assertSoftDeleted('ms_materials', ['id' => $materi->id]);

        $this->actingAs($pelatih)->post(route('pelatih.materi.restore', $materi->id))->assertRedirect();
        $this->assertDatabaseHas('ms_materials', ['id' => $materi->id, 'deleted_at' => null]);

        // Absensi create + update + soft delete + restore
        $this->actingAs($pelatih)->post(route('pelatih.absensi.store'), [
            'activity_type' => 'Latihan Khusus',
            'activity_points' => 20,
            'session_name' => 'Latihan Khusus Evakuasi',
            'date' => '2026-12-03',
            'location' => 'Lapangan',
            'statuses' => [$murid->id => 'present'],
        ])->assertRedirect();

        $sesi = AttendanceSession::where('session_name', 'Latihan Khusus Evakuasi')->firstOrFail();
        $this->assertDatabaseHas('tb_attendances', ['session_id' => $sesi->id, 'user_id' => $murid->id, 'status' => 'present']);

        $this->actingAs($pelatih)->put(route('pelatih.absensi.update', $sesi), [
            'activity_type' => 'Latihan Khusus',
            'activity_points' => 20,
            'session_name' => 'Latihan Khusus Evakuasi Revisi',
            'date' => '2026-12-03',
            'location' => 'Lapangan Utama',
            'statuses' => [$murid->id => 'excused'],
        ])->assertRedirect();

        $this->assertDatabaseHas('tb_attendances', ['session_id' => $sesi->id, 'user_id' => $murid->id, 'status' => 'excused']);

        $this->actingAs($pelatih)->delete(route('pelatih.absensi.destroy', $sesi))->assertRedirect();
        $this->assertSoftDeleted('tb_attendance_sessions', ['id' => $sesi->id]);

        $this->actingAs($pelatih)->post(route('pelatih.absensi.restore', $sesi->id))->assertRedirect();
        $this->assertDatabaseHas('tb_attendance_sessions', ['id' => $sesi->id, 'deleted_at' => null]);

        // Penilaian create + edit + soft delete + restore
        $this->actingAs($pelatih)->post(route('pelatih.penilaian.store'), [
            'user_id' => $murid->id,
            'competency_id' => $kompetensi->id,
            'score' => 88,
            'feedback' => 'Sangat baik dalam praktik.',
            'date' => '2026-12-03',
        ])->assertRedirect();

        $nilai = Assessment::where('user_id', $murid->id)->where('score', 88)->firstOrFail();
        $this->actingAs($pelatih)->put(route('pelatih.penilaian.update', $nilai), [
            'user_id' => $murid->id,
            'competency_id' => $kompetensi->id,
            'score' => 94,
            'feedback' => 'Revisi nilai setelah cek rubrik.',
            'date' => '2026-12-03',
        ])->assertRedirect();

        $this->assertDatabaseHas('tb_assessments', ['id' => $nilai->id, 'score' => 94, 'grade_predicate' => 'Sangat Baik']);

        $this->actingAs($pelatih)->delete(route('pelatih.penilaian.destroy', $nilai))->assertRedirect();
        $this->assertSoftDeleted('tb_assessments', ['id' => $nilai->id]);

        $this->actingAs($pelatih)->post(route('pelatih.penilaian.restore', $nilai->id))->assertRedirect();
        $this->assertDatabaseHas('tb_assessments', ['id' => $nilai->id, 'deleted_at' => null]);

        // Jadwal Piket (tb_duty_schedules) full CRUD
        $this->actingAs($pelatih)->post(route('pelatih.piket.store'), [
            'user_id' => $murid->id,
            'duty_type' => 'infirmary',
            'duty_date' => '2026-12-20',
            'start_time' => '09:00',
            'end_time' => '12:00',
            'post_assignment' => 'Ruang UKS Utama',
            'status' => 'scheduled',
            'notes' => 'Jaga istirahat pertama.',
        ])->assertRedirect(route('pelatih.piket.index'));

        $duty = DutySchedule::where('user_id', $murid->id)
            ->where('duty_type', 'infirmary')
            ->whereDate('duty_date', '2026-12-20')
            ->firstOrFail();

        $this->actingAs($pelatih)->put(route('pelatih.piket.update', $duty), [
            'user_id' => $murid->id,
            'duty_type' => 'infirmary',
            'duty_date' => '2026-12-20',
            'start_time' => '09:00',
            'end_time' => '12:30',
            'post_assignment' => 'Ruang UKS Lantai 1',
            'status' => 'present',
            'notes' => 'Hadir tepat waktu.',
        ])->assertRedirect(route('pelatih.piket.index'));

        $this->assertDatabaseHas('tb_duty_schedules', [
            'id' => $duty->id,
            'post_assignment' => 'Ruang UKS Lantai 1',
            'status' => 'present',
        ]);

        $this->actingAs($pelatih)->delete(route('pelatih.piket.destroy', $duty))->assertRedirect(route('pelatih.piket.index'));
        $this->assertDatabaseMissing('tb_duty_schedules', ['id' => $duty->id]);
    }

    public function test_murid_quiz_is_idempotent_and_visible_on_pelatih_live_monitor(): void
    {
        $murid = User::where('role', 'murid')->firstOrFail();
        $pelatih = User::where('role', 'pelatih')->firstOrFail();
        $quiz = Quiz::where('token_code', 'PMR2026')->firstOrFail();

        $this->actingAs($murid)
            ->post(route('murid.quiz.join'), ['token_code' => 'PMR2026'])
            ->assertRedirect();

        $attempt = QuizAttempt::where('quiz_id', $quiz->id)
            ->where('user_id', $murid->id)
            ->firstOrFail();

        $question = $quiz->questions()->firstOrFail();
        $wrongLetter = collect(['A', 'B', 'C', 'D'])->first(fn (string $opt) => $opt !== $question->correct_answer);
        $rightLetter = $question->correct_answer;

        // First answer (wrong)
        $this->actingAs($murid)
            ->postJson(route('murid.quiz.answer', $attempt), [
                'question_id' => $question->id,
                'selected_option' => $wrongLetter,
            ])
            ->assertOk()
            ->assertJson(['saved' => true, 'answered_count' => 1]);

        // Change answer to right option -> must update existing row, not duplicate
        $this->actingAs($murid)
            ->postJson(route('murid.quiz.answer', $attempt), [
                'question_id' => $question->id,
                'selected_option' => $rightLetter,
            ])
            ->assertOk()
            ->assertJson(['saved' => true, 'answered_count' => 1]);

        $this->assertSame(1, QuizAnswer::where('attempt_id', $attempt->id)->count());
        $this->assertSame($question->points, $attempt->fresh()->total_score);

        // Pelatih live monitor endpoint sees progress
        $this->actingAs($pelatih)
            ->getJson(route('pelatih.quiz.monitor.data', $quiz))
            ->assertOk()
            ->assertJsonPath('total_peserta', 1)
            ->assertJsonPath('attempts.0.answered_count', 1)
            ->assertJsonPath('attempts.0.total_score', $question->points);

        // Murid submits quiz
        $this->actingAs($murid)
            ->post(route('murid.quiz.submit', $attempt))
            ->assertRedirect(route('murid.quiz.result', $attempt));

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
        $this->get(route('materi.index'))->assertOk();
        $this->get(route('materi.show', $materi))->assertOk();

        // Murid
        $this->actingAs($murid)->get(route('murid.dashboard'))->assertOk();
        $this->actingAs($murid)->get(route('murid.absensi.index'))->assertOk();
        $this->actingAs($murid)->get(route('murid.piket.index'))->assertOk();
        $this->actingAs($murid)->get(route('murid.penilaian.index'))->assertOk();
        $this->actingAs($murid)->get(route('murid.quiz.index'))->assertOk();

        // Pelatih
        $this->actingAs($pelatih)->get(route('pelatih.dashboard'))->assertOk();
        $this->actingAs($pelatih)->get(route('pelatih.materi.index'))->assertOk();
        $this->actingAs($pelatih)->get(route('pelatih.materi.create'))->assertOk();
        $this->actingAs($pelatih)->get(route('pelatih.materi.edit', $materi))->assertOk();
        $this->actingAs($pelatih)->get(route('pelatih.absensi.index'))->assertOk();
        $this->actingAs($pelatih)->get(route('pelatih.absensi.edit', $sesi))->assertOk();
        $this->actingAs($pelatih)->get(route('pelatih.piket.index'))->assertOk();
        $this->actingAs($pelatih)->get(route('pelatih.piket.edit', $duty))->assertOk();
        $this->actingAs($pelatih)->get(route('pelatih.penilaian.index'))->assertOk();
        $this->actingAs($pelatih)->get(route('pelatih.penilaian.edit', $nilai))->assertOk();
        $this->actingAs($pelatih)->get(route('pelatih.quiz.index'))->assertOk();
        $this->actingAs($pelatih)->get(route('pelatih.quiz.show', $quiz))->assertOk();
        $this->actingAs($pelatih)->get(route('pelatih.quiz.monitor', $quiz))->assertOk();
    }
}
