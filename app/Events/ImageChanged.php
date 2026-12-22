<?php

namespace App\Events;

use Illuminate\Broadcasting\Channel;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Broadcasting\PresenceChannel;
use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcast;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class ImageChanged
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    public ?string $imageContent;
    public ?string $imageToDelete;

    public ?string $fileName;

    /**
     * Create a new event instance.
     */
    public function __construct(string|null $fileName, string|null $imageContent, string|null $imageToDelete)
    {      
        $this->imageContent = $imageContent;
        $this->fileName =   $fileName;
        $this->imageToDelete = $imageToDelete;
    }

    /**
     * Get the channels the event should broadcast on.
     *
     * @return array<int, Channel>
     */
    public function broadcastOn(): array
    {
        return [
            new PrivateChannel('channel-name'),
        ];
    }
}
