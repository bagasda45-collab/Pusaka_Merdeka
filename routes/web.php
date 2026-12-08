<?php

use App\Http\Controllers\AnnouncementController;
use App\Http\Controllers\AssignmentController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ChapterController;
use App\Http\Controllers\ClassController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\DetectiveController;
use App\Http\Controllers\GameController;
use App\Http\Controllers\GamificationController;
use App\Http\Controllers\MaterialController;
use App\Http\Controllers\MediaController;
use App\Http\Controllers\QuestController;
use App\Http\Controllers\QuizController;
use App\Http\Controllers\SystemController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

Route::view('/', 'welcome')->name('home');
Route::view('/tentang', 'about')->name('about');

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.submit');
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register'])->name('register.submit');
});

Route::post('/logout', [AuthController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');

Route::middleware('auth')->group(function () {
    Route::get('/notifications', [AnnouncementController::class, 'notifications'])->name('notifications.index');
    Route::post('/notifications/{notification}/read', [AnnouncementController::class, 'markRead'])->name('notifications.read');
    Route::post('/notifications/read-all', [AnnouncementController::class, 'markAllRead'])->name('notifications.read-all');

    Route::get('/profile', [UserController::class, 'showProfile'])->name('profile.show');
    Route::patch('/profile', [UserController::class, 'updateProfile'])->name('profile.update');
    Route::patch('/profile/password', [UserController::class, 'updatePassword'])->name('profile.password');
});

Route::middleware('auth')->prefix('media')->name('media.')->group(function () {
    Route::get('/attachments/{attachment}', [MediaController::class, 'materialAttachment'])->name('attachments.show');
    Route::get('/assignments/{assignment}', [MediaController::class, 'assignmentAttachment'])->name('assignments.show');
    Route::get('/submissions/{submission}', [MediaController::class, 'submissionAttachment'])->name('submissions.show');
});

Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'admin'])->name('dashboard');

    Route::resource('users', UserController::class)->except(['show']);
    Route::patch('/users/{user}/toggle-status', [UserController::class, 'toggleStatus'])->name('users.toggle-status');
    Route::patch('/users/{user}/reset-password', [UserController::class, 'resetPassword'])->name('users.reset-password');

    Route::resource('classes', ClassController::class)->parameters(['classes' => 'schoolClass']);
    Route::post('/classes/{schoolClass}/teachers', [ClassController::class, 'assignTeacher'])->name('classes.teachers.assign');
    Route::delete('/classes/{schoolClass}/teachers/{user}', [ClassController::class, 'removeTeacher'])->name('classes.teachers.remove');
    Route::post('/classes/{schoolClass}/students', [ClassController::class, 'assignStudent'])->name('classes.students.assign');
    Route::delete('/classes/{schoolClass}/students/{user}', [ClassController::class, 'removeStudent'])->name('classes.students.remove');
    Route::post('/classes/{schoolClass}/students/{user}/move', [ClassController::class, 'moveStudent'])->name('classes.students.move');

    Route::resource('chapters', ChapterController::class)->except(['show']);
    Route::resource('materials', MaterialController::class)->except(['show']);
    Route::delete('/materials/{material}/attachments/{attachment}', [MaterialController::class, 'destroyAttachment'])->name('materials.attachments.destroy');

    Route::resource('quizzes', QuizController::class)->except(['show']);
    Route::post('/quizzes/{quiz}/questions', [QuizController::class, 'storeQuestion'])->name('quizzes.questions.store');
    Route::delete('/quizzes/{quiz}/questions/{question}', [QuizController::class, 'destroyQuestion'])->name('quizzes.questions.destroy');

    Route::get('/gamification', [GamificationController::class, 'index'])->name('gamification.index');
    Route::patch('/gamification/levels/{level}', [GamificationController::class, 'updateLevel'])->name('gamification.levels.update');
    Route::patch('/gamification/badges/{badge}/toggle', [GamificationController::class, 'toggleBadge'])->name('gamification.badges.toggle');
    Route::post('/gamification/challenges', [GamificationController::class, 'storeChallenge'])->name('gamification.challenges.store');
    Route::patch('/gamification/challenges/{challenge}/toggle', [GamificationController::class, 'toggleChallenge'])->name('gamification.challenges.toggle');

    Route::get('/games', [GameController::class, 'index'])->name('games.index');
    Route::patch('/games/{game}', [GameController::class, 'update'])->name('games.update');

    Route::get('/word-puzzle', [GameController::class, 'wordPuzzleIndex'])->name('word-puzzle.index');
    Route::post('/word-puzzle/{wordLevel}/questions', [GameController::class, 'storeWordQuestion'])->name('word-puzzle.questions.store');
    Route::delete('/word-puzzle/questions/{wordQuestion}', [GameController::class, 'destroyWordQuestion'])->name('word-puzzle.questions.destroy');

    Route::get('/detective', [DetectiveController::class, 'index'])->name('detective.index');
    Route::patch('/detective/cases/{detectiveCase}', [DetectiveController::class, 'updateCase'])->name('detective.cases.update');
    Route::post('/detective/cases/{detectiveCase}/evidence', [DetectiveController::class, 'storeEvidence'])->name('detective.evidence.store');

    Route::get('/quest', [QuestController::class, 'index'])->name('quest.index');
    Route::patch('/quest/missions/{questMission}', [QuestController::class, 'updateMission'])->name('quest.missions.update');
    Route::patch('/quest/puzzles/{questPuzzle}', [QuestController::class, 'updatePuzzle'])->name('quest.puzzles.update');

    Route::get('/analytics', [SystemController::class, 'analytics'])->name('analytics.index');
    Route::get('/analytics/export', [SystemController::class, 'exportAnalyticsCsv'])->name('analytics.export');

    Route::get('/announcements', [AnnouncementController::class, 'index'])->name('announcements.index');
    Route::post('/announcements', [AnnouncementController::class, 'store'])->name('announcements.store');
    Route::delete('/announcements/{announcement}', [AnnouncementController::class, 'destroy'])->name('announcements.destroy');

    Route::get('/audit-logs', [SystemController::class, 'auditLogs'])->name('audit-logs.index');

    Route::get('/settings', [SystemController::class, 'settings'])->name('settings.index');
    Route::patch('/settings', [SystemController::class, 'updateSettings'])->name('settings.update');
});

Route::middleware(['auth', 'role:guru'])->prefix('guru')->name('guru.')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'guru'])->name('dashboard');
    Route::get('/classes', [ClassController::class, 'index'])->name('classes.index');
    Route::get('/classes/{schoolClass}', [ClassController::class, 'show'])->name('classes.show');
    Route::resource('materials', MaterialController::class)->except(['show']);
    Route::delete('/materials/{material}/attachments/{attachment}', [MaterialController::class, 'destroyAttachment'])->name('materials.attachments.destroy');
    Route::resource('quizzes', QuizController::class)->except(['show']);
    Route::post('/quizzes/{quiz}/questions', [QuizController::class, 'storeQuestion'])->name('quizzes.questions.store');
    Route::delete('/quizzes/{quiz}/questions/{question}', [QuizController::class, 'destroyQuestion'])->name('quizzes.questions.destroy');
    Route::resource('assignments', AssignmentController::class);
    Route::post('/assignments/{assignment}/submissions/{submission}/grade', [AssignmentController::class, 'grade'])->name('assignments.grade');
    Route::get('/games', [GameController::class, 'index'])->name('games.index');
    Route::post('/games/{schoolClass}/{game}', [GameController::class, 'updateClassSetting'])->name('games.class-settings.update');
    Route::get('/detective', [DetectiveController::class, 'index'])->name('detective.index');
    Route::get('/quest', [QuestController::class, 'index'])->name('quest.index');
    Route::get('/reports', [SystemController::class, 'guruReports'])->name('reports.index');
    Route::get('/reports/export', [SystemController::class, 'exportGuruReportCsv'])->name('reports.export');
    Route::get('/announcements', [AnnouncementController::class, 'index'])->name('announcements.index');
    Route::post('/announcements', [AnnouncementController::class, 'store'])->name('announcements.store');
    Route::delete('/announcements/{announcement}', [AnnouncementController::class, 'destroy'])->name('announcements.destroy');
});

Route::middleware(['auth', 'role:murid'])->prefix('murid')->name('murid.')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'murid'])->name('dashboard');
    Route::get('/materials', [MaterialController::class, 'index'])->name('materials.index');
    Route::get('/materials/{material}', [MaterialController::class, 'show'])->name('materials.show');
    Route::post('/materials/{material}/complete', [MaterialController::class, 'complete'])->name('materials.complete');
    Route::get('/quizzes', [QuizController::class, 'index'])->name('quizzes.index');
    Route::get('/quizzes/{quiz}', [QuizController::class, 'show'])->name('quizzes.show');
    Route::post('/quizzes/{quiz}/submit', [QuizController::class, 'submit'])->name('quizzes.submit');
    Route::get('/quizzes/{quiz}/attempts/{attempt}', [QuizController::class, 'result'])->name('quizzes.result');
    Route::get('/assignments', [AssignmentController::class, 'index'])->name('assignments.index');
    Route::get('/assignments/{assignment}', [AssignmentController::class, 'show'])->name('assignments.show');
    Route::post('/assignments/{assignment}/submit', [AssignmentController::class, 'submit'])->name('assignments.submit');
    Route::get('/leaderboard', [GamificationController::class, 'leaderboard'])->name('leaderboard');
    Route::get('/achievements', [GamificationController::class, 'achievements'])->name('achievements');
    Route::get('/games', [GameController::class, 'index'])->name('games.index');
    Route::get('/games/{game}', [GameController::class, 'play'])->name('games.play');
    Route::post('/games/{game}/sessions', [GameController::class, 'storeSession'])->name('games.sessions.store');
    Route::post('/games/word-puzzle/{wordLevel}/complete', [GameController::class, 'completeWordLevel'])->name('word-puzzle.complete');

    Route::get('/detective', [DetectiveController::class, 'index'])->name('detective.index');
    Route::get('/detective/cases/{detectiveCase}', [DetectiveController::class, 'play'])->name('detective.play');
    Route::post('/detective/sessions/{session}/evidence/{evidence}', [DetectiveController::class, 'inspect'])->name('detective.inspect');
    Route::post('/detective/sessions/{session}/questions/{question}', [DetectiveController::class, 'ask'])->name('detective.ask');
    Route::post('/detective/sessions/{session}/analyses/{analysis}', [DetectiveController::class, 'analyze'])->name('detective.analyze');
    Route::post('/detective/sessions/{session}/verdicts/{verdict}', [DetectiveController::class, 'verdict'])->name('detective.verdict');

    Route::get('/quest', [QuestController::class, 'index'])->name('quest.index');
    Route::get('/quest/state', [QuestController::class, 'state'])->name('quest.state');
    Route::post('/quest/position', [QuestController::class, 'savePosition'])->name('quest.position');
    Route::post('/quest/npcs/{questNpc}/talk', [QuestController::class, 'talkNpc'])->name('quest.npcs.talk');
    Route::post('/quest/puzzles/{questPuzzle}/submit', [QuestController::class, 'submitPuzzle'])->name('quest.puzzles.submit');
    Route::post('/quest/boss/submit', [QuestController::class, 'submitBoss'])->name('quest.boss.submit');
    Route::post('/quest/restore-hearts', [QuestController::class, 'restoreHearts'])->name('quest.restore-hearts');
});
