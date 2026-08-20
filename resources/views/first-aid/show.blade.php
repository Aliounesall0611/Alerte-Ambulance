@extends('layouts.app')

@section('title', 'Discussion de premiers secours')

@push('styles')
<style>
    .chat-shell { max-width: 900px; margin: 0 auto; }
    .chat-top { position: sticky; top: 8px; z-index: 5; display: flex; align-items: center; justify-content: space-between; gap: 12px; background: var(--app-surface, #fff); border: 1px solid var(--app-border, #e2e8f0); padding: 14px 16px; border-radius: 14px; }
    .chat-top h1 { font-size: 1.05rem; font-weight: 900; margin: 0; }
    .chat-emergency { background: var(--app-primary); color: #fff; border-radius: 10px; padding: 10px 14px; font-weight: 800; text-decoration: none; white-space: nowrap; }
    .alert-tracker { margin-top: 12px; padding: 12px 16px; border-radius: 12px; background: var(--app-info-soft, #eff6ff); border: 1px solid var(--app-border, #e2e8f0); }
    .messages { display: grid; gap: 16px; margin: 20px 0; }
    .message { max-width: 86%; border-radius: 16px; padding: 16px; }
    .message-assistant { background: var(--app-surface, #fff); border: 1px solid var(--app-border, #e2e8f0); }
    .message-user { margin-left: auto; background: var(--app-primary); color: #fff; padding: 11px 15px; }
    .message-critical { border: 2px solid var(--app-primary); }
    .message h2 { font-size: 1.12rem; font-weight: 900; }
    .protocol-summary { font-weight: 700; }
    .protocol-steps { counter-reset: aid-step; display: grid; gap: 10px; padding: 0; list-style: none; }
    .protocol-steps li { counter-increment: aid-step; display: grid; grid-template-columns: 30px 1fr; gap: 9px; align-items: start; }
    .protocol-steps li::before { content: counter(aid-step); width: 27px; height: 27px; border-radius: 50%; display: grid; place-items: center; background: var(--app-primary); color: white; font-weight: 800; }
    .avoid-box { background: var(--app-danger-soft, #fff1f2); border-left: 4px solid var(--app-primary); padding: 12px; border-radius: 8px; }
    .answer-grid { display: grid; grid-template-columns: repeat(2, minmax(0,1fr)); gap: 10px; margin-top: 14px; }
    .answer-button { width: 100%; min-height: 50px; border: 1px solid var(--app-border, #cbd5e1); background: var(--app-surface, #fff); color: var(--app-text, #0f172a); border-radius: 11px; padding: 10px; font-weight: 750; text-align: left; }
    .answer-button.critical { border-color: var(--app-primary); color: var(--app-primary-dark); }
    .sources { font-size: .8rem; color: var(--app-text-muted, #64748b); border-top: 1px solid var(--app-border, #e2e8f0); padding-top: 14px; }
    @media (max-width: 620px) { .message { max-width: 100%; } .answer-grid { grid-template-columns: 1fr; } .chat-top { align-items: flex-start; } .chat-emergency { padding: 9px 10px; } }
</style>
@endpush

@section('content')
<div class="chat-shell">
    <header class="chat-top">
        <div><h1><i class="bi bi-heart-pulse-fill text-danger me-2"></i>Assistant de premiers secours</h1><small>Référentiel institutionnel • Version {{ config('first_aid.version') }}</small></div>
        <a href="{{ route('alertes.create') }}" class="chat-emergency"><i class="bi bi-exclamation-triangle-fill me-1"></i>Alerte</a>
    </header>

    @if($session->alerte)
        <div class="alert-tracker"><strong>Alerte liée : {{ $session->alerte->reference }}</strong> — {{ str_replace('_', ' ', $session->alerte->statut_v2 ?? $session->alerte->statut) }} <a class="ms-2" href="{{ route('alertes.show', $session->alerte->id) }}">Consulter</a></div>
    @endif

    <main class="messages" aria-live="polite">
        @foreach($session->events as $event)
            @php($payload = $event->payload)
            @if($event->actor === 'user')
                <div class="message message-user">{{ $payload['label'] ?? 'Réponse envoyée' }}</div>
            @else
                <article class="message message-assistant {{ ($payload['critical'] ?? false) ? 'message-critical' : '' }}">
                    <h2>{{ $payload['title'] ?? 'Premiers secours' }}</h2>
                    <p class="protocol-summary">{{ $payload['summary'] ?? '' }}</p>
                    @if(!empty($payload['steps']))
                        <ol class="protocol-steps">@foreach($payload['steps'] as $step)<li>{{ $step }}</li>@endforeach</ol>
                    @endif
                    @if(!empty($payload['avoid']))
                        <div class="avoid-box"><strong>À ne pas faire</strong><ul class="mb-0 mt-1">@foreach($payload['avoid'] as $avoid)<li>{{ $avoid }}</li>@endforeach</ul></div>
                    @endif
                    @if(!empty($payload['show_alert_action']))
                        <a href="{{ route('alertes.create') }}" class="btn btn-danger fw-bold mt-3"><i class="bi bi-exclamation-triangle-fill me-1"></i>Déclencher une alerte maintenant</a>
                    @endif
                    @if(!$session->completed_at && !empty($payload['options']))
                        <div class="answer-grid">
                            @foreach($payload['options'] as $option)
                                <form method="POST" action="{{ route('first-aid.answer', $session) }}">@csrf
                                    <button type="submit" name="answer" value="{{ $option['value'] }}" class="answer-button {{ ($option['critical'] ?? false) ? 'critical' : '' }}">{{ $option['label'] }}</button>
                                </form>
                            @endforeach
                        </div>
                    @endif
                </article>
            @endif
        @endforeach
    </main>

    <footer class="sources">
        <strong>Sources du référentiel :</strong>
        @foreach($sources as $source)<a href="{{ $source['url'] }}" target="_blank" rel="noopener noreferrer">{{ $source['name'] }}</a>{{ !$loop->last ? ' • ' : '' }}@endforeach
        <p class="mt-2 mb-0">Cet outil ne remplace pas un médecin et ne recommande aucun médicament. Suivez toujours les instructions des professionnels.</p>
    </footer>
</div>
@endsection
