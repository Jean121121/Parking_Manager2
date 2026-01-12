<?php

namespace App\Http\Controllers;

use App\Models\Coche;
use App\Models\User;
use Illuminate\Http\Request;

class CocheController extends Controller
{
    public function index()
    {
        $coches = \App\Models\Coche::with('user')->orderByDesc('created_at')->get();
        return view('cars.index', compact('coches'));
    }



    public function create()
    {
        $usuarios = User::orderBy('apellido')->orderBy('name')->get();
        return view('cars.create', compact('usuarios'));
    }

    public function store(Request $request)
{
    $validated = $request->validate(
        [
        
            'marca'     => ['required', 'regex:/^[\p{L}]{3,15}$/u'],
            'modelo'    => ['required', 'regex:/^[\p{L}]{1,15}$/u'],
            'matricula' => ['required', 'regex:/^\d{4}[A-Za-z]{3}$/'],

            
            'user_id'   => ['nullable', 'exists:users,id'],

            
            'name'      => ['required_without:user_id', 'string', 'max:80'],
            'apellido'  => ['required_without:user_id', 'string', 'max:80'],
            'email'     => ['required_without:user_id', 'email', 'max:120', 'unique:users,email'],
        ],
        [
            'marca.regex' => 'La marca debe tener entre 3 y 15 letras.',
            'modelo.regex' => 'El modelo debe tener entre 1 y 15 letras.',
            'matricula.regex' => 'La matrícula debe tener 4 dígitos y 3 letras (ej: 1234ABC).',
            'apellido.required_without' => 'El apellido es obligatorio si creas un usuario nuevo.',
        ]
    );


    if (!empty($validated['user_id'])) {
    $userId = $validated['user_id'];
} else {
    $user = new \App\Models\User();
    $user->name = $validated['name'];
    $user->apellido = $validated['apellido'];
    $user->email = $validated['email'];

    
    $user->password = ''; 

    $user->save();

    $userId = $user->id;
}


    \App\Models\Coche::create([
        'matricula' => strtoupper($validated['matricula']),
        'marca'     => $validated['marca'],
        'modelo'    => $validated['modelo'],
        'user_id'   => $userId,
    ]);

    return redirect()->route('coches.index')->with('ok', 'Entrada creada correctamente.');
}

    public function destroy($id)
    {
        $coche = Coche::findOrFail($id);
        $coche->delete();

        return redirect()->back()->with('ok', 'Coche eliminado.');
    }

    public function search(Request $request)
    {
        $q = $request->query('q', '');

        $coches = Coche::query()
            ->when($q !== '', function ($query) use ($q) {
                $query->where('matricula', 'like', "%{$q}%");
            })
            ->orderByDesc('created_at')
            ->get();

        return view('cars.search', compact('coches', 'q'));
    }

    public function advanced(Request $request)
    {
        $usuarios = \App\Models\User::orderBy('apellido')->orderBy('name')->get();

            $date = $request->query('date');      // YYYY-MM-DD
            $userId = $request->query('user_id'); // id
        $coches = \App\Models\Coche::with('user')
            ->when($date, fn($q) => $q->whereDate('created_at', $date))
            ->when($userId, fn($q) => $q->where('user_id', $userId))
            ->orderByDesc('created_at')
            ->get();

        return view('cars.advanced', compact('usuarios', 'coches', 'date', 'userId'));
    }

}
