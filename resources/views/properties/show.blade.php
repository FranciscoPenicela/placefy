@extends('layouts.app')

@section('title', $property->title . ' — Portal de Imóveis')

@section('content')
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
        <a href="{{ route('properties.index') }}" class="btn btn-outline-secondary btn-sm">
            ← Voltar para a listagem
        </a>

        @auth
            <div class="d-flex gap-2">
                <a href="{{ route('properties.edit', $property) }}" class="btn btn-warning btn-sm">
                    Editar
                </a>

                <form
                    method="POST"
                    action="{{ route('properties.destroy', $property) }}"
                    onsubmit="return confirm('Tem certeza de que deseja excluir este imóvel?');"
                >
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger btn-sm">
                        Excluir
                    </button>
                </form>
            </div>
        @endauth
    </div>

    <div class="card shadow-sm mb-5">
        <div class="card-body p-4">
            <div class="d-flex flex-wrap justify-content-between align-items-start gap-3 mb-3">
                <div>
                    <div class="d-flex gap-2 mb-2">
                        <span class="badge bg-secondary">{{ $property->propertyType->name }}</span>
                        <span class="badge {{ $property->listing_type === 'sale' ? 'bg-success' : 'bg-info text-dark' }}">
                            {{ $property->listing_type === 'sale' ? 'Venda' : 'Aluguel' }}
                        </span>
                        @if ($property->is_featured)
                            <span class="badge bg-warning text-dark">Destaque</span>
                        @endif
                    </div>

                    <h1 class="h2 mb-1">{{ $property->title }}</h1>
                    <p class="text-muted mb-0">
                        {{ $property->city }}
                        @if ($property->neighborhood)
                            — {{ $property->neighborhood }}
                        @endif
                        @if ($property->address)
                            ({{ $property->address }})
                        @endif
                    </p>
                </div>

                <div class="text-md-end">
                    <span class="text-muted small d-block">Valor</span>
                    <span class="fs-3 fw-bold text-primary">
                        {{ number_format((float) $property->price, 2, ',', '.') }} MT
                    </span>
                    @if ($property->listing_type === 'rent')
                        <span class="text-muted">/ mês</span>
                    @endif
                </div>
            </div>

            <hr>

            @if ($property->images->isNotEmpty())
                <h2 class="h5 mt-3 mb-3">Galeria de Fotos</h2>
                <div class="row g-3 mb-4">
                    @foreach ($property->images as $image)
                        <div class="col-sm-6 col-md-4">
                            <img
                                src="{{ $image->url }}"
                                alt="{{ $property->title }}"
                                class="img-fluid rounded border"
                                style="height: 200px; width: 100%; object-fit: cover;"
                            >
                        </div>
                    @endforeach
                </div>
            @endif

            <div class="row text-center g-3 my-3">
                <div class="col-6 col-md-3">
                    <div class="border rounded p-3 bg-light">
                        <div class="text-muted small">Quartos</div>
                        <div class="fs-5 fw-semibold">{{ $property->bedrooms }}</div>
                    </div>
                </div>
                <div class="col-6 col-md-3">
                    <div class="border rounded p-3 bg-light">
                        <div class="text-muted small">Banheiros</div>
                        <div class="fs-5 fw-semibold">{{ $property->bathrooms }}</div>
                    </div>
                </div>
                <div class="col-6 col-md-3">
                    <div class="border rounded p-3 bg-light">
                        <div class="text-muted small">Vagas</div>
                        <div class="fs-5 fw-semibold">{{ $property->parking_spaces }}</div>
                    </div>
                </div>
                <div class="col-6 col-md-3">
                    <div class="border rounded p-3 bg-light">
                        <div class="text-muted small">Área</div>
                        <div class="fs-5 fw-semibold">
                            {{ $property->area_sqm ? rtrim(rtrim(number_format((float) $property->area_sqm, 2, '.', ''), '0'), '.') . ' m²' : '—' }}
                        </div>
                    </div>
                </div>
            </div>

            <h2 class="h5 mt-4">Descrição do Imóvel</h2>
            <p class="text-body mb-0">
                {{ $property->description ?: 'Nenhuma descrição detalhada informada para este imóvel.' }}
            </p>
        </div>
    </div>

    @guest
        <div class="card shadow-sm mb-5">
            <div class="card-body p-4">
                <h2 class="h4 mb-1">Tenho Interesse / Agendar Visita</h2>
                <p class="text-muted small mb-4">
                    Preencha seus dados para falar sobre este imóvel ou sugerir uma data de visita.
                </p>

                @if ($errors->any())
                    <div class="alert alert-danger">
                        <strong>Verifique os campos do formulário de contato:</strong>
                        <ul class="mb-0 mt-2">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form method="POST" action="{{ route('properties.inquiries.store', $property) }}">
                    @csrf

                    <div class="row g-3">
                        <div class="col-md-6">
                            <label for="inquiry_name" class="form-label">Seu nome *</label>
                            <input
                                type="text"
                                id="inquiry_name"
                                name="name"
                                value="{{ old('name') }}"
                                class="form-control @error('name') is-invalid @enderror"
                            >
                            @error('name')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6">
                            <label for="inquiry_email" class="form-label">E-mail *</label>
                            <input
                                type="email"
                                id="inquiry_email"
                                name="email"
                                value="{{ old('email') }}"
                                class="form-control @error('email') is-invalid @enderror"
                            >
                            @error('email')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6">
                            <label for="inquiry_phone" class="form-label">Telefone / WhatsApp</label>
                            <input
                                type="text"
                                id="inquiry_phone"
                                name="phone"
                                value="{{ old('phone') }}"
                                class="form-control @error('phone') is-invalid @enderror"
                            >
                            @error('phone')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6">
                            <label for="preferred_visit_date" class="form-label">Data preferencial para visita</label>
                            <input
                                type="date"
                                id="preferred_visit_date"
                                name="preferred_visit_date"
                                min="{{ now()->toDateString() }}"
                                value="{{ old('preferred_visit_date') }}"
                                class="form-control @error('preferred_visit_date') is-invalid @enderror"
                            >
                            @error('preferred_visit_date')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-12">
                            <label for="inquiry_message" class="form-label">Mensagem *</label>
                            <textarea
                                id="inquiry_message"
                                name="message"
                                rows="3"
                                class="form-control @error('message') is-invalid @enderror"
                                placeholder="Ex.: Gostaria de visitar no período da tarde ou saber mais detalhes sobre o imóvel."
                            >{{ old('message') }}</textarea>
                            @error('message')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-12">
                            <button type="submit" class="btn btn-primary">Enviar Solicitação</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    @endguest

    @if ($relatedProperties->isNotEmpty())
        <section class="mb-4">
            <h2 class="h4 mb-3">Outros imóveis do tipo {{ $property->propertyType->name }}</h2>
            <div class="row g-4">
                @foreach ($relatedProperties as $related)
                    <div class="col-md-6 col-lg-4">
                        <x-property-card :property="$related" />
                    </div>
                @endforeach
            </div>
        </section>
    @endif
@endsection