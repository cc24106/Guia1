<?php

namespace App\Http\Controllers;
use App\Models\Prestamo;

use Illuminate\Http\Request;

class PrestamoController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return Prestamo::with('usuario')->get();
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        return Prestamo::create($request->all());
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        return Prestamo::with('usuario')->findOrFail($id);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $prestamo = Prestamo::findOrFail($id);
        $prestamo->update($request->all());
        return $prestamo; 
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        Prestamo::destroy($id);
        return response()->json(['mensaje' => 'Eliminado']);
    }
}
