<?php

namespace App\Services;

use App\Models\Announcement;
use App\Models\Role;
use App\Models\User;
use App\Models\UserNotification;
use Illuminate\Support\Collection;

class NotificationService
{
    public function notifyUser(
        User $user,
        string $type,
        string $title,
        string $message,
        ?string $actionUrl = null
    ): UserNotification {
        return UserNotification::create([
            'user_id' => $user->id,
            'type' => $type,
            'title' => mb_substr($title, 0, 180),
            'message' => $message,
            'action_url' => $actionUrl,
        ]);
    }

    /**
     * @param  iterable<User>  $users
     */
    public function notifyUsers(
        iterable $users,
        string $type,
        string $title,
        string $message,
        ?string $actionUrl = null
    ): int {
        $now = now();
        $rows = [];
        foreach ($users as $user) {
            $rows[] = [
                'user_id' => $user->id,
                'type' => $type,
                'title' => mb_substr($title, 0, 180),
                'message' => $message,
                'action_url' => $actionUrl,
                'created_at' => $now,
                'updated_at' => $now,
            ];
        }

        if ($rows !== []) {
            UserNotification::insert($rows);
        }

        return count($rows);
    }

    public function notifyForAnnouncement(Announcement $announcement): int
    {
        if ($announcement->class_id) {
            $recipients = $announcement->schoolClass?->students()->where('is_active', true)->get() ?? collect();
        } else {
            $query = User::query()->where('is_active', true);
            if ($announcement->target_role !== 'all') {
                $roleId = Role::where('name', $announcement->target_role)->value('id');
                if ($roleId) {
                    $query->where('role_id', $roleId);
                }
            }
            $recipients = $query->get();
        }

        return $this->notifyUsers(
            $recipients,
            'announcement',
            'Pengumuman: '.$announcement->title,
            mb_substr($announcement->body, 0, 220),
            route('notifications.index')
        );
    }

    public function unreadCountFor(User $user): int
    {
        return UserNotification::where('user_id', $user->id)->whereNull('read_at')->count();
    }

    public function latestFor(User $user, int $limit = 20): Collection
    {
        return UserNotification::where('user_id', $user->id)
            ->latest()
            ->limit($limit)
            ->get();
    }
}
