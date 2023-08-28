<?php

namespace App\Http\Controllers;

use App\Models\DetallePractica;
use Illuminate\Http\Request;

/**
 * Class DetallePracticaController
 * @package App\Http\Controllers
 */
class DetallePracticaController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $detallePracticas = DetallePractica::paginate();

        return view('detalle-practica.index', compact('detallePracticas'))
            ->with('i', (request()->input('page', 1) - 1) * $detallePracticas->perPage());
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $detallePractica = new DetallePractica();
        return view('detalle-practica.create', compact('detallePractica'));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        request()->validate(DetallePractica::$rules);

        $detallePractica = DetallePractica::create($request->all());

        return redirect()->route('detalle-practicas.index')
            ->with('success', 'DetallePractica created successfully.');
    }

    /**
     * Display the specified resource.
     *
     * @param  int $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        $detallePractica = DetallePractica::find($id);

        return view('detalle-practica.show', compact('detallePractica'));
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        $detallePractica = DetallePractica::find($id);

        return view('detalle-practica.edit', compact('detallePractica'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request $request
     * @param  DetallePractica $detallePractica
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, DetallePractica $detallePractica)
    {
        request()->validate(DetallePractica::$rules);

        $detallePractica->update($request->all());

        return redirect()->route('detalle-practicas.index')
            ->with('success', 'DetallePractica updated successfully');
    }

    /**
     * @param int $id
     * @return \Illuminate\Http\RedirectResponse
     * @throws \Exception
     */
    public function destroy($id)
    {
        $detallePractica = DetallePractica::find($id)->delete();

        return redirect()->route('detalle-practicas.index')
            ->with('success', 'DetallePractica deleted successfully');
    }
}
