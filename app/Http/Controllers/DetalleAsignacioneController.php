<?php

namespace App\Http\Controllers;

use App\Models\DetalleAsignacione;
use Illuminate\Http\Request;

/**
 * Class DetalleAsignacioneController
 * @package App\Http\Controllers
 */
class DetalleAsignacioneController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $detalleAsignaciones = DetalleAsignacione::paginate();

        return view('detalle-asignacione.index', compact('detalleAsignaciones'))
            ->with('i', (request()->input('page', 1) - 1) * $detalleAsignaciones->perPage());
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $detalleAsignacione = new DetalleAsignacione();
        return view('detalle-asignacione.create', compact('detalleAsignacione'));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        request()->validate(DetalleAsignacione::$rules);

        $detalleAsignacione = DetalleAsignacione::create($request->all());

        return redirect()->route('detalle-asignaciones.index')
            ->with('success', 'DetalleAsignacione created successfully.');
    }

    /**
     * Display the specified resource.
     *
     * @param  int $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        $detalleAsignacione = DetalleAsignacione::find($id);

        return view('detalle-asignacione.show', compact('detalleAsignacione'));
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        $detalleAsignacione = DetalleAsignacione::find($id);

        return view('detalle-asignacione.edit', compact('detalleAsignacione'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request $request
     * @param  DetalleAsignacione $detalleAsignacione
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, DetalleAsignacione $detalleAsignacione)
    {
        request()->validate(DetalleAsignacione::$rules);

        $detalleAsignacione->update($request->all());

        return redirect()->route('detalle-asignaciones.index')
            ->with('success', 'DetalleAsignacione updated successfully');
    }

    /**
     * @param int $id
     * @return \Illuminate\Http\RedirectResponse
     * @throws \Exception
     */
    public function destroy($id)
    {
        $detalleAsignacione = DetalleAsignacione::find($id)->delete();

        return redirect()->route('detalle-asignaciones.index')
            ->with('success', 'DetalleAsignacione deleted successfully');
    }
}
