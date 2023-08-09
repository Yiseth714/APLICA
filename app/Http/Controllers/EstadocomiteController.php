<?php

namespace App\Http\Controllers;

use App\Models\Estadocomite;
use Illuminate\Http\Request;

/**
 * Class EstadocomiteController
 * @package App\Http\Controllers
 */
class EstadocomiteController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $estadocomites = Estadocomite::paginate();

        return view('estadocomite.index', compact('estadocomites'))
            ->with('i', (request()->input('page', 1) - 1) * $estadocomites->perPage());
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $estadocomite = new Estadocomite();
        return view('estadocomite.create', compact('estadocomite'));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        request()->validate(Estadocomite::$rules);

        $estadocomite = Estadocomite::create($request->all());

        return redirect()->route('estadocomites.index')
            ->with('success', 'Estadocomite created successfully.');
    }

    /**
     * Display the specified resource.
     *
     * @param  int $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        $estadocomite = Estadocomite::find($id);

        return view('estadocomite.show', compact('estadocomite'));
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        $estadocomite = Estadocomite::find($id);

        return view('estadocomite.edit', compact('estadocomite'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request $request
     * @param  Estadocomite $estadocomite
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, Estadocomite $estadocomite)
    {
        request()->validate(Estadocomite::$rules);

        $estadocomite->update($request->all());

        return redirect()->route('estadocomites.index')
            ->with('success', 'Estadocomite updated successfully');
    }

    /**
     * @param int $id
     * @return \Illuminate\Http\RedirectResponse
     * @throws \Exception
     */
    public function destroy($id)
    {
        $estadocomite = Estadocomite::find($id)->delete();

        return redirect()->route('estadocomites.index')
            ->with('success', 'Estadocomite deleted successfully');
    }
}
