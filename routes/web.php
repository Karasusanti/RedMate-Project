<?php

use App\Http\Controllers\AssessmentController;
use App\Http\Controllers\AttendanceController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\DutyScheduleController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\MaterialController;
use App\Http\Controllers\QuizController;
use App\Http\Controllers\ReportExportController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

// Public & Guest Read-Only Routes
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/materials', [MaterialController::class, 'index'])->name('materials.index');
Route::get('/materials/{material}', [MaterialController::class, 'show'])->name('materials.show');

// Auth Routes
Route::middleware('guest')->group(function () {
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register'])->name('register.store');

    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.store');
});

Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    Route::get('/dashboard', function () {
        return match (auth()->user()->role) {
            'pelatih' => redirect()->route('coach.dashboard'),
            'murid' => redirect()->route('student.dashboard'),
            default => redirect()->route('materials.index'),
        };
    })->name('dashboard');
});

// Student Routes (role:murid)
Route::middleware(['auth', 'role:murid'])->prefix('student')->name('student.')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'student'])->name('dashboard');
    Route::post('/materials/sub/{subMaterial}/progress', [MaterialController::class, 'toggleProgress'])->name('materials.progress');

    Route::get('/attendances', [AttendanceController::class, 'studentIndex'])->name('attendances.index');
    Route::get('/duty-schedules', [DutyScheduleController::class, 'studentIndex'])->name('duty_schedules.index');
    Route::get('/assessments', [AssessmentController::class, 'studentIndex'])->name('assessments.index');

    Route::get('/quizzes', [QuizController::class, 'studentIndex'])->name('quizzes.index');
    Route::post('/quizzes/join', [QuizController::class, 'join'])->name('quizzes.join');
    Route::get('/quizzes/attempts/{attempt}', [QuizController::class, 'take'])->name('quizzes.take');
    Route::post('/quizzes/attempts/{attempt}/answer', [QuizController::class, 'saveAnswer'])->name('quizzes.answer');
    Route::post('/quizzes/attempts/{attempt}/submit', [QuizController::class, 'submitAttempt'])->name('quizzes.submit');
    Route::get('/quizzes/attempts/{attempt}/result', [QuizController::class, 'result'])->name('quizzes.result');
});

// Coach Routes (role:pelatih)
Route::middleware(['auth', 'role:pelatih'])->prefix('coach')->name('coach.')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'coach'])->name('dashboard');

    // Master Users (ms_users — CRUD Master without outgoing FK)
    Route::get('/users', [UserController::class, 'index'])->name('users.index');
    Route::post('/users', [UserController::class, 'store'])->name('users.store');
    Route::get('/users/{user}/edit', [UserController::class, 'edit'])->name('users.edit');
    Route::put('/users/{user}', [UserController::class, 'update'])->name('users.update');
    Route::delete('/users/{user}', [UserController::class, 'destroy'])->name('users.destroy');
    Route::post('/users/{id}/restore', [UserController::class, 'restore'])->name('users.restore');

    // Materials + Sub-Materials (parent_id) + Attachments + SoftDeletes Restore
    Route::get('/materials', [MaterialController::class, 'manage'])->name('materials.index');
    Route::get('/materials/create', [MaterialController::class, 'create'])->name('materials.create');
    Route::post('/materials', [MaterialController::class, 'store'])->name('materials.store');
    Route::get('/materials/{material}/edit', [MaterialController::class, 'edit'])->name('materials.edit');
    Route::put('/materials/{material}', [MaterialController::class, 'update'])->name('materials.update');
    Route::delete('/materials/{material}', [MaterialController::class, 'destroy'])->name('materials.destroy');
    Route::post('/materials/{id}/restore', [MaterialController::class, 'restore'])->name('materials.restore');
    Route::post('/materials/{material}/sub', [MaterialController::class, 'storeSubMaterial'])->name('materials.sub.store');
    Route::delete('/materials/sub/{subMaterial}', [MaterialController::class, 'destroySubMaterial'])->name('materials.sub.destroy');
    Route::post('/materials/{material}/attachments', [MaterialController::class, 'storeAttachment'])->name('materials.attachments.store');
    Route::delete('/materials/attachments/{attachment}', [MaterialController::class, 'destroyAttachment'])->name('materials.attachments.destroy');

    // Attendance Sessions & Attendances Full CRUD + Restore
    Route::get('/attendances', [AttendanceController::class, 'index'])->name('attendances.index');
    Route::post('/attendances', [AttendanceController::class, 'store'])->name('attendances.store');
    Route::get('/attendances/{session}/edit', [AttendanceController::class, 'edit'])->name('attendances.edit');
    Route::put('/attendances/{session}', [AttendanceController::class, 'update'])->name('attendances.update');
    Route::delete('/attendances/{session}', [AttendanceController::class, 'destroy'])->name('attendances.destroy');
    Route::post('/attendances/{id}/restore', [AttendanceController::class, 'restore'])->name('attendances.restore');
    Route::get('/attendances/export/excel', [ReportExportController::class, 'exportAttendancesExcel'])->name('attendances.export.excel');
    Route::get('/attendances/export/pdf', [ReportExportController::class, 'exportAttendancesPdf'])->name('attendances.export.pdf');

    // Duty Schedules (tb_duty_schedules) Full CRUD
    Route::get('/duty-schedules', [DutyScheduleController::class, 'index'])->name('duty_schedules.index');
    Route::post('/duty-schedules', [DutyScheduleController::class, 'store'])->name('duty_schedules.store');
    Route::get('/duty-schedules/{dutySchedule}/edit', [DutyScheduleController::class, 'edit'])->name('duty_schedules.edit');
    Route::put('/duty-schedules/{dutySchedule}', [DutyScheduleController::class, 'update'])->name('duty_schedules.update');
    Route::delete('/duty-schedules/{dutySchedule}', [DutyScheduleController::class, 'destroy'])->name('duty_schedules.destroy');

    // Assessments Full CRUD + Restore
    Route::get('/assessments', [AssessmentController::class, 'index'])->name('assessments.index');
    Route::post('/assessments', [AssessmentController::class, 'store'])->name('assessments.store');
    Route::get('/assessments/{assessment}/edit', [AssessmentController::class, 'edit'])->name('assessments.edit');
    Route::put('/assessments/{assessment}', [AssessmentController::class, 'update'])->name('assessments.update');
    Route::delete('/assessments/{assessment}', [AssessmentController::class, 'destroy'])->name('assessments.destroy');
    Route::post('/assessments/{id}/restore', [AssessmentController::class, 'restore'])->name('assessments.restore');
    Route::get('/assessments/export/excel', [ReportExportController::class, 'exportAssessmentsExcel'])->name('assessments.export.excel');
    Route::get('/assessments/export/pdf', [ReportExportController::class, 'exportAssessmentsPdf'])->name('assessments.export.pdf');

    // Quizzes  & Live Monitor (ms_quizzes + ms_questions)
    Route::get('/quizzes', [QuizController::class, 'index'])->name('quizzes.index');
    Route::post('/quizzes', [QuizController::class, 'store'])->name('quizzes.store');
    Route::get('/quizzes/{quiz}', [QuizController::class, 'show'])->name('quizzes.show');
    Route::patch('/quizzes/{quiz}/status', [QuizController::class, 'updateStatus'])->name('quizzes.status');
    Route::post('/quizzes/{quiz}/questions', [QuizController::class, 'storeQuestion'])->name('quizzes.questions.store');
    Route::delete('/quizzes/questions/{question}', [QuizController::class, 'destroyQuestion'])->name('quizzes.questions.destroy');
    Route::get('/quizzes/{quiz}/monitor', [QuizController::class, 'monitor'])->name('quizzes.monitor');
    Route::get('/quizzes/{quiz}/monitor-data', [QuizController::class, 'monitorData'])->name('quizzes.monitor.data');
    Route::get('/quizzes/{quiz}/export/excel', [ReportExportController::class, 'exportQuizExcel'])->name('quizzes.export.excel');
    Route::get('/quizzes/{quiz}/export/pdf', [ReportExportController::class, 'exportQuizPdf'])->name('quizzes.export.pdf');
    Route::get('/quizzes/attempts/{attempt}/result', [QuizController::class, 'result'])->name('quizzes.result');
});
