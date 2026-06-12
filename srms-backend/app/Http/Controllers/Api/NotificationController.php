<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\NotificationResource;
use App\Models\ActivityLog;
use App\Models\UserNotification;
use App\Services\NotificationService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class NotificationController extends Controller
{
    public function __construct(
        private NotificationService $notificationService,
    ) {}

    public function index(Request $request)
    {
        $query = UserNotification::query()
            ->where('user_id', $request->user()->id)
            ->where(fn ($q) => $q->whereNull('expires_at')->orWhere('expires_at', '>', now()));

        if ($request->filled('type')) {
            $query->where('type', $request->input('type'));
        }

        if ($request->has('is_read')) {
            $query->where('is_read', $request->boolean('is_read'));
        }

        $notifications = $query
            ->orderByDesc('created_at')
            ->paginate((int) $request->input('per_page', 15));

        return NotificationResource::collection($notifications)->additional([
            'status' => 'success',
            'message' => 'Notifications retrieved successfully.',
            'meta' => [
                'counters' => $this->notificationService->countersForUser($request->user()->id),
            ],
        ]);
    }

    public function latest(Request $request): JsonResponse
    {
        $limit = min((int) $request->input('limit', 8), 25);
        $afterId = (int) $request->input('after_id', 0);

        $query = UserNotification::where('user_id', $request->user()->id)
            ->where(fn ($q) => $q->whereNull('expires_at')->orWhere('expires_at', '>', now()));

        if ($afterId > 0) {
            $query->where('id', '>', $afterId);
        }

        $notifications = $query->orderByDesc('id')->limit($limit)->get();

        return response()->json([
            'status' => 'success',
            'message' => 'Latest notifications retrieved successfully.',
            'data' => NotificationResource::collection($notifications),
            'counters' => $this->notificationService->countersForUser($request->user()->id),
            'poll_after_seconds' => 15,
            'server_time' => now(),
        ]);
    }

    public function markAsRead(Request $request, UserNotification $notification): JsonResponse
    {
        if ($notification->user_id !== $request->user()->id) {
            return response()->json(['status' => 'error', 'message' => 'Notification not found.'], 404);
        }

        $notification->update([
            'is_read' => true,
            'read_at' => $notification->read_at ?? now(),
        ]);

        $this->logActivity($request, 'notification_read', 'notifications', "Notification ID {$notification->id} marked as read.");

        return response()->json([
            'status' => 'success',
            'message' => 'Notification marked as read.',
            'data' => new NotificationResource($notification->fresh()),
            'counters' => $this->notificationService->countersForUser($request->user()->id),
        ]);
    }

    public function markAllAsRead(Request $request): JsonResponse
    {
        UserNotification::where('user_id', $request->user()->id)
            ->where('is_read', false)
            ->update([
                'is_read' => true,
                'read_at' => now(),
            ]);

        $this->logActivity($request, 'notifications_read_all', 'notifications', 'All notifications marked as read.');

        return response()->json([
            'status' => 'success',
            'message' => 'All notifications marked as read.',
            'counters' => $this->notificationService->countersForUser($request->user()->id),
        ]);
    }

    public function destroy(Request $request, UserNotification $notification): JsonResponse
    {
        if ($notification->user_id !== $request->user()->id) {
            return response()->json(['status' => 'error', 'message' => 'Notification not found.'], 404);
        }

        $notification->delete();
        $this->logActivity($request, 'notification_deleted', 'notifications', "Notification ID {$notification->id} deleted.");

        return response()->json([
            'status' => 'success',
            'message' => 'Notification deleted successfully.',
            'counters' => $this->notificationService->countersForUser($request->user()->id),
        ]);
    }

    private function logActivity(Request $request, string $action, string $module, string $description): void
    {
        ActivityLog::create([
            'user_id' => $request->user()?->id,
            'action' => $action,
            'module' => $module,
            'description' => $description,
            'ip_address' => $request->ip(),
            'user_agent' => $request->userAgent(),
            'request_method' => $request->method(),
            'url' => $request->fullUrl(),
            'status' => 'success',
        ]);
    }
}
