<?php

namespace App\Http\Controllers;

use App\Models\Parte;
use Illuminate\Http\Request;

/**
 * Class ParteController
 * @package App\Http\Controllers
 */
class ParteController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $partes = Parte::paginate();

        return view('parte.index', compact('partes'))
            ->with('i', (request()->input('page', 1) - 1) * $partes->perPage());
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $parte = new Parte();
        return view('parte.create', compact('parte'));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        request()->validate(Parte::$rules);

        $parte = Parte::create($request->all());

        return redirect()->route('partes.index')
            ->with('success', 'Parte created successfully.');
    }

    /**
     * Display the specified resource.
     *
     * @param  int $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        $parte = Parte::find($id);

        return view('parte.show', compact('parte'));
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        $parte = Parte::find($id);

        return view('parte.edit', compact('parte'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request $request
     * @param  Parte $parte
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, Parte $parte)
    {
        request()->validate(Parte::$rules);

        $parte->update($request->all());

        return redirect()->route('partes.index')
            ->with('success', 'Parte updated successfully');
    }

    /**
     * @param int $id
     * @return \Illuminate\Http\RedirectResponse
     * @throws \Exception
     */
    public function destroy($id)
    {
        $parte = Parte::find($id)->delete();

        return redirect()->route('partes.index')
            ->with('success', 'Parte deleted successfully');
    }
}
