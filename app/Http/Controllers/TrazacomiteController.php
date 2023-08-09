<?php

namespace App\Http\Controllers;

use App\Models\Trazacomite;
use Illuminate\Http\Request;

/**
 * Class TrazacomiteController
 * @package App\Http\Controllers
 */
class TrazacomiteController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $trazacomites = Trazacomite::paginate();

        return view('trazacomite.index', compact('trazacomites'))
            ->with('i', (request()->input('page', 1) - 1) * $trazacomites->perPage());
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $trazacomite = new Trazacomite();
        return view('trazacomite.create', compact('trazacomite'));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        request()->validate(Trazacomite::$rules);

        $trazacomite = Trazacomite::create($request->all());

        return redirect()->route('trazacomites.index')
            ->with('success', 'Trazacomite created successfully.');
    }

    /**
     * Display the specified resource.
     *
     * @param  int $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        $trazacomite = Trazacomite::find($id);

        return view('trazacomite.show', compact('trazacomite'));
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        $trazacomite = Trazacomite::find($id);

        return view('trazacomite.edit', compact('trazacomite'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request $request
     * @param  Trazacomite $trazacomite
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, Trazacomite $trazacomite)
    {
        request()->validate(Trazacomite::$rules);

        $trazacomite->update($request->all());

        return redirect()->route('trazacomites.index')
            ->with('success', 'Trazacomite updated successfully');
    }

    /**
     * @param int $id
     * @return \Illuminate\Http\RedirectResponse
     * @throws \Exception
     */
    public function destroy($id)
    {
        $trazacomite = Trazacomite::find($id)->delete();

        return redirect()->route('trazacomites.index')
            ->with('success', 'Trazacomite deleted successfully');
    }
}
