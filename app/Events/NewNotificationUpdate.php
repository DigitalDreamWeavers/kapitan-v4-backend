<?php

namespace App\Events;

use App\Models\Notification;
use Illuminate\Broadcasting\Channel;
use Illuminate\Queue\SerializesModels;
use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Broadcasting\PresenceChannel;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Contracts\Broadcasting\ShouldBroadcast;

class NewNotificationUpdate implements ShouldBroadcast
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    public $connection = 'sync';
    public $queue = 'notifications';

    /**
     * Create a new event instance.
     */
    private $userIds;
    private $data;
    public function __construct(array $userIds, $data)
    {
        $this->userIds = $userIds; // Get the user ids to notify
        $this->data = $data; // Data to be sent with the notification
    }

    /**
     * Get the channels the event should broadcast on.
     *
     * @return array<int, \Illuminate\Broadcasting\Channel>
     */
    public function broadcastOn(): array
    {
        foreach ($this->userIds as $userId) {
            // Create a private channel for each user ID
            $channels[] = new Channel('notification-update-' . $userId);
        }

        // Return the array of channels
        return $channels;
    }

    public function broadcastWith(): array
    {
        $notificationModel = new Notification();

        return [
            'id' => $this->data['id'],
            'title' => $this->data['title'],
            'message' => $this->data['message'],
            'path' => $this->data['path'],
            'type' => $notificationModel->types[$this->data['type']] ?? 'info',
        ];
    }
}
