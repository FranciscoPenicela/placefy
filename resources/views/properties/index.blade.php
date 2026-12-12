@extends('layouts.app')

@section('title', 'Imóveis Disponíveis — Portal de Imóveis')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h3 mb-1">Imóveis Disponíveis</h1>
            <p class="text-muted mb-0">Explore opções para compra ou arrendamento.</p>
        </div>
    </div>

    <form method="GET" action="{{ route('properties.index') }}" class="card card-body shadow-sm mb-4">
        <div class="row g-3">
            <div class="col-md-4">
                <label for="q" class="form-label">Buscar por título, cidade ou bairro</label>
                <input
                    type="text"
                    id="q"
                    name="q"
                    value="{{ $filters['q'] }}"
                    class="form-control"
                    placeholder="Ex.: Maputo, Polana, T3..."
                >
            </div>

            <div class="col-md-3">
                <label for="type" class="form-label">Tipo de imóvel</label>
                <select id="type" name="type" class="form-select">
                    <option value="">Todos os tipos</option>
                    @foreach ($propertyTypes as $type)
                        <option value="{{ $type->slug }}" @selected($filters['type'] === $type->slug)>
                            {{ $type->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="col-md-3">
                <label for="listing_type" class="form-label">Finalidade</label>
                <select id="listing_type" name="listing_type" class="form-select">
                    <option value="">Venda e Aluguel</option>
                    <option value="sale" @selected($filters['listing_type'] === 'sale')>Venda</option>
                    <option value="rent" @selected($filters['listing_type'] === 'rent')>Aluguel</option>
                </select>
            </div>

            <div class="col-md-2 d-flex align-items-end gap-2">
                <button type="submit" class="btn btn-primary w-100">Filtrar</button>
                <a href="{{ route('properties.index') }}" class="btn btn-outline-secondary">Limpar</a>
            </div>
        </div>
    </form>

    @if ($properties->isEmpty())
        <div class="alert alert-info">
            Nenhum imóvel encontrado com os filtros selecionados.
        </div>
    @else
        <div class="row g-4">
            @foreach ($properties as $property)
                <div class="col-md-6 col-lg-4">
                    <x-property-card :property="$property" />
                </div>
            @endforeach
        </div>

        <div class="mt-4">
            {{ $properties->links() }}
        </div>
    @endif
@endsection