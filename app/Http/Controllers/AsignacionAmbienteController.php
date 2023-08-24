<?php

namespace App\Http\Controllers;

use App\Models\AsignacionAmbiente;
use Illuminate\Http\Request;

/**
 * Class AsignacionAmbienteController
 * @package App\Http\Controllers
 */
class AsignacionAmbienteController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $asignacionAmbientes = AsignacionAmbiente::paginate();

        return view('asignacion-ambiente.index', compact('asignacionAmbientes'))
            ->with('i', (request()->input('page', 1) - 1) * $asignacionAmbientes->perPage());
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $asignacionAmbiente = new AsignacionAmbiente();
        return view('asignacion-ambiente.create', compact('asignacionAmbiente'));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        request()->validate(AsignacionAmbiente::$rules);

        $asignacionAmbiente = AsignacionAmbiente::create($request->all());

        return redirect()->route('asignacion-ambientes.index')
            ->with('success', 'AsignacionAmbiente created successfully.');
    }

    /**
     * Display the specified resource.
     *
     * @param  int $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        $asignacionAmbiente = AsignacionAmbiente::find($id);

        return view('asignacion-ambiente.show', compact('asignacionAmbiente'));
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        $asignacionAmbiente = AsignacionAmbiente::find($id);

        return view('asignacion-ambiente.edit', compact('asignacionAmbiente'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request $request
     * @param  AsignacionAmbiente $asignacionAmbiente
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, AsignacionAmbiente $asignacionAmbiente)
    {
        request()->validate(AsignacionAmbiente::$rules);

        $asignacionAmbiente->update($request->all());

        return redirect()->route('asignacion-ambientes.index')
            ->with('success', 'AsignacionAmbiente updated successfully');
    }

    /**
     * @param int $id
     * @return \Illuminate\Http\RedirectResponse
     * @throws \Exception
     */
    public function destroy($id)
    {
        $asignacionAmbiente = AsignacionAmbiente::find($id)->delete();

        return redirect()->route('asignacion-ambientes.index')
            ->with('success', 'AsignacionAmbiente deleted successfully');
    }
}
