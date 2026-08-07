<?php

namespace App\Events;

use App\Models\Alerte;
use Illuminate\Broadcasting\Channel;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Broadcasting\PresenceChannel;
use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcast;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class NouvelleAlerteEvent implements ShouldBroadcast
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    public $alerte;

    public function __construct(Alerte $alerte)
    {
        $this->alerte = $alerte->load(['etudiant.user']);
    }

    public function broadcastOn()
    {
        return [
            new Channel('alertes'),
            new PrivateChannel('administrateurs')
        ];
    }

    public function broadcastAs()
    {
        return 'nouvelle.alerte';
    }

    public function broadcastWith()
    {
        return [
            'id' => $this->alerte->id,
            'description' => $this->alerte->description_etat,
            'etudiant' => $this->alerte->etudiant->full_name,
            'localisation' => $this->alerte->localisation,
            'latitude' => $this->alerte->latitude,
            'longitude' => $this->alerte->longitude,
            'niveau_urgence' => $this->alerte->niveau_urgence,
            'date_heure' => $this->alerte->date_heure->format('H:i:s'),
            'statut' => $this->alerte->statut
        ];
    }
}
