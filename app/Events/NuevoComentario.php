<?php

namespace App\Events;



use Illuminate\Broadcasting\Channel;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Contracts\Broadcasting\ShouldBroadcast;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class NuevoComentario implements ShouldBroadcast
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    public $comentario; // DEBE SER PUBLIC

    public function __construct($comentario)
    {
        $this->comentario = $comentario;
    }

    public function broadcastOn(): array
    {
        return [new Channel('muro-comentarios')];
    }
}
