<?php

namespace App\Services;

use App\Models\FirstAidSession;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class FirstAidProtocolService
{
    public function start(FirstAidSession $session): FirstAidSession
    {
        $session->events()->create([
            'actor' => 'assistant',
            'event_type' => 'safety_gate',
            'payload' => [
                'title' => 'Je suis là pour vous guider',
                'summary' => 'Choisissez immédiatement ce qui décrit le mieux la situation. En cas de doute, déclenchez une alerte.',
                'options' => $this->initialOptions(),
                'source_version' => config('first_aid.version'),
            ],
        ]);

        return $session->load('events', 'alerte');
    }

    public function answer(FirstAidSession $session, string $answer): FirstAidSession
    {
        $definition = config("first_aid.answers.{$answer}");
        $protocolKey = Arr::get($definition, 'protocol');
        $protocol = config("first_aid.protocols.{$protocolKey}");

        if (! $definition || ! $protocol) {
            throw ValidationException::withMessages(['answer' => 'Cette réponse n’est pas disponible.']);
        }

        return DB::transaction(function () use ($session, $answer, $definition, $protocolKey, $protocol) {
            $session->events()->create([
                'actor' => 'user',
                'event_type' => 'structured_answer',
                'payload' => ['code' => $answer, 'label' => $definition['label']],
            ]);

            $critical = (bool) ($definition['critical'] ?? false);
            $completed = $answer === 'help_arrived';

            $session->update([
                'protocol_key' => $protocolKey,
                'current_node' => $completed ? 'completed' : 'monitoring',
                'is_critical' => $session->is_critical || $critical,
                'completed_at' => $completed ? now() : null,
            ]);

            $session->events()->create([
                'actor' => 'assistant',
                'event_type' => $critical ? 'critical_protocol' : 'protocol',
                'payload' => [
                    'title' => $protocol['title'],
                    'summary' => $protocol['summary'],
                    'steps' => $protocol['steps'],
                    'avoid' => $protocol['avoid'],
                    'critical' => $critical,
                    'show_alert_action' => $critical || $answer === 'worse',
                    'options' => $completed ? [] : $this->followUpOptions(),
                    'protocol_key' => $protocolKey,
                    'source_version' => config('first_aid.version'),
                ],
            ]);

            return $session->fresh(['events', 'alerte']);
        });
    }

    private function initialOptions(): array
    {
        $keys = ['not_breathing', 'unconscious', 'severe_breathing', 'severe_bleeding', 'chest_pain', 'choking', 'seizure', 'burn', 'trauma', 'malaise'];

        return collect($keys)->map(fn (string $key) => [
            'value' => $key,
            'label' => config("first_aid.answers.{$key}.label"),
            'critical' => (bool) config("first_aid.answers.{$key}.critical"),
        ])->all();
    }

    private function followUpOptions(): array
    {
        return collect(['worse', 'same', 'help_arrived'])->map(fn (string $key) => [
            'value' => $key,
            'label' => config("first_aid.answers.{$key}.label"),
            'critical' => (bool) config("first_aid.answers.{$key}.critical"),
        ])->all();
    }
}
