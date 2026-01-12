<tr>
    <td>{{ $coche->matricula }}</td>
    <td>{{ $coche->marca }}</td>
    <td>{{ $coche->modelo }}</td>
    <td>
        {{ $coche->user?->apellido }}, {{ $coche->user?->name }}
        <div class="text-muted small">{{ $coche->user?->email }}</div>
    </td>
    <td class="text-end">
        <form method="POST" action="{{ route('coches.destroy', $coche->id) }}" class="d-inline">
            @csrf
            @method('DELETE')
            <button class="btn btn-danger btn-sm">🗑 Delete</button>
        </form>
    </td>
</tr>
