<?php

namespace App\Events;

use App\Models\Support;
use Illuminate\Broadcasting\Channel;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Broadcasting\PresenceChannel;
use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcast;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class SupportEvent implements ShouldBroadcast
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    public Support $support;

    /**
     * Create a new event instance.
     */
    public function __construct(Support $support)
    {
        $this->support = $support;
    }

    /**
     * Get the channels the event should broadcast on.
     *
     * @return \Illuminate\Broadcasting\Channel|array
     */
    public function broadcastOn()
    {
        return new PrivateChannel('support.' . $this->support->id);
    }

    public function broadcastAs(): string
    {
        return 'support.' . $this->support->id; // Nama event yang akan didengarkan di frontend
    }

    public function broadcastWith(): array
    {
        return [
            'id' => $this->support->id,
            'ticket_number' => $this->support->ticket_number,
            'subject' => $this->support->subject,
            'created_at' => $this->support->created_at,
        ];
    }
}
