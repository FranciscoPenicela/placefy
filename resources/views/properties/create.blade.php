@extends('layouts.app')

@section('title', 'Cadastrar Imóvel — Portal de Imóveis')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="h3 mb-0">Cadastrar Novo Imóvel</h1>
        <a href="{{ route('properties.index') }}" class="btn btn-outline-secondary btn-sm">
            ← Voltar para a listagem
        </a>
    </div>

    @if ($errors->any())
        <div class="alert alert-danger">
            <strong>Revise os campos abaixo antes de continuar:</strong>
            <ul class="mb-0 mt-2">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="POST" enctype="multipart/form-data" action="{{ route('properties.store') }}" class="card card-body shadow-sm">
        @csrf

        <div class="row g-3">
            <div class="col-md-8">
                <label for="title" class="form-label">Título do imóvel *</label>
                <input
                    type="text"
                    id="title"
                    name="title"
                    value="{{ old('title') }}"
                    class="form-control @error('title') is-invalid @enderror"
                    placeholder="Ex.: Apartamento T2 Renovado com Varanda"
                >
                @error('title')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="col-md-4">
                <label for="property_type_id" class="form-label">Tipo de imóvel *</label>
                <select
                    id="property_type_id"
                    name="property_type_id"
                    class="form-select @error('property_type_id') is-invalid @enderror"
                >
                    <option value="">Selecione...</option>
                    @foreach ($propertyTypes as $type)
                        <option value="{{ $type->id }}" @selected((string) old('property_type_id') === (string) $type->id)>
                            {{ $type->name }}
                        </option>
                    @endforeach
                </select>
                @error('property_type_id')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="col-md-4">
                <label for="listing_type" class="form-label">Finalidade *</label>
                <select
                    id="listing_type"
                    name="listing_type"
                    class="form-select @error('listing_type') is-invalid @enderror"
                >
                    <option value="sale" @selected(old('listing_type', 'sale') === 'sale')>Venda</option>
                    <option value="rent" @selected(old('listing_type') === 'rent')>Aluguel</option>
                </select>
                @error('listing_type')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="col-md-4">
                <label for="status" class="form-label">Status *</label>
                <select
                    id="status"
                    name="status"
                    class="form-select @error('status') is-invalid @enderror"
                >
                    <option value="available" @selected(old('status', 'available') === 'available')>Disponível</option>
                    <option value="reserved" @selected(old('status') === 'reserved')>Reservado</option>
                    <option value="sold" @selected(old('status') === 'sold')>Vendido</option>
                    <option value="rented" @selected(old('status') === 'rented')>Arrendado</option>
                </select>
                @error('status')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="col-md-4">
                <label for="price" class="form-label">Preço *</label>
                <input
                    type="number"
                    step="0.01"
                    min="0.01"
                    id="price"
                    name="price"
                    value="{{ old('price') }}"
                    class="form-control @error('price') is-invalid @enderror"
                >
                @error('price')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="col-md-4">
                <label for="city" class="form-label">Cidade *</label>
                <input
                    type="text"
                    id="city"
                    name="city"
                    value="{{ old('city') }}"
                    class="form-control @error('city') is-invalid @enderror"
                >
                @error('city')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="col-md-4">
                <label for="neighborhood" class="form-label">Bairro</label>
                <input
                    type="text"
                    id="neighborhood"
                    name="neighborhood"
                    value="{{ old('neighborhood') }}"
                    class="form-control @error('neighborhood') is-invalid @enderror"
                >
                @error('neighborhood')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="col-md-4">
                <label for="address" class="form-label">Endereço</label>
                <input
                    type="text"
                    id="address"
                    name="address"
                    value="{{ old('address') }}"
                    class="form-control @error('address') is-invalid @enderror"
                >
                @error('address')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="col-6 col-md-3">
                <label for="bedrooms" class="form-label">Quartos *</label>
                <input
                    type="number"
                    min="0"
                    id="bedrooms"
                    name="bedrooms"
                    value="{{ old('bedrooms', 0) }}"
                    class="form-control @error('bedrooms') is-invalid @enderror"
                >
                @error('bedrooms')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="col-6 col-md-3">
                <label for="bathrooms" class="form-label">Banheiros *</label>
                <input
                    type="number"
                    min="0"
                    id="bathrooms"
                    name="bathrooms"
                    value="{{ old('bathrooms', 0) }}"
                    class="form-control @error('bathrooms') is-invalid @enderror"
                >
                @error('bathrooms')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="col-6 col-md-3">
                <label for="parking_spaces" class="form-label">Vagas *</label>
                <input
                    type="number"
                    min="0"
                    id="parking_spaces"
                    name="parking_spaces"
                    value="{{ old('parking_spaces', 0) }}"
                    class="form-control @error('parking_spaces') is-invalid @enderror"
                >
                @error('parking_spaces')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="col-6 col-md-3">
                <label for="area_sqm" class="form-label">Área (m²)</label>
                <input
                    type="number"
                    step="0.01"
                    min="0.01"
                    id="area_sqm"
                    name="area_sqm"
                    value="{{ old('area_sqm') }}"
                    class="form-control @error('area_sqm') is-invalid @enderror"
                >
                @error('area_sqm')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="col-12">
                <label for="photos" class="form-label">Fotos do imóvel (JPG, PNG ou WEBP — até 4 MB cada)</label>
                <input
                    type="file"
                    id="photos"
                    name="photos[]"
                    multiple
                    accept=".jpg,.jpeg,.png,.webp,image/jpeg,image/png,image/webp"
                    class="form-control @error('photos') is-invalid @enderror @error('photos.*') is-invalid @enderror"
                >
                @error('photos')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
                @error('photos.*')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="col-12">
                <label for="description" class="form-label">Descrição</label>
                <textarea
                    id="description"
                    name="description"
                    rows="4"
                    class="form-control @error('description') is-invalid @enderror"
                >{{ old('description') }}</textarea>
                @error('description')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="col-12">
                <div class="form-check">
                    <input
                        type="checkbox"
                        id="is_featured"
                        name="is_featured"
                        value="1"
                        class="form-check-input"
                        @checked(old('is_featured', false))
                    >
                    <label for="is_featured" class="form-check-label">
                        Marcar como imóvel em destaque
                    </label>
                </div>
            </div>

            <div class="col-12 pt-2">
                <button type="submit" class="btn btn-primary">Salvar Imóvel</button>
            </div>
        </div>
    </form>
@endsection