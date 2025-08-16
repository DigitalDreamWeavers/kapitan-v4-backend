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
        $notifications = auth()->user()->notifications()->cursorPaginate(10);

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

        return response()->json(['unread_count' => $notificationsCount]);
    }

     public function getReadCount()
    {
        $notificationsCount = auth()->user()
            ->notifications()
            ->read()
            ->count();

        return response()->json(['unread_count' => $notificationsCount]);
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
}
