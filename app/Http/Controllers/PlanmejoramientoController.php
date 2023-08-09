<?php

namespace App\Http\Controllers;

use App\Models\Planmejoramiento;
use Illuminate\Http\Request;

/**
 * Class PlanmejoramientoController
 * @package App\Http\Controllers
 */
class PlanmejoramientoController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $planmejoramientos = Planmejoramiento::paginate();

        return view('planmejoramiento.index', compact('planmejoramientos'))
            ->with('i', (request()->input('page', 1) - 1) * $planmejoramientos->perPage());
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $planmejoramiento = new Planmejoramiento();
        return view('planmejoramiento.create', compact('planmejoramiento'));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        request()->validate(Planmejoramiento::$rules);

        $planmejoramiento = Planmejoramiento::create($request->all());

        return redirect()->route('planmejoramientos.index')
            ->with('success', 'Planmejoramiento created successfully.');
    }

    /**
     * Display the specified resource.
     *
     * @param  int $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        $planmejoramiento = Planmejoramiento::find($id);

        return view('planmejoramiento.show', compact('planmejoramiento'));
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        $planmejoramiento = Planmejoramiento::find($id);

        return view('planmejoramiento.edit', compact('planmejoramiento'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request $request
     * @param  Planmejoramiento $planmejoramiento
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, Planmejoramiento $planmejoramiento)
    {
        request()->validate(Planmejoramiento::$rules);

        $planmejoramiento->update($request->all());

        return redirect()->route('planmejoramientos.index')
            ->with('success', 'Planmejoramiento updated successfully');
    }

    /**
     * @param int $id
     * @return \Illuminate\Http\RedirectResponse
     * @throws \Exception
     */
    public function destroy($id)
    {
        $planmejoramiento = Planmejoramiento::find($id)->delete();

        return redirect()->route('planmejoramientos.index')
            ->with('success', 'Planmejoramiento deleted successfully');
    }
}
