@extends('layouts.app')

@section('title', 'Assistant de premiers secours')

@push('styles')
<style>
    .aid-landing { max-width: 1040px; margin: 0 auto; }
    .aid-hero { background: var(--app-surface, #fff); border: 1px solid var(--app-border, #e2e8f0); border-radius: 22px; padding: clamp(22px, 5vw, 48px); }
    .aid-kicker { color: var(--app-primary); font-weight: 800; letter-spacing: .04em; text-transform: uppercase; font-size: .78rem; }
    .aid-hero h1 { margin: 8px 0 12px; font-weight: 900; font-size: clamp(1.8rem, 4vw, 3rem); }
    .aid-hero p { color: var(--app-text-muted, #64748b); max-width: 720px; font-size: 1.05rem; }
    .aid-actions { display: flex; gap: 12px; flex-wrap: wrap; margin-top: 24px; }
    .aid-start, .aid-emergency { border: 0; border-radius: 12px; min-height: 48px; padding: 12px 20px; font-weight: 800; }
    .aid-start { background: var(--app-primary); color: #fff; }
    .aid-emergency { background: var(--app-danger-soft, #fee2e2); color: var(--app-primary-dark); text-decoration: none; display: inline-flex; align-items: center; }
    .aid-warning { margin-top: 18px; padding: 14px 16px; border-left: 4px solid var(--app-warning); background: var(--app-warning-soft, #fffbeb); border-radius: 8px; }
    .aid-grid { display: grid; grid-template-columns: 1.4fr .8fr; gap: 18px; margin-top: 20px; }
    .aid-panel { background: var(--app-surface, #fff); border: 1px solid var(--app-border, #e2e8f0); border-radius: 16px; padding: 20px; }
    .aid-panel h2 { font-size: 1.05rem; font-weight: 800; }
    .aid-list { list-style: none; padding: 0; margin: 14px 0 0; display: grid; gap: 10px; }
    .aid-list a { color: var(--app-text, #0f172a); text-decoration: none; display: flex; justify-content: space-between; padding: 10px 0; border-bottom: 1px solid var(--app-border, #e2e8f0); }
    @media (max-width: 760px) { .aid-grid { grid-template-columns: 1fr; } .aid-actions > * { width: 100%; justify-content: center; } }
</style>
@endpush

@section('content')
<div class="aid-landing">
    <section class="aid-hero" aria-labelledby="aid-title">
        <div class="aid-kicker">Secouriste virtuel</div>
        <h1 id="aid-title">Que se passe-t-il ?</h1>
        <p>Je vous guide avec des consignes courtes issues d’un référentiel de premiers secours. En cas de danger immédiat, déclenchez une alerte sans attendre.</p>

        <div class="aid-actions">
            <form method="POST" action="{{ route('first-aid.store') }}">
                @csrf
                <button class="aid-start" type="submit"><i class="bi bi-chat-heart-fill me-2"></i>Commencer la discussion</button>
            </form>
            <a class="aid-emergency" href="{{ route('alertes.create') }}"><i class="bi bi-exclamation-triangle-fill me-2"></i>Déclencher une alerte</a>
        </div>

        <div class="aid-warning" role="note"><strong>Important :</strong> cet assistant ne pose aucun diagnostic et ne remplace pas les secours ou un médecin.</div>
    </section>

    <div class="aid-grid">
        <section class="aid-panel">
            <h2>Conversations récentes</h2>
            @if($sessions->isEmpty())
                <p class="mb-0 text-secondary">Aucune conversation pour le moment.</p>
            @else
                <ul class="aid-list">
                    @foreach($sessions as $item)
                        <li><a href="{{ route('first-aid.show', $item) }}"><span>{{ $item->created_at->translatedFormat('d M Y à H:i') }}</span><span>{{ $item->completed_at ? 'Terminée' : 'En cours' }} →</span></a></li>
                    @endforeach
                </ul>
            @endif
        </section>
        <aside class="aid-panel">
            <h2>Alertes en cours</h2>
            @forelse($activeAlerts as $alerte)
                <a href="{{ route('alertes.show', $alerte->id) }}" class="d-block text-decoration-none mb-2"><strong>{{ $alerte->reference }}</strong><br><small>{{ str_replace('_', ' ', $alerte->statut_v2 ?? $alerte->statut) }}</small></a>
            @empty
                <p class="mb-0 text-secondary">Aucune alerte active.</p>
            @endforelse
        </aside>
    </div>
</div>
@endsection
