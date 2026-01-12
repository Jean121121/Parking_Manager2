@extends('layouts.app')

@section('content')
<div class="card mb-4">
    <div class="card-header">Búsqueda avanzada</div>

    <div class="card-body">
        <form method="GET" action="{{ route('coches.advanced') }}" class="row g-3">
            <div class="col-md-4">
                <label class="form-label">Fecha de entrada</label>
                <input type="date" name="date" class="form-control" value="{{ $date }}">
            </div>

            <div class="col-md-6">
                <label class="form-label">Usuario</label>
                <select name="user_id" class="form-select">
                    <option value="">-- Cualquiera --</option>
                    @foreach($usuarios as $u)
                        <option value="{{ $u->id }}" @selected((string)$userId === (string)$u->id)>
                            {{ $u->apellido }}, {{ $u->name }} ({{ $u->email }})
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="col-md-2 d-flex align-items-end">
                <button class="btn btn-secondary w-100">Buscar</button>
            </div>
        </form>
    </div>
</div>

<div class="card">
    <div class="card-header">Resultados</div>
    <div class="card-body">
        @if($coches->isEmpty())
            <p class="mb-0 text-muted">No hay resultados.</p>
        @else
            <table class="table table-striped align-middle mb-0">
                <thead>
                <tr>
                    <th>Plate</th>
                    <th>Brand</th>
                    <th>Model</th>
                    <th>User</th>
                    <th></th>
                </tr>
                </thead>
                <tbody>
                    @each('cars._row', $coches, 'coche')
                </tbody>
            </table>
        @endif
    </div>
</div>
@endsection
