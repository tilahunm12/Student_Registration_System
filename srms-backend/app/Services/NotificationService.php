<?php

namespace App\Services;

use App\Events\NotificationCreated;
use App\Models\Announcement;
use App\Models\User;
use App\Models\UserNotification;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Collection;

class NotificationService
{
    public const TYPES = [
        'grade',
        'registration',
        'transcript',
        'announcement',
        'attendance',
        'gpa_warning',
        'deadline',
        'success',
        'info',
        'warning',
        'error',
    ];

    public function create(
        int $userId,
        string $title,
        string $message,
        string $type = 'info',
        ?array $data = null,
        ?string $actionUrl = null,
        ?\DateTimeInterface $expiresAt = null,
    ): UserNotification {
        $notification = UserNotification::create([
            'user_id' => $userId,
            'title' => $title,
            'message' => $message,
            'type' => $this->normalizeType($type),
            'data' => $data,
            'is_read' => false,
            'action_url' => $actionUrl,
            'expires_at' => $expiresAt,
        ]);

        NotificationCreated::dispatch($notification);

        return $notification;
    }

    public function createMany(iterable $userIds, string $title, string $message, string $type = 'info', ?array $data = null, ?string $actionUrl = null, ?\DateTimeInterface $expiresAt = null): int
    {
        $count = 0;

        foreach (collect($userIds)->filter()->unique() as $userId) {
            $this->create((int) $userId, $title, $message, $type, $data, $actionUrl, $expiresAt);
            $count++;
        }

        return $count;
    }

    public function createFromAnnouncement(Announcement $announcement): int
    {
        if (! $announcement->is_published || ($announcement->publish_at && $announcement->publish_at->isFuture())) {
            return 0;
        }

        if ($announcement->notifications_sent_at) {
            return 0;
        }

        $users = $this->targetUsersForAnnouncement($announcement);

        $count = $this->createMany(
            $users->pluck('id'),
            $announcement->title,
            $announcement->message,
            'announcement',
            [
                'announcement_id' => $announcement->id,
                'priority' => $announcement->priority,
                'target' => $announcement->target,
            ],
            '/announcements',
            $announcement->expires_at,
        );

        $announcement->update(['notifications_sent_at' => now()]);

        return $count;
    }

    public function publishDueAnnouncements(): int
    {
        return Announcement::visible()
            ->whereNull('notifications_sent_at')
            ->get()
            ->sum(fn (Announcement $announcement) => $this->createFromAnnouncement($announcement));
    }

    public function targetUsersForAnnouncement(Announcement $announcement): Collection
    {
        return User::query()
            ->with('role', 'student.program', 'instructor')
            ->where('is_active', true)
            ->where($this->announcementTargetScope($announcement))
            ->get();
    }

    public function countersForUser(int $userId): array
    {
        $baseQuery = UserNotification::where('user_id', $userId)
            ->where(fn ($q) => $q->whereNull('expires_at')->orWhere('expires_at', '>', now()));

        return [
            'total' => (clone $baseQuery)->count(),
            'unread' => (clone $baseQuery)->where('is_read', false)->count(),
            'by_type' => (clone $baseQuery)
                ->selectRaw('type, count(*) as total')
                ->groupBy('type')
                ->pluck('total', 'type'),
        ];
    }

    private function announcementTargetScope(Announcement $announcement): \Closure
    {
        return function (Builder $query) use ($announcement): void {
            if ($announcement->target === 'all') {
                return;
            }

            if ($announcement->target === 'students') {
                $query->whereHas('role', fn ($role) => $role->where('name', 'student'));
                return;
            }

            if ($announcement->target === 'instructors') {
                $query->whereHas('role', fn ($role) => $role->where('name', 'instructor'));
                return;
            }

            if ($announcement->target === 'department') {
                $departmentId = $announcement->department_id;
                $query->where(function ($departmentQuery) use ($departmentId) {
                    $departmentQuery->whereHas('student.program', fn ($program) => $program->where('department_id', $departmentId))
                        ->orWhereHas('instructor.department', fn ($department) => $department->where('id', $departmentId));
                });
            }
        };
    }

    private function normalizeType(string $type): string
    {
        if ($type === 'new_grade_posted') {
            return 'grade';
        }

        if ($type === 'deadline_reminder') {
            return 'deadline';
        }

        return in_array($type, self::TYPES, true) ? $type : 'info';
    }
}
