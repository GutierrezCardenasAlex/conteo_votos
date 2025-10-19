<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\VotosTodos;
use App\Models\MesasRecintos;
use App\Models\Resultados;
use App\Models\Image;

class VotosTodosController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }
    public function index()
    {
        $votos = VotosTodos::with('mesaRecintos')->get(); // Relación con MesasRecintos
        $mesasRecintos = MesasRecintos::all(); // Para el select

        $votosValidos = 850;
        $votosBlanco = 50;
        $votosNulos = 100;
    
        // Calcular el total de votos
        $totalVotos = $votosValidos + $votosBlanco + $votosNulos;
    
        // Crear los porcentajes
        $data = [
            'Votos Válidos' => round(($votosValidos / $totalVotos) * 100, 2),
            'Votos en Blanco' => round(($votosBlanco / $totalVotos) * 100, 2),
            'Votos Nulos' => round(($votosNulos / $totalVotos) * 100, 2),
        ];
        return view('votos_todos.index', compact('votos', 'mesasRecintos', 'data'));
    }

public function store(Request $request)
{
    // ✅ Validación de los datos
    $validated = $request->validate([
        'id_mesas' => 'required|exists:mesas_recintos,id_mesas',
        'num_acta' => 'required|integer',
        'c_libre' => 'nullable|integer|min:0',
        'c_pdc' => 'nullable|integer|min:0',
        'voto_valido' => 'nullable|integer|min:0',
        'voto_blanco' => 'nullable|integer|min:0',
        'voto_nulo' => 'nullable|integer|min:0',
        'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:5000',
    ]);

    // ✅ Evitar que una misma mesa se repita (id_mesas + num_acta)
    $existe = VotosTodos::where('id_mesas', intval($request->id_mesas))
        ->where('num_acta', intval($request->num_acta))
        ->exists();

    if ($existe) {
        return redirect()->back()->with('error', '⚠️ Esta mesa ya tiene votos registrados y no puede repetirse.');
    }

    // ✅ Guardar registro de votos
    $votosNuevos = new VotosTodos();
    $votosNuevos->id_mesas = $request->id_mesas;
    $votosNuevos->num_acta = $request->num_acta;
    $votosNuevos->c_libre = $request->c_libre ?? 0;
    $votosNuevos->c_pdc = $request->c_pdc ?? 0;
    $votosNuevos->voto_valido = $request->c_libre + $request->c_pdc ?? 0;
    $votosNuevos->voto_blanco = $request->voto_blanco ?? 0;
    $votosNuevos->voto_nulo = $request->voto_nulo ?? 0;
    $votosNuevos->save();
    $id_votos = $votosNuevos->id_votos;

    // ✅ Si hay imagen, guardarla en la tabla `images`
    if ($request->hasFile('image')) {
        $imagePath = $request->file('image')->store('images', 'public');

        $image = new Image();
        $image->id_votos_todos = $id_votos;
        $image->id_mesas = $request->id_mesas;
        $image->image_path = $imagePath;
        $image->save();
    }

    // ✅ Actualizar o crear registro en la tabla `resultados`
    $resultados = Resultados::first();

    if ($resultados) {
        $resultados->c_libre += $votosNuevos->c_libre;
        $resultados->c_pdc += $votosNuevos->c_pdc;
        $resultados->voto_valido += $votosNuevos->voto_valido;
        $resultados->voto_blanco += $votosNuevos->voto_blanco;
        $resultados->voto_nulo += $votosNuevos->voto_nulo;
        $resultados->save();
    } else {
        $resultados = new Resultados();
        $resultados->c_libre = $votosNuevos->c_libre;
        $resultados->c_pdc = $votosNuevos->c_pdc;
        $resultados->voto_valido = $votosNuevos->voto_valido;
        $resultados->voto_blanco = $votosNuevos->voto_blanco;
        $resultados->voto_nulo = $votosNuevos->voto_nulo;
        $resultados->save();
    }

    // ✅ Retornar mensaje de éxito
    return redirect()->back()->with('success', '✅ Registro creado con éxito.');
}



    // public function update(Request $request, $id)
    // {
    //     // 🔹 Validación de los datos
    //     $validated = $request->validate([
    //         'c_libre' => 'required|integer|min:0',
    //         'c_pdc' => 'required|integer|min:0',
    //         'voto_blanco' => 'required|integer|min:0',
    //         'voto_nulo' => 'required|integer|min:0',
    //     ]);

    //     // 🔹 Cálculo automático de votos válidos (Libre + PDC)
    //     $validated['voto_valido'] = $validated['c_libre'] + $validated['c_pdc'];

    //     // // 🔹 Cálculo de votos emitidos (opcional)
    //     // $validated['voto_emitido'] = $validated['voto_valido'] + $validated['voto_blanco'] + $validated['voto_nulo'];

    //     // 🔹 Buscar y actualizar el registro
    //     $voto = VotosTodos::findOrFail($id);
    //     $voto->update([
    //         'c_libre' => $validated['c_libre'],
    //         'c_pdc' => $validated['c_pdc'],
    //         'voto_valido' => $validated['voto_valido'],
    //         'voto_blanco' => $validated['voto_blanco'],
    //         'voto_nulo' => $validated['voto_nulo'],
    //         // 'voto_emitido' => $validated['voto_emitido'],
    //     ]);

    //     // 🔹 Respuesta
    //     return redirect()->back()->with('success', '✅ Registro actualizado correctamente.');
    // }

    public function update(Request $request, $id)
{
    $validated = $request->validate([
        'c_libre' => 'required|integer|min:0',
        'c_pdc' => 'required|integer|min:0',
        'voto_blanco' => 'required|integer|min:0',
        'voto_nulo' => 'required|integer|min:0',
    ]);

    // Calcular votos válidos
    $voto_valido = $validated['c_libre'] + $validated['c_pdc'];

    // Buscar el registro
    $voto = VotosTodos::findOrFail($id);

    // Actualizar los valores manualmente
    $voto->c_libre = $validated['c_libre'];
    $voto->c_pdc = $validated['c_pdc'];
    $voto->voto_blanco = $validated['voto_blanco'];
    $voto->voto_nulo = $validated['voto_nulo'];
    $voto->voto_valido = $voto_valido;

    // Guardar cambios
    $voto->save();

    return redirect()->back()->with('success', '✅ Registro actualizado correctamente.');
}



    public function destroy($id)
    {
        VotosTodos::destroy($id);
        return redirect()->back()->with('success', 'Registro eliminado con éxito.');
    }
    
}
