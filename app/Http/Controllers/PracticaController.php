<?php

namespace App\Http\Controllers;

use App\Models\Practica;
use Illuminate\Http\Request;

/**
 * Class PracticaController
 * @package App\Http\Controllers
 */
class PracticaController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $practicas = Practica::paginate();

        return view('practica.index', compact('practicas'))
            ->with('i', (request()->input('page', 1) - 1) * $practicas->perPage());
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $practica = new Practica();
        return view('practica.create', compact('practica'));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        request()->validate(Practica::$rules);

        $practica = Practica::create($request->all());

        return redirect()->route('practicas.index')
            ->with('success', 'Practica created successfully.');
    }

    /**
     * Display the specified resource.
     *
     * @param  int $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        $practica = Practica::find($id);

        return view('practica.show', compact('practica'));
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        $practica = Practica::find($id);

        return view('practica.edit', compact('practica'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request $request
     * @param  Practica $practica
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, Practica $practica)
    {
        request()->validate(Practica::$rules);

        $practica->update($request->all());

        return redirect()->route('practicas.index')
            ->with('success', 'Practica updated successfully');
    }

    /**
     * @param int $id
     * @return \Illuminate\Http\RedirectResponse
     * @throws \Exception
     */
    public function destroy($id)
    {
        $practica = Practica::find($id)->delete();

        return redirect()->route('practicas.index')
            ->with('success', 'Practica deleted successfully');
    }
}
