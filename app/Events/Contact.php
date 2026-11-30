<?php

namespace App\Events;

use Illuminate\Broadcasting\Channel;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Broadcasting\PresenceChannel;
use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcast;
use Illuminate\Contracts\Broadcasting\ShouldBroadcastNow;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class Contact implements ShouldBroadcastNow
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    /**
     * Create a new event instance.
     */
    public function __construct(
        public int $sender_id,
        public int $receiver_id,
        public string $employee_status,
        public int $conversation_id,
        public string $name,
        public string $image_url,
        public string $latestmessage,
        public bool $is_archived,
        public int $unread_count,
        public string $position,

    )
    {
        //
    }

    /**
     * Get the channels the event should broadcast on.
     *
     * @return array<int, Channel>
     */
    public function broadcastOn(): array
    {
        return [
            new PrivateChannel('users.'.$this->sender_id),

        ];
    }
    public function broadcastWih():array
    {
        return[
            "sender_id" =>$this->sender_id,
            "receiver_id" =>$this->receiver_id,
            "employee_status" =>$this->employee_status,
            "conversation_id" =>$this->conversation_id,
            "name" =>$this->name,
            "image" =>$this->image_url,
            "latestmessage" =>$this->latestmessage,
            "is_archived" =>$this->is_archived,
            "unread_count" =>$this->unread_count,
            "position" =>$this->position,

        ];
    }
    public function broadcastAs():string
    {
        return "contact.change";
    }

}
