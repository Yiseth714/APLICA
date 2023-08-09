<?php

namespace App\Http\Controllers;

use App\Models\Docplantilla;
use Illuminate\Http\Request;

/**
 * Class DocplantillaController
 * @package App\Http\Controllers
 */
class DocplantillaController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $docplantillas = Docplantilla::paginate();

        return view('docplantilla.index', compact('docplantillas'))
            ->with('i', (request()->input('page', 1) - 1) * $docplantillas->perPage());
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $docplantilla = new Docplantilla();
        return view('docplantilla.create', compact('docplantilla'));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        request()->validate(Docplantilla::$rules);

        $docplantilla = Docplantilla::create($request->all());

        return redirect()->route('docplantillas.index')
            ->with('success', 'Docplantilla created successfully.');
    }

    /**
     * Display the specified resource.
     *
     * @param  int $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        $docplantilla = Docplantilla::find($id);

        return view('docplantilla.show', compact('docplantilla'));
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        $docplantilla = Docplantilla::find($id);

        return view('docplantilla.edit', compact('docplantilla'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request $request
     * @param  Docplantilla $docplantilla
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, Docplantilla $docplantilla)
    {
        request()->validate(Docplantilla::$rules);

        $docplantilla->update($request->all());

        return redirect()->route('docplantillas.index')
            ->with('success', 'Docplantilla updated successfully');
    }

    /**
     * @param int $id
     * @return \Illuminate\Http\RedirectResponse
     * @throws \Exception
     */
    public function destroy($id)
    {
        $docplantilla = Docplantilla::find($id)->delete();

        return redirect()->route('docplantillas.index')
            ->with('success', 'Docplantilla deleted successfully');
    }
}
