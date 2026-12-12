@props(['property'])

<div class="card h-100 shadow-sm">
    @if ($property->coverImage)
        <img
            src="{{ $property->coverImage->url }}"
            alt="{{ $property->title }}"
            class="card-img-top"
            style="height: 190px; object-fit: cover;"
        >
    @endif
    
    <div class="card-body d-flex flex-column">
        <div class="d-flex justify-content-between align-items-start gap-2 mb-2">
            <span class="badge bg-secondary">
                {{ $property->propertyType->name }}
            </span>
            <span class="badge {{ $property->listing_type === 'sale' ? 'bg-success' : 'bg-info text-dark' }}">
                {{ $property->listing_type === 'sale' ? 'Venda' : 'Aluguel' }}
            </span>
        </div>

        <h2 class="h5 card-title">
            <a href="{{ route('properties.show', $property) }}" class="text-decoration-none text-dark stretched-link">
                {{ $property->title }}
            </a>
        </h2>

        <p class="text-muted small mb-2">
            {{ $property->city }}
            @if ($property->neighborhood)
                — {{ $property->neighborhood }}
            @endif
        </p>

        <p class="fs-5 fw-bold text-primary mb-3">
            {{ number_format((float) $property->price, 2, ',', '.') }} MT
            @if ($property->listing_type === 'rent')
                <span class="fs-6 fw-normal text-muted">/ mês</span>
            @endif
        </p>

        <ul class="list-inline small text-muted mt-auto mb-0">
            <li class="list-inline-item"><strong>{{ $property->bedrooms }}</strong> quartos</li>
            <li class="list-inline-item">• <strong>{{ $property->bathrooms }}</strong> banheiros</li>
            @if ($property->area_sqm)
                <li class="list-inline-item">• <strong>{{ rtrim(rtrim(number_format((float) $property->area_sqm, 2, '.', ''), '0'), '.') }}</strong> m²</li>
            @endif
        </ul>
    </div>
</div>