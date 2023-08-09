<?php

namespace App\Http\Controllers;

use App\Models\Comite;
use Illuminate\Http\Request;

/**
 * Class ComiteController
 * @package App\Http\Controllers
 */
class ComiteController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $comites = Comite::paginate();

        return view('comite.index', compact('comites'))
            ->with('i', (request()->input('page', 1) - 1) * $comites->perPage());
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $comite = new Comite();
        return view('comite.create', compact('comite'));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        request()->validate(Comite::$rules);

        $comite = Comite::create($request->all());

        return redirect()->route('comites.index')
            ->with('success', 'Comite created successfully.');
    }

    /**
     * Display the specified resource.
     *
     * @param  int $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        $comite = Comite::find($id);

        return view('comite.show', compact('comite'));
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        $comite = Comite::find($id);

        return view('comite.edit', compact('comite'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request $request
     * @param  Comite $comite
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, Comite $comite)
    {
        request()->validate(Comite::$rules);

        $comite->update($request->all());

        return redirect()->route('comites.index')
            ->with('success', 'Comite updated successfully');
    }

    /**
     * @param int $id
     * @return \Illuminate\Http\RedirectResponse
     * @throws \Exception
     */
    public function destroy($id)
    {
        $comite = Comite::find($id)->delete();

        return redirect()->route('comites.index')
            ->with('success', 'Comite deleted successfully');
    }
}
