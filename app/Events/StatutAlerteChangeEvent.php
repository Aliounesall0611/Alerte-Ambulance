<?php

namespace App\Events;

use App\Models\Alerte;
use Illuminate\Broadcasting\Channel;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Contracts\Broadcasting\ShouldBroadcast;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class StatutAlerteChangeEvent implements ShouldBroadcast
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    public $alerte;

    public function __construct(Alerte $alerte)
    {
        $this->alerte = $alerte->load(['etudiant.user', 'ambulance.chauffeur']);
    }

    public function broadcastOn()
    {
        return [
            new Channel('alertes'),
            new PrivateChannel('alerte.' . $this->alerte->id),
            new PrivateChannel('ambulanciers')
        ];
    }

    public function broadcastAs()
    {
        return 'statut.change';
    }

    public function broadcastWith()
    {
        return [
            'id' => $this->alerte->id,
            'statut' => $this->alerte->statut,
            'statut_label' => $this->alerte->statut_label,
            'ambulance' => $this->alerte->ambulance ? [
                'id' => $this->alerte->ambulance->id,
                'immatriculation' => $this->alerte->ambulance->immatriculation,
                'chauffeur' => $this->alerte->ambulance->chauffeur ? $this->alerte->ambulance->chauffeur->name : null
            ] : null
        ];
    }
}
