<?php

namespace App\Http\Controllers;

use App\Models\Desercione;
use App\Models\RepositorySql as Sql;
use App\Helpers\QueryFunctions;
use App\Http\Repository\RepositorySql;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Http\Debug_Structure as st;

/**
 * Class DesercioneController
 * @package App\Http\Controllers
 */
class DesercioneController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $deserciones = Desercione::paginate();

        return view('desercione.index', compact('deserciones'))
            ->with('i', (request()->input('page', 1) - 1) * $deserciones->perPage());
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $desercione = new Desercione();
        $desercione->id_desercione = Sql::getMaxId('desercione', 'id_desercion');
        $desercione->usermod_at = Auth::user()->id_usuario;
        $desercione->updated_at = date('Y-m-d h:i:s');
        $desercione->status_at = 'A';
        return view('desercione.create', compact('desercione'));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        request()->validate(Desercione::$rules);

        $deserciones = Desercione::create($request->all());

        return redirect()->route('deserciones.index')
            ->with('success', 'Formulario creado correctamente.');
    }

    /**
     * Display the specified resource.
     *
     * @param  int $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        $desercione = Desercione::find($id);

        return view('desercione.show', compact('desercione'));
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        $desercione = Desercione::find($id);

        return view('desercione.edit', compact('desercione'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request $request
     * @param  Desercione $desercione
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, Desercione $desercione)
    {
        request()->validate(Desercione::$rules);

        $desercione->update($request->all());

        return redirect()->route('deserciones.index')
            ->with('success', 'Desercione updated successfully');
    }

    /**
     * @param int $id
     * @return \Illuminate\Http\RedirectResponse
     * @throws \Exception
     */
    public function destroy($id)
    {
        $desercione = Desercione::find($id)->delete();

        return redirect()->route('deserciones.index')
            ->with('success', 'Desercione deleted successfully');
    }
}
