<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\AnnouncementResource;
use App\Models\ActivityLog;
use App\Models\Announcement;
use App\Services\NotificationService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class AnnouncementController extends Controller
{
    public function __construct(
        private NotificationService $notificationService,
    ) {}

    public function index(Request $request)
    {
        $user = $request->user()->load('role', 'student.program', 'instructor.department');
        $canManage = in_array($user->role?->name, ['admin', 'registrar'], true);

        $query = Announcement::with(['creator', 'department']);

        if (! $canManage || ! $request->boolean('include_all')) {
            $query->visible()->where(function ($targetQuery) use ($user) {
                $targetQuery->where('target', 'all');

                if ($user->role?->name === 'student') {
                    $targetQuery->orWhere('target', 'students');
                    $departmentId = $user->student?->program?->department_id;
                    if ($departmentId) {
                        $targetQuery->orWhere(fn ($q) => $q->where('target', 'department')->where('department_id', $departmentId));
                    }
                }

                if ($user->role?->name === 'instructor') {
                    $targetQuery->orWhere('target', 'instructors');
                    $departmentId = $user->instructor?->department_id;
                    if ($departmentId) {
                        $targetQuery->orWhere(fn ($q) => $q->where('target', 'department')->where('department_id', $departmentId));
                    }
                }
            });
        }

        if ($request->filled('priority')) {
            $query->where('priority', $request->input('priority'));
        }

        if ($request->filled('target') && $canManage) {
            $query->where('target', $request->input('target'));
        }

        $announcements = $query
            ->orderByRaw("FIELD(priority, 'urgent', 'important', 'normal')")
            ->orderByDesc('created_at')
            ->paginate((int) $request->input('per_page', 15));

        return AnnouncementResource::collection($announcements)->additional([
            'status' => 'success',
            'message' => 'Announcements retrieved successfully.',
        ]);
    }

    public function store(Request $request): JsonResponse
    {
        $validated = $this->validateAnnouncement($request);

        $announcement = Announcement::create(array_merge($validated, [
            'created_by' => $request->user()->id,
            'is_published' => $validated['is_published'] ?? true,
        ]));

        $notifiedUsers = $this->notificationService->createFromAnnouncement($announcement->load('department'));
        $this->logActivity($request, 'announcement_created', 'announcements', "Announcement ID {$announcement->id} created.", null, [
            'announcement_id' => $announcement->id,
            'notified_users' => $notifiedUsers,
        ]);

        return response()->json([
            'status' => 'success',
            'message' => $notifiedUsers > 0
                ? 'Announcement created and notifications sent.'
                : 'Announcement created. Notifications will be sent when published.',
            'data' => new AnnouncementResource($announcement->fresh(['creator', 'department'])),
            'notified_users' => $notifiedUsers,
        ], 201);
    }

    public function update(Request $request, Announcement $announcement): JsonResponse
    {
        $validated = $this->validateAnnouncement($request, true);
        $oldValues = $announcement->toArray();

        $announcement->update($validated);

        $notifiedUsers = 0;
        if (($validated['is_published'] ?? $announcement->is_published) && ! ($announcement->publish_at?->isFuture())) {
            $notifiedUsers = $this->notificationService->createFromAnnouncement($announcement->fresh());
        }

        $this->logActivity($request, 'announcement_updated', 'announcements', "Announcement ID {$announcement->id} updated.", $oldValues, [
            'announcement_id' => $announcement->id,
            'notified_users' => $notifiedUsers,
        ]);

        return response()->json([
            'status' => 'success',
            'message' => 'Announcement updated successfully.',
            'data' => new AnnouncementResource($announcement->fresh(['creator', 'department'])),
            'notified_users' => $notifiedUsers,
        ]);
    }

    public function destroy(Request $request, Announcement $announcement): JsonResponse
    {
        $oldValues = $announcement->toArray();
        $announcement->delete();

        $this->logActivity($request, 'announcement_deleted', 'announcements', "Announcement ID {$announcement->id} deleted.", $oldValues);

        return response()->json([
            'status' => 'success',
            'message' => 'Announcement deleted successfully.',
        ]);
    }

    private function validateAnnouncement(Request $request, bool $partial = false): array
    {
        $required = $partial ? 'sometimes' : 'required';

        return $request->validate([
            'title' => [$required, 'string', 'max:255'],
            'message' => [$required, 'string'],
            'target' => [$required, Rule::in(['all', 'students', 'instructors', 'department'])],
            'department_id' => ['nullable', 'required_if:target,department', 'exists:departments,id'],
            'priority' => [$partial ? 'sometimes' : 'nullable', Rule::in(['normal', 'important', 'urgent'])],
            'publish_at' => ['nullable', 'date'],
            'expires_at' => ['nullable', 'date'],
            'is_published' => ['sometimes', 'boolean'],
        ]);
    }

    private function logActivity(Request $request, string $action, string $module, string $description, $oldValues = null, $newValues = null): void
    {
        ActivityLog::create([
            'user_id' => $request->user()?->id,
            'action' => $action,
            'module' => $module,
            'description' => $description,
            'old_values' => $oldValues ? json_decode(json_encode($oldValues), true) : null,
            'new_values' => $newValues ? json_decode(json_encode($newValues), true) : null,
            'ip_address' => $request->ip(),
            'user_agent' => $request->userAgent(),
            'request_method' => $request->method(),
            'url' => $request->fullUrl(),
            'status' => 'success',
        ]);
    }
}
