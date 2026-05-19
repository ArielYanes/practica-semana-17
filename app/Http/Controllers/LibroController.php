<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Models\Libro;
use App\Models\Categoria;
use Inertia\Inertia;
use Illuminate\Support\Facades\Storage;

class LibroController extends Controller
{
    public function index()
    {
        $libros = Libro::with('categoria')->latest()->get();
        return Inertia::render('Libros/Index', [
            'libros' => $libros
        ]);
    }

    public function create()
    {
        $categorias = Categoria::all();
        return Inertia::render('Libros/Create', [
            'categorias' => $categorias
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nombre' => 'required|string|max:255',
            'autor' => 'required|string|max:255',
            'editorial' => 'required|string|max:255',
            'edicion' => 'required|string|max:255',
            'fecha_lanzamiento' => 'required|date',
            'categoria_id' => 'required|exists:categorias,id',
            'imagen_portada' => 'required|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        if ($request->hasFile('imagen_portada')) {
            $imagePath = $request->file('imagen_portada')->store('portadas', 'public');
            $validated['imagen_portada'] = $imagePath;
        }

        Libro::create($validated);

        return redirect()->route('libros.index')->with('success', 'Libro registrado correctamente.');
    }
}
