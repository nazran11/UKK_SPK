<?php

namespace App\Events;

use App\Models\PengaduanMessage;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcast;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class ComplaintMessageSent implements ShouldBroadcast
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    public function __construct(public PengaduanMessage $message)
    {
        $this->message->loadMissing('user');
    }

    public function broadcastOn(): array
    {
        return [new PrivateChannel('complaint.' . $this->message->id_conversation)];
    }

    public function broadcastAs(): string
    {
        return 'ComplaintMessageSent';
    }

    public function broadcastWith(): array
    {
        return [
            'id' => $this->message->id_message,
            'sender_id' => $this->message->id_user,
            'sender_name' => $this->message->user->nama ?: $this->message->user->username,
            'sender_role' => $this->message->user->role,
            'message' => $this->message->pesan,
            'time' => $this->message->created_at?->format('H:i'),
            'date' => $this->message->created_at?->format('Y-m-d'),
        ];
    }
}
