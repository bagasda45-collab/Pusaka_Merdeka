<?php

namespace App\Http\Controllers;

use App\Models\Announcement;
use App\Models\Role;
use App\Models\SchoolClass;
use App\Models\UserNotification;
use App\Services\AuditLogService;
use App\Services\NotificationService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AnnouncementController extends Controller
{
    public function index(Request $request): View
    {
        $user = $request->user();

        if ($user->hasRole(Role::GURU)) {
            $classes = $user->teachingClasses()->orderBy('name')->get();
            $classIds = $classes->pluck('id')->all();

            $announcements = Announcement::with(['author', 'schoolClass'])
                ->where(function ($q) use ($user, $classIds) {
                    $q->where('created_by', $user->id)
                        ->orWhereIn('class_id', $classIds)
                        ->orWhere(fn ($g) => $g->whereNull('class_id')->whereIn('target_role', ['all', 'guru']));
                })
                ->orderByDesc('is_pinned')
                ->orderByDesc('published_at')
                ->paginate(15);

            return view('guru.announcements.index', compact('announcements', 'classes'));
        }

        $announcements = Announcement::with(['author', 'schoolClass'])
            ->orderByDesc('is_pinned')
            ->orderByDesc('published_at')
            ->paginate(15);
        $classes = SchoolClass::orderBy('name')->get();

        return view('admin.announcements.index', compact('announcements', 'classes'));
    }

    public function store(Request $request, NotificationService $notifications, AuditLogService $audit): RedirectResponse
    {
        $user = $request->user();

        if ($user->hasRole(Role::GURU)) {
            $allowedClassIds = $user->teachingClasses()->pluck('classes.id')->all();
            $validated = $request->validate([
                'class_id' => ['required', 'integer', 'in:'.implode(',', $allowedClassIds ?: [0])],
                'title' => ['required', 'string', 'max:180'],
                'body' => ['required', 'string', 'max:3000'],
                'is_pinned' => ['nullable', 'boolean'],
            ]);

            $announcement = Announcement::create([
                'created_by' => $user->id,
                'class_id' => (int) $validated['class_id'],
                'title' => $validated['title'],
                'body' => $validated['body'],
                'target_role' => 'murid',
                'is_pinned' => (bool) ($validated['is_pinned'] ?? false),
                'published_at' => now(),
            ]);

            $sentCount = $notifications->notifyForAnnouncement($announcement);
            $audit->record('guru.announcement.created', "Guru menerbitkan pengumuman kelas: {$announcement->title}.", $user, 'Announcement', $announcement->id, [], $request);

            return back()->with('success', "Pengumuman kelas diterbitkan ({$sentCount} murid menerima notifikasi).");
        }

        $validated = $request->validate([
            'title' => ['required', 'string', 'max:180'],
            'body' => ['required', 'string', 'max:3000'],
            'target_role' => ['required', 'in:all,guru,murid'],
            'class_id' => ['nullable', 'exists:classes,id'],
            'is_pinned' => ['nullable', 'boolean'],
        ]);

        $classId = $validated['class_id'] ?? null;
        $announcement = Announcement::create([
            'created_by' => $user->id,
            'class_id' => $classId,
            'title' => $validated['title'],
            'body' => $validated['body'],
            'target_role' => $classId ? 'murid' : $validated['target_role'],
            'is_pinned' => (bool) ($validated['is_pinned'] ?? false),
            'published_at' => now(),
        ]);

        $sentCount = $notifications->notifyForAnnouncement($announcement);
        $audit->record('announcement.created', "Admin menerbitkan pengumuman: {$announcement->title} ({$sentCount} notifikasi terkirim).", $user, 'Announcement', $announcement->id, [], $request);

        return back()->with('success', "Pengumuman berhasil diterbitkan dan dikirim ke {$sentCount} pengguna.");
    }

    public function destroy(Request $request, int $id, AuditLogService $audit): RedirectResponse
    {
        $announcement = Announcement::findOrFail($id);

        if ($request->user()->hasRole(Role::GURU)) {
            abort_unless($announcement->created_by === $request->user()->id, 403);
        }

        $title = $announcement->title;
        $announcementId = $announcement->id;
        $announcement->delete();
        $action = $request->user()->hasRole(Role::GURU) ? 'guru.announcement.deleted' : 'announcement.deleted';
        $audit->record($action, "Pengumuman dihapus: {$title}.", $request->user(), 'Announcement', $announcementId, [], $request);

        return back()->with('success', 'Pengumuman berhasil dihapus.');
    }

    public function notifications(Request $request): View
    {
        $user = $request->user();
        $notifications = UserNotification::where('user_id', $user->id)->latest()->paginate(20);

        $roleName = $user->role?->name ?? 'murid';
        $classIds = $user->hasRole('murid')
            ? $user->classes()->pluck('classes.id')->all()
            : ($user->hasRole('guru') ? $user->teachingClasses()->pluck('classes.id')->all() : []);

        $announcements = Announcement::with(['author', 'schoolClass'])
            ->where(function ($q) use ($roleName, $classIds) {
                $q->where(fn ($g) => $g->whereNull('class_id')->whereIn('target_role', ['all', $roleName]));
                if ($classIds !== []) {
                    $q->orWhereIn('class_id', $classIds);
                }
            })
            ->orderByDesc('is_pinned')
            ->orderByDesc('published_at')
            ->limit(10)
            ->get();

        return view('notifications.index', compact('notifications', 'announcements'));
    }

    public function markRead(Request $request, int $id): RedirectResponse
    {
        $notification = UserNotification::findOrFail($id);
        abort_unless($notification->user_id === $request->user()->id, 403);
        if ($notification->read_at === null) {
            $notification->update(['read_at' => now()]);
        }

        return back()->with('success', 'Notifikasi ditandai sudah dibaca.');
    }

    public function markAllRead(Request $request): RedirectResponse
    {
        UserNotification::where('user_id', $request->user()->id)->whereNull('read_at')->update(['read_at' => now()]);

        return back()->with('success', 'Semua notifikasi ditandai sudah dibaca.');
    }
}
