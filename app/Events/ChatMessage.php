<?php

namespace App\Events;

use App\Models\Message;
use Illuminate\Broadcasting\Channel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcast;
use Illuminate\Queue\SerializesModels;

class ChatMessage implements ShouldBroadcast
{
    use SerializesModels;

    public $username;
    public $message;
    public $time;

    public function __construct(string $username, string $message)
    {
        $this->username = $username;
        $this->message = $message;
        $this->time = now()->timezone('Asia/Kolkata')->toDateTimeString();
    }

    public function broadcastOn()
    {
        return new Channel('chat'); // public channel
    }
}
