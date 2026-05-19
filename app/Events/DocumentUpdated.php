<?php

namespace App\Events;

use Illuminate\Broadcasting\Channel;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Contracts\Broadcasting\ShouldBroadcast;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class DocumentUpdated implements ShouldBroadcast
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    public $documentId;
    public $content;
    public $user;

    public function __construct($documentId, $content, $user)
    {
        $this->documentId = $documentId;
        $this->content = $content;
        $this->user = $user;
    }

    public function broadcastOn(): array
    {
        return [
            new Channel('document.' . $this->documentId),
        ];
    }
}