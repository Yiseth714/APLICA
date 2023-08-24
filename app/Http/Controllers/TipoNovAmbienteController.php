<?php

namespace App\Http\Controllers;

use App\Models\TipoNovAmbiente;
use Illuminate\Http\Request;

/**
 * Class TipoNovAmbienteController
 * @package App\Http\Controllers
 */
class TipoNovAmbienteController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $tipoNovAmbientes = TipoNovAmbiente::paginate();

        return view('tipo-nov-ambiente.index', compact('tipoNovAmbientes'))
            ->with('i', (request()->input('page', 1) - 1) * $tipoNovAmbientes->perPage());
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $tipoNovAmbiente = new TipoNovAmbiente();
        return view('tipo-nov-ambiente.create', compact('tipoNovAmbiente'));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        request()->validate(TipoNovAmbiente::$rules);

        $tipoNovAmbiente = TipoNovAmbiente::create($request->all());

        return redirect()->route('tipo-nov-ambientes.index')
            ->with('success', 'TipoNovAmbiente created successfully.');
    }

    /**
     * Display the specified resource.
     *
     * @param  int $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        $tipoNovAmbiente = TipoNovAmbiente::find($id);

        return view('tipo-nov-ambiente.show', compact('tipoNovAmbiente'));
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        $tipoNovAmbiente = TipoNovAmbiente::find($id);

        return view('tipo-nov-ambiente.edit', compact('tipoNovAmbiente'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request $request
     * @param  TipoNovAmbiente $tipoNovAmbiente
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, TipoNovAmbiente $tipoNovAmbiente)
    {
        request()->validate(TipoNovAmbiente::$rules);

        $tipoNovAmbiente->update($request->all());

        return redirect()->route('tipo-nov-ambientes.index')
            ->with('success', 'TipoNovAmbiente updated successfully');
    }

    /**
     * @param int $id
     * @return \Illuminate\Http\RedirectResponse
     * @throws \Exception
     */
    public function destroy($id)
    {
        $tipoNovAmbiente = TipoNovAmbiente::find($id)->delete();

        return redirect()->route('tipo-nov-ambientes.index')
            ->with('success', 'TipoNovAmbiente deleted successfully');
    }
}
