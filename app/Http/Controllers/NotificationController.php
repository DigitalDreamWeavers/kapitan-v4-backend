<?php

namespace App\Http\Controllers;

use DB;
use Exception;
use Illuminate\Http\Request;
use App\Http\Resources\Notification\ListResource;

class NotificationController extends Controller
{
    public function index()
    {
        $notifications = auth()->user()
            ->notifications()
            ->orderBy('created_at', 'desc')
            ->cursorPaginate(10);

        return ListResource::collection($notifications);
    }

    public function view($tenant, $id)
    {
        $notification = auth()->user()->notifications()->find($id);

        if (!$notification) {
            return response()->json(['message' => 'Notification not found'], 404);
        }

        if (!$notification->read_at) {
            $notification->markAsRead();
        }

        return ListResource::make($notification);
    }

    public function getUnreadCount()
    {
        $notificationsCount = auth()->user()
            ->notifications()
            ->unread()
            ->count();

        return response()->json($notificationsCount);
    }

    public function getReadCount()
    {
        $notificationsCount = auth()->user()
            ->notifications()
            ->read()
            ->count();

        return response()->json($notificationsCount);
    }

    public function destroy($tenant, $id)
    {
        DB::beginTransaction();
        try {
            $notification = auth()->user()->notifications()->findOrFail($id);

            if (!$notification) {
                return response()->json(['message' => 'Notification not found'], 404);
            }

            $notification->delete();

            DB::commit();
            return response()->json(['message' => 'Notification deleted successfully']);
        } catch (Exception $e) {
            DB::rollBack();
            return response()->json(['message' => 'Failed to delete notification', 'error' => $e->getMessage()], 500);
        }
    }

    public function clearNotifications()
    {
        DB::beginTransaction();
        try {
            $notifications = auth()->user()->notifications();

            $notifications->delete();

            DB::commit();

            return response()->json([
                'message' => 'Notifications cleared successfully'
            ], 200);
        } catch (Exception $e) {
            return response()->json([
                'error' => 'Error clearing notifications: ' . $e->getMessage()
            ]);
        }
    }

    public function markAllAsRead()
    {
        DB::beginTransaction();
        try {
            $notifications = auth()->user()->notifications()->whereNull('read_at');

            $notifications->update([
                'read_at' => now()
            ]);

            DB::commit();

            return response()->json([
                'message' => 'All Notifications marked as read'
            ], 200);
        } catch (Exception $e) {
            return response()->json([
                'error' => 'Error marking all notifications as read: ' . $e->getMessage()
            ]);
        }
    }
}
