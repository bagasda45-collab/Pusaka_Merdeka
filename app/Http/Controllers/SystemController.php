<?php

namespace App\Http\Controllers;

use App\Models\AssignmentSubmission;
use App\Models\AuditLog;
use App\Models\Game;
use App\Models\GameSession;
use App\Models\Level;
use App\Models\Material;
use App\Models\QuizAttempt;
use App\Models\Role;
use App\Models\Setting;
use App\Models\User;
use App\Services\AuditLogService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class SystemController extends Controller
{
    public function analytics(): View
    {
        $muridRoleId = Role::where('name', Role::MURID)->value('id');
        $guruRoleId = Role::where('name', Role::GURU)->value('id');

        $totalStudents = User::where('role_id', $muridRoleId)->count();
        $totalTeachers = User::where('role_id', $guruRoleId)->count();
        $publishedMaterials = Material::where('is_published', true)->count();
        $completedMaterialsCount = DB::table('material_progress')->whereNotNull('completed_at')->count();

        $quizAttemptsCount = QuizAttempt::whereNotNull('submitted_at')->count();
        $avgQuizScore = round((float) (QuizAttempt::whereNotNull('submitted_at')->avg('score') ?? 0), 1);
        $avgAssignmentScore = round((float) (AssignmentSubmission::whereNotNull('score')->avg('score') ?? 0), 1);
        $totalSubmissions = AssignmentSubmission::count();

        $gamesBreakdown = Game::withCount([
            'sessions',
            'sessions as wins_count' => fn ($q) => $q->where('is_won', true),
        ])->orderBy('id')->get();

        $detectiveSolved = DB::table('detective_sessions')->whereNotNull('completed_at')->count();
        $questBossWins = DB::table('quest_player_progress')->where('boss_defeated', true)->count();

        $levels = Level::orderBy('min_xp')->get();
        $xpRows = DB::table('student_xp')->get();
        $xpByUser = $xpRows->pluck('total_xp', 'user_id');
        $coinsByUser = DB::table('student_coins')->pluck('balance', 'user_id');

        $levelDistribution = $levels->map(function (Level $level, int $idx) use ($levels, $xpRows) {
            $nextMin = $levels->get($idx + 1)?->min_xp;

            return [
                'name' => $level->name,
                'min_xp' => $level->min_xp,
                'count' => $xpRows->filter(fn ($row) => (int) $row->total_xp >= $level->min_xp && ($nextMin === null || (int) $row->total_xp < $nextMin))->count(),
            ];
        });

        $topStudents = User::where('role_id', $muridRoleId)->with('classes')->get()
            ->map(function (User $u) use ($xpByUser, $coinsByUser) {
                $u->total_xp_value = (int) $xpByUser->get($u->id, 0);
                $u->coin_balance_value = (int) $coinsByUser->get($u->id, 0);

                return $u;
            })->sortByDesc('total_xp_value')->take(10)->values();

        return view('admin.analytics.index', compact(
            'totalStudents', 'totalTeachers', 'publishedMaterials', 'completedMaterialsCount',
            'quizAttemptsCount', 'avgQuizScore', 'avgAssignmentScore', 'totalSubmissions',
            'gamesBreakdown', 'detectiveSolved', 'questBossWins', 'levelDistribution', 'topStudents'
        ));
    }

    public function exportAnalyticsCsv(Request $request, AuditLogService $audit): StreamedResponse
    {
        $muridRoleId = Role::where('name', Role::MURID)->value('id');
        $students = User::where('role_id', $muridRoleId)->with('classes')->orderBy('name')->get();

        $audit->record('analytics.exported', 'Admin mengekspor laporan CSV perkembangan seluruh murid.', $request->user(), 'Report', null, [], $request);

        return response()->streamDownload(function () use ($students) {
            $out = fopen('php://output', 'w');
            fwrite($out, "\xEF\xBB\xBF");
            fputcsv($out, ['Nama Murid', 'Email', 'Kelas', 'Materi Selesai', 'Rata-rata Kuis (Akademik)', 'Rata-rata Tugas (Akademik)', 'Total XP (Gamifikasi)', 'Koin Virtual', 'Sesi Game Menang']);

            foreach ($students as $student) {
                fputcsv($out, [
                    $student->name,
                    $student->email,
                    $student->classes->pluck('name')->implode(', ') ?: '-',
                    DB::table('material_progress')->where('user_id', $student->id)->whereNotNull('completed_at')->count(),
                    round((float) (QuizAttempt::where('user_id', $student->id)->whereNotNull('submitted_at')->avg('score') ?? 0), 1),
                    round((float) (AssignmentSubmission::where('user_id', $student->id)->whereNotNull('score')->avg('score') ?? 0), 1),
                    (int) (DB::table('student_xp')->where('user_id', $student->id)->value('total_xp') ?? 0),
                    (int) (DB::table('student_coins')->where('user_id', $student->id)->value('balance') ?? 0),
                    GameSession::where('user_id', $student->id)->where('is_won', true)->count(),
                ]);
            }
            fclose($out);
        }, 'laporan-belajar-pusaka-merdeka.csv', ['Content-Type' => 'text/csv; charset=UTF-8']);
    }

    public function guruReports(Request $request): View
    {
        $classes = $request->user()->teachingClasses()->with('students')->orderBy('name')->get();
        $selectedClass = $classes->firstWhere('id', (int) $request->query('class_id')) ?? $classes->first();

        $rows = collect();
        if ($selectedClass) {
            $studentIds = $selectedClass->students->pluck('id')->all();
            $xpByUser = DB::table('student_xp')->whereIn('user_id', $studentIds ?: [0])->pluck('total_xp', 'user_id');
            $coinsByUser = DB::table('student_coins')->whereIn('user_id', $studentIds ?: [0])->pluck('balance', 'user_id');

            $rows = $selectedClass->students->map(fn ($student) => [
                'student' => $student,
                'materials_done' => DB::table('material_progress')->where('user_id', $student->id)->whereNotNull('completed_at')->count(),
                'quiz_avg' => round((float) (QuizAttempt::where('user_id', $student->id)->whereNotNull('submitted_at')->avg('score') ?? 0), 1),
                'assignment_avg' => round((float) (AssignmentSubmission::where('user_id', $student->id)->whereNotNull('score')->avg('score') ?? 0), 1),
                'games_won' => GameSession::where('user_id', $student->id)->where('is_won', true)->count(),
                'xp' => (int) $xpByUser->get($student->id, 0),
                'coins' => (int) $coinsByUser->get($student->id, 0),
            ]);
        }

        return view('guru.reports.index', compact('classes', 'selectedClass', 'rows'));
    }

    public function exportGuruReportCsv(Request $request, AuditLogService $audit): StreamedResponse
    {
        $classes = $request->user()->teachingClasses()->with('students')->get();
        $selectedClass = $classes->firstWhere('id', (int) $request->query('class_id')) ?? $classes->first();
        abort_unless($selectedClass, 404);

        $audit->record('guru.report.exported', "Guru mengekspor laporan kelas {$selectedClass->name}.", $request->user(), 'SchoolClass', $selectedClass->id, [], $request);

        return response()->streamDownload(function () use ($selectedClass) {
            $out = fopen('php://output', 'w');
            fwrite($out, "\xEF\xBB\xBF");
            fputcsv($out, ['Nama Murid', 'Email', 'Materi Selesai', 'Rata-rata Kuis (Akademik)', 'Rata-rata Tugas (Akademik)', 'Total XP (Gamifikasi)', 'Game Menang']);

            foreach ($selectedClass->students as $student) {
                fputcsv($out, [
                    $student->name,
                    $student->email,
                    DB::table('material_progress')->where('user_id', $student->id)->whereNotNull('completed_at')->count(),
                    round((float) (QuizAttempt::where('user_id', $student->id)->whereNotNull('submitted_at')->avg('score') ?? 0), 1),
                    round((float) (AssignmentSubmission::where('user_id', $student->id)->whereNotNull('score')->avg('score') ?? 0), 1),
                    (int) (DB::table('student_xp')->where('user_id', $student->id)->value('total_xp') ?? 0),
                    GameSession::where('user_id', $student->id)->where('is_won', true)->count(),
                ]);
            }
            fclose($out);
        }, 'laporan-kelas-'.str($selectedClass->name)->slug().'.csv', ['Content-Type' => 'text/csv; charset=UTF-8']);
    }

    public function auditLogs(Request $request): View
    {
        $actionFilter = trim((string) $request->query('action', ''));
        $search = trim((string) $request->query('q', ''));

        $logs = AuditLog::with('user.role')
            ->when($actionFilter !== '', fn ($q) => $q->where('action', $actionFilter))
            ->when($search !== '', function ($q) use ($search) {
                $q->where(function ($sub) use ($search) {
                    $sub->where('description', 'like', "%{$search}%")
                        ->orWhere('action', 'like', "%{$search}%")
                        ->orWhereHas('user', fn ($u) => $u->where('name', 'like', "%{$search}%")->orWhere('email', 'like', "%{$search}%"));
                });
            })
            ->orderByDesc('created_at')
            ->paginate(25)
            ->withQueryString();

        $availableActions = AuditLog::select('action')->distinct()->orderBy('action')->pluck('action');

        return view('admin.audit-logs.index', compact('logs', 'availableActions', 'actionFilter', 'search'));
    }

    public function settings(): View
    {
        $settings = Setting::orderBy('group')->orderBy('id')->get();

        return view('admin.settings.index', compact('settings'));
    }

    public function updateSettings(Request $request, AuditLogService $audit): RedirectResponse
    {
        $validated = $request->validate([
            'settings' => ['required', 'array'],
            'settings.*' => ['nullable', 'string', 'max:500'],
        ]);

        foreach ($validated['settings'] as $key => $value) {
            $setting = Setting::where('key', $key)->first();
            if ($setting) {
                $setting->update(['value' => (string) ($value ?? '')]);
            }
        }

        $audit->record('settings.updated', 'Admin memperbarui konfigurasi pengaturan platform.', $request->user(), 'Setting', null, ['keys' => array_keys($validated['settings'])], $request);

        return back()->with('success', 'Pengaturan website berhasil disimpan.');
    }
}
