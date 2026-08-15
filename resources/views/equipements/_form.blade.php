@php
    $edition = isset($equipement);
@endphp

<div class="equipment-form-grid">

    <div class="equipment-field">

        <label
            for="code"
            class="equipment-label"
        >
            Code
        </label>

        <input
            type="text"
            id="code"
            name="code"
            maxlength="50"
            class="equipment-control"
            value="{{ old('code', $equipement->code ?? '') }}"
            placeholder="Ex. DEF-001"
            required
        >

        @error('code')
            <span class="equipment-error">
                {{ $message }}
            </span>
        @enderror

    </div>


    <div class="equipment-field">

        <label
            for="nom"
            class="equipment-label"
        >
            Nom
        </label>

        <input
            type="text"
            id="nom"
            name="nom"
            maxlength="150"
            class="equipment-control"
            value="{{ old('nom', $equipement->nom ?? '') }}"
            placeholder="Nom de l'équipement"
            required
        >

        @error('nom')
            <span class="equipment-error">
                {{ $message }}
            </span>
        @enderror

    </div>


    <div class="equipment-field full">

        <label
            for="categorie"
            class="equipment-label"
        >
            Catégorie
        </label>

        <input
            type="text"
            id="categorie"
            name="categorie"
            maxlength="100"
            class="equipment-control"
            value="{{ old('categorie', $equipement->categorie ?? '') }}"
            placeholder="Ex. Réanimation, transport, diagnostic..."
        >

        @error('categorie')
            <span class="equipment-error">
                {{ $message }}
            </span>
        @enderror

    </div>


    <div class="equipment-field full">

        <label
            for="description"
            class="equipment-label"
        >
            Description
        </label>

        <textarea
            id="description"
            name="description"
            maxlength="5000"
            class="equipment-control equipment-textarea"
            placeholder="Description, caractéristiques ou observations..."
        >{{ old('description', $equipement->description ?? '') }}</textarea>

        @error('description')
            <span class="equipment-error">
                {{ $message }}
            </span>
        @enderror

    </div>

</div>


<div class="equipment-form-actions">

    <a
        href="{{ route('equipements.index') }}"
        class="equipment-button secondary"
    >
        Annuler
    </a>

    <button
        type="submit"
        class="equipment-button primary"
    >
        <i class="bi bi-check-circle-fill"></i>

        {{ $edition
            ? 'Enregistrer les modifications'
            : 'Ajouter au catalogue'
        }}
    </button>

</div>