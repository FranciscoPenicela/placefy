@extends('layouts.app')

@section('title', 'Solicitações de Visita')

@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
    <div>
        <h1 class="h3 mb-1">Solicitações de Visita</h1>
        <p class="text-muted mb-0">Contatos e pedidos de agendamento enviados pelos visitantes.</p>
    </div>

    <a href="{{ route('properties.index') }}" class="btn btn-outline-secondary btn-sm">
        ← Voltar para a listagem
    </a>
</div>

<form method="GET" action="{{ route('inquiries.index') }}" class="row g-2 mb-4">
    <div class="col-md-5">
        <input
            type="text"
            name="search"
            value="{{ $filters['search'] }}"
            class="form-control"
            placeholder="Buscar por nome ou e-mail..."
        >
    </div>

    <div class="col-md-5">
        <select name="property_id" class="form-select">
            <option value="">Todos os imóveis</option>
            @foreach ($properties as $property)
                <option
                    value="{{ $property->id }}"
                    @selected($filters['property_id'] === $property->id)
                >
                    {{ $property->title }}
                </option>
            @endforeach
        </select>
    </div>

    <div class="col-md-2 d-flex gap-2">
        <button type="submit" class="btn btn-primary w-100">Filtrar</button>
        @if ($filters['search'] !== '' || $filters['property_id'])
            <a href="{{ route('inquiries.index') }}" class="btn btn-outline-secondary">Limpar</a>
        @endif
    </div>
</form>

@if ($inquiries->isEmpty())
    <div class="alert alert-info">
        Nenhuma solicitação de visita encontrada com os critérios atuais.
    </div>
@else
    <div class="table-responsive">
        <table class="table table-striped table-hover align-middle">
            <thead class="table-light">
                <tr>
                    <th>Interessado</th>
                    <th>Contato</th>
                    <th>Imóvel</th>
                    <th>Visita Preferencial</th>
                    <th>Mensagem</th>
                    <th>Recebido em</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($inquiries as $inquiry)
                    <tr>
                        <td class="fw-semibold">{{ $inquiry->name }}</td>
                        <td>
                            <div>{{ $inquiry->email }}</div>
                            @if ($inquiry->phone)
                                <small class="text-muted">{{ $inquiry->phone }}</small>
                            @endif
                        </td>
                        <td>
                            @if ($inquiry->property)
                                <a href="{{ route('properties.show', $inquiry->property) }}">
                                    {{ $inquiry->property->title }}
                                </a>
                            @else
                                <span class="text-muted">Imóvel indisponível</span>
                            @endif
                        </td>
                        <td>
                            {{ $inquiry->preferred_visit_date ? $inquiry->preferred_visit_date->format('d/m/Y') : 'Não informada' }}
                        </td>
                        <td style="max-width: 320px;">
                            {{ $inquiry->message ?: '—' }}
                        </td>
                        <td>
                            <small class="text-muted">{{ $inquiry->created_at?->format('d/m/Y H:i') }}</small>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <div class="mt-3">
        {{ $inquiries->links() }}
    </div>
@endif
@endsection