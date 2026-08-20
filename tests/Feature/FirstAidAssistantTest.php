<?php

use App\Models\FirstAidSession;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

it('permet à un étudiant de démarrer une session sans appel externe', function () {
    $user = User::factory()->etudiant()->create();

    $response = $this->actingAs($user)->post(route('first-aid.store'));

    $session = FirstAidSession::first();
    expect($session)->not->toBeNull()
        ->and($session->events()->count())->toBe(1)
        ->and($session->events()->first()->event_type)->toBe('safety_gate');
    $response->assertRedirect(route('first-aid.show', $session));
});

it('priorise une absence de respiration et affiche une action alerte', function () {
    $user = User::factory()->etudiant()->create();
    $session = FirstAidSession::create(['user_id' => $user->id]);

    $this->actingAs($user)
        ->post(route('first-aid.answer', $session), ['answer' => 'not_breathing'])
        ->assertRedirect(route('first-aid.show', $session));

    $session->refresh();
    $payload = $session->events()->reorder()->latest('id')->first()->payload;

    expect($session->is_critical)->toBeTrue()
        ->and($session->protocol_key)->toBe('cardiac_arrest')
        ->and($payload['show_alert_action'])->toBeTrue()
        ->and($payload['steps'])->not->toBeEmpty();
});

it('interdit à un étudiant de consulter la session d’un autre étudiant', function () {
    $owner = User::factory()->etudiant()->create();
    $other = User::factory()->etudiant()->create();
    $session = FirstAidSession::create(['user_id' => $owner->id]);

    $this->actingAs($other)
        ->get(route('first-aid.show', $session))
        ->assertForbidden();
});

it('refuse toute réponse absente du référentiel', function () {
    $user = User::factory()->etudiant()->create();
    $session = FirstAidSession::create(['user_id' => $user->id]);

    $this->actingAs($user)
        ->post(route('first-aid.answer', $session), ['answer' => 'donner_un_medicament'])
        ->assertSessionHasErrors('answer');

    expect($session->events()->count())->toBe(0);
});

it('refuse l’assistant conversationnel aux autres rôles', function () {
    $admin = User::factory()->administrateur()->create();

    $this->actingAs($admin)
        ->get(route('first-aid.index'))
        ->assertForbidden();
});
