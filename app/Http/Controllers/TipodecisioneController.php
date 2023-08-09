<?php

namespace App\Http\Controllers;

use App\Models\Tipodecisione;
use Illuminate\Http\Request;

/**
 * Class TipodecisioneController
 * @package App\Http\Controllers
 */
class TipodecisioneController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $tipodecisiones = Tipodecisione::paginate();

        return view('tipodecisione.index', compact('tipodecisiones'))
            ->with('i', (request()->input('page', 1) - 1) * $tipodecisiones->perPage());
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $tipodecisione = new Tipodecisione();
        return view('tipodecisione.create', compact('tipodecisione'));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        request()->validate(Tipodecisione::$rules);

        $tipodecisione = Tipodecisione::create($request->all());

        return redirect()->route('tipodecisiones.index')
            ->with('success', 'Tipodecisione created successfully.');
    }

    /**
     * Display the specified resource.
     *
     * @param  int $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        $tipodecisione = Tipodecisione::find($id);

        return view('tipodecisione.show', compact('tipodecisione'));
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        $tipodecisione = Tipodecisione::find($id);

        return view('tipodecisione.edit', compact('tipodecisione'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request $request
     * @param  Tipodecisione $tipodecisione
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, Tipodecisione $tipodecisione)
    {
        request()->validate(Tipodecisione::$rules);

        $tipodecisione->update($request->all());

        return redirect()->route('tipodecisiones.index')
            ->with('success', 'Tipodecisione updated successfully');
    }

    /**
     * @param int $id
     * @return \Illuminate\Http\RedirectResponse
     * @throws \Exception
     */
    public function destroy($id)
    {
        $tipodecisione = Tipodecisione::find($id)->delete();

        return redirect()->route('tipodecisiones.index')
            ->with('success', 'Tipodecisione deleted successfully');
    }
}
