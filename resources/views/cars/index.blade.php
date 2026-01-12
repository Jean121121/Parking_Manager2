@extends('layouts.app')

@section('content')
<div class="card">
    <div class="card-header">Current Cars</div>

    <div class="card-body">
        @if($coches->isEmpty())
            <p class="mb-0 text-muted">No hay coches registrados.</p>
        @else
            <table class="table table-striped align-middle mb-0">
                <thead>
                    <th>User</th>

                <tr>
                    <th>Plate</th>
                    <th>Brand</th>
                    <th>Model</th>
                    <th></th>
                </tr>
                </thead>
                <tbody>
                    {{-- punto 8: @each usando el partial --}}
                    @each('cars._row', $coches, 'coche')
                </tbody>
            </table>
        @endif
    </div>
</div>
@endsection
