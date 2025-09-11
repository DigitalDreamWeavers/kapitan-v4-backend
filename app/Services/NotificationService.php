<?php

namespace App\Services;

use App\Models\Notification;
use App\Events\NewNotificationUpdate;

class NotificationService
{
    public function send($userId, $title, $message, $type = 1, $path = null)
    {
        $notification = Notification::create([
            'user_id' => $userId,
            'title' => $title,
            'message' => $message,
            'type' => $type,
            'path' => $path,
            'sent_at' => now(),
        ]);

        NewNotificationUpdate::dispatch([$userId], [
            'id' => $notification->id,
            'title' => $notification->title,
            'message' => $notification->message,
            'path' => $notification->path,
            'type' => $notification->type
        ]);

    }

    public function sendBulk($title, $message, $type = 1, $path = null)
    {
        $userIds = tenant()->profiles()->pluck('user_id')->unique();

        if (!$userIds->isEmpty()) {
            $now = now();

            $data = array_map(function ($userId) use ($title, $message, $type, $path, $now) {
                return [
                    'user_id' => $userId,
                    'title' => $title,
                    'message' => $message,
                    'type' => $type,
                    'path' => $path,
                    'sent_at' => $now,
                    'created_at' => $now
                ];
            }, $userIds->toArray());

            Notification::insert($data);

            $notifications = Notification::whereIn('user_id', $userIds)
                ->where('sent_at', $now)
                ->get(['id', 'user_id', 'title', 'message', 'path', 'type']);

            foreach ($notifications as $n) {
                NewNotificationUpdate::dispatch([$n->user_id], [
                    'id' => $n->id,
                    'title' => $n->title,
                    'message' => $n->message,
                    'path' => $n->path,
                    'type' => $n->type,
                ]);
            }
        }

        // app(NotificationService::class)->sendBulk(
        //     $userIds->toArray(),
        //     'Testing title',
        //     'This is a test message for all users in the barangay.',
        //     1
        // );
    }
}
