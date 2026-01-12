@extends('layouts.app')

@section('content')
<div class="card mb-4">
    <div class="card-header">Buscar coches</div>

    <div class="card-body">
        <form method="GET" action="{{ route('coches.search') }}" class="row g-2" style="max-width: 520px;">
            <div class="col-9">
                <input class="form-control" name="q" placeholder="Parte de la matrícula..."
                       value="{{ $q }}">
            </div>
            <div class="col-3">
                <button class="btn btn-secondary w-100">Buscar</button>
            </div>
        </form>
    </div>
</div>

<div class="card">
    <div class="card-header">
        Resultados @if($q !== '') para "{{ $q }}" @endif
    </div>

    <div class="card-body">
        @if($coches->isEmpty())
            <p class="mb-0 text-muted">No hay coincidencias.</p>
        @else
            <table class="table table-striped align-middle mb-0">
                <thead>
                <tr>
                    <th>Plate</th>
                    <th>Brand</th>
                    <th>Model</th>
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
