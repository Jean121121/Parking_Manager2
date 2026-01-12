@extends('layouts.app')

@section('content')
<div class="card mb-4">
    <div class="card-header">New Car</div>

    <div class="card-body">
        <h4 class="mb-3">Car</h4>

        <form method="POST" action="{{ route('coches.store') }}" class="row g-3" style="max-width: 520px;">
            @csrf

            <div class="col-12">
                <label class="form-label">Usuario existente</label>
                <select name="user_id" class="form-select">
                    <option value="">-- Crear usuario nuevo --</option>
                    @foreach($usuarios as $u)
                        <option value="{{ $u->id }}" @selected(old('user_id') == $u->id)>
                            {{ $u->apellido }}, {{ $u->name }} ({{ $u->email }})
                        </option>
                    @endforeach
                </select>
            </div>

            <hr class="my-2">

            <div class="col-12">
                <label class="form-label">Nombre (si creas usuario nuevo)</label>
                <input name="name" class="form-control @error('name') is-invalid @enderror" value="{{ old('name') }}">
                @error('name') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <div class="col-12">
                <label class="form-label">Apellido</label>
                <input name="apellido" class="form-control @error('apellido') is-invalid @enderror" value="{{ old('apellido') }}">
                @error('apellido') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <div class="col-12">
                <label class="form-label">Email</label>
                <input name="email" class="form-control @error('email') is-invalid @enderror" value="{{ old('email') }}">
                @error('email') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <hr class="my-2">



            <div class="col-12">
                <label class="form-label">Plate</label>
                <input name="matricula" class="form-control @error('matricula') is-invalid @enderror"
                       value="{{ old('matricula') }}">
                @error('matricula')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="col-12">
                <label class="form-label">Brand</label>
                <input name="marca" class="form-control @error('marca') is-invalid @enderror"
                       value="{{ old('marca') }}">
                @error('marca')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="col-12">
                <label class="form-label">Model</label>
                <input name="modelo" class="form-control @error('modelo') is-invalid @enderror"
                       value="{{ old('modelo') }}">
                @error('modelo')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="col-12">
                <button class="btn btn-primary">➕ Add Car</button>
            </div>
        </form>
    </div>
</div>
@endsection
