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
        $notifications = auth()->user()->notifications()->get();

        return ListResource::collection($notifications);
    }

    public function view($tenant, $id)
    {
        $notification = auth()->user()->notifications()->findOrFail($id);

        if (!$notification->is_read) {
            $notification->markAsRead();
        }

        return new ListResource($notification);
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
