<?php

namespace App\Http\Controllers;

use App\Models\Comite;
use App\Models\Parte;
use App\Models\RepositorySql as Sql;
use App\Models\Usuario;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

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
    public function create(Request $request)
    {
        $titulo = '';
        $parte = new Parte();
        $parte->id_parte = Sql::getMaxId('partes', 'id_parte');
        $parte->usermod_at = Auth::user()->id_usuario;
        $parte->status_at = 'A';
        $parte->updated_at = date('Y-m-d h:i:s');
        // $agenda->fecha = $date_su;
        $comites = Comite::pluck('id_comite', 'id_comite');
        // $comitesConPartes = Parte::distinct()->pluck('id_comite');
        // // Obtén los id_comite disponibles (los que no tienen agendas asociadas)
        // $comitesDisponibles = Comite::whereNotIn('id_comite', $comitesConPartes)->pluck('id_comite', 'id_comite');

        $idComite = $request->input('id_comite');
        // Crea el comité
        $comite = Comite::find($idComite);
        // Asigna el id_comite al modelo de agenda
        $parte->id_comite = $comite->id_comite;
        // Asigna la fecha del comité al modelo de agenda

        return view('agenda.create', compact('parte', 'comites'));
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
        request()->id_parte = Sql::getMaxId('partes', 'id_parte');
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

    public function getUsuarioSelect2(Request $request)
    {
        $id = $request->input('id');
        $item = Usuario::find($id);

        if ($item) {
            return response()->json(['id' => $item->id_usuario, 'text' =>  '( ' . $item->id_usuario . ' ) - ' . $item->nombre . ' ' . $item->apellido]); // Replace 'name' with the actual attribute you want to display in the dropdown
        }

        return response()->json(null);
    }
}
