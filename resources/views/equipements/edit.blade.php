@extends('layouts.app')

@section('title', 'Modifier un équipement')

@section('content')

<style>
    .equipment-editor-v2 {
        --eq-red: #dc2626;
        --eq-dark: #0f172a;
        --eq-text: #334155;
        --eq-muted: #64748b;
        --eq-border: #e2e8f0;
        --eq-bg: #f8fafc;

        max-width: 950px;
        margin: 0 auto;
        padding-bottom: 50px;
    }

    .equipment-editor-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 15px;
        flex-wrap: wrap;
        margin-bottom: 18px;
    }

    .equipment-editor-header h1 {
        margin: 0;
        color: var(--eq-dark);
        font-size: 1.55rem;
        font-weight: 950;
        letter-spacing: -.04em;
    }

    .equipment-editor-header p {
        margin: 6px 0 0;
        color: var(--eq-muted);
        font-size: .58rem;
    }

    .equipment-back {
        padding: 9px 12px;
        border: 1px solid var(--eq-border);
        border-radius: 10px;
        color: var(--eq-muted);
        background: white;
        text-decoration: none;
        font-size: .53rem;
        font-weight: 850;
    }

    .equipment-editor-card {
        border: 1px solid var(--eq-border);
        border-radius: 18px;
        background: white;
        box-shadow: 0 10px 35px rgba(15,23,42,.05);
    }

    .equipment-editor-body {
        padding: 20px;
    }

    .equipment-form-grid {
        display: grid;
        grid-template-columns: repeat(2,1fr);
        gap: 14px;
    }

    .equipment-field.full {
        grid-column: 1 / -1;
    }

    .equipment-label {
        display: block;
        margin-bottom: 6px;
        color: var(--eq-text);
        font-size: .54rem;
        font-weight: 850;
    }

    .equipment-control {
        width: 100%;
        min-height: 43px;
        padding: 10px 11px;
        border: 1.5px solid var(--eq-border);
        border-radius: 10px;
        color: var(--eq-dark);
        background: var(--eq-bg);
        outline: none;
        font-size: .58rem;
    }

    .equipment-control:focus {
        border-color: var(--eq-red);
        background: white;
        box-shadow: 0 0 0 4px rgba(220,38,38,.07);
    }

    .equipment-textarea {
        min-height: 120px;
        resize: vertical;
    }

    .equipment-error {
        display: block;
        margin-top: 5px;
        color: #dc2626;
        font-size: .47rem;
    }

    .equipment-form-actions {
        display: flex;
        justify-content: flex-end;
        gap: 8px;
        margin-top: 20px;
        padding-top: 17px;
        border-top: 1px solid var(--eq-border);
    }

    .equipment-button {
        min-height: 41px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 7px;
        padding: 9px 15px;
        border-radius: 10px;
        font-size: .54rem;
        font-weight: 900;
        text-decoration: none;
    }

    .equipment-button.secondary {
        color: var(--eq-muted);
        border: 1px solid var(--eq-border);
        background: white;
    }

    .equipment-button.primary {
        border: 0;
        color: white;
        background: linear-gradient(135deg,#ef4444,#991b1b);
    }

    .equipment-errors {
        margin-bottom: 15px;
        padding: 11px 13px;
        border: 1px solid #fecaca;
        border-radius: 11px;
        color: #991b1b;
        background: #fef2f2;
        font-size: .51rem;
    }

    @media (max-width: 650px) {
        .equipment-form-grid {
            grid-template-columns: 1fr;
        }

        .equipment-field.full {
            grid-column: auto;
        }
    }
</style>


<div class="equipment-editor-v2">

    <header class="equipment-editor-header">

        <div>
            <h1>Modifier l'équipement</h1>

            <p>
                {{ $equipement->code }}
                ·
                {{ $equipement->nom }}
            </p>
        </div>

        <a
            href="{{ route('equipements.index') }}"
            class="equipment-back"
        >
            <i class="bi bi-arrow-left"></i>
            Retour
        </a>

    </header>


    @if($errors->any())

        <div class="equipment-errors">

            @foreach($errors->all() as $error)
                <div>{{ $error }}</div>
            @endforeach

        </div>

    @endif


    <section class="equipment-editor-card">

        <div class="equipment-editor-body">

            <form
                method="POST"
                action="{{ route('equipements.update', $equipement) }}"
            >
                @csrf
                @method('PUT')

                @include(
                    'equipements._form',
                    [
                        'equipement' => $equipement,
                    ]
                )
            </form>

        </div>

    </section>

</div>

@endsection