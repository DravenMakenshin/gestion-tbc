<?php

namespace App\Http\Controllers;

use App\Models\Centro;
use Illuminate\Http\Request;

class CentroController extends Controller
{
    public function index(Request $request)
    {
        $buscar = $request->buscar;

        $centros = Centro::when($buscar, function ($query) use ($buscar) {

            $query->where('telebachillerato', 'like', "%{$buscar}%")
                  ->orWhere('municipio', 'like', "%{$buscar}%");

        })->paginate(10);

        return view('centros.index', compact('centros'));
    }

    public function show($id)
    {
        $centro = Centro::findOrFail($id);

        return view('centros.show', compact('centro'));
    }
}