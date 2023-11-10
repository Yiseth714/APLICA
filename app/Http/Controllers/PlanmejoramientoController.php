<?php

namespace App\Http\Controllers;

use App\Models\Planmejoramiento;
use App\Models\RepositorySql as Sql;
use App\Helpers\QueryFunctions;
use App\Http\Repository\RepositorySql;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Http\Debug_Structure as st;
use App\Models\Comite;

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

        return view('planmejoramiento.index', compact('planmejoramientos'))->with('i', (request()->input('page', 1) - 1) * $planmejoramientos->perPage());
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create($id_comite)
    {
        $titulo = '';
        $planmejoramiento = new Planmejoramiento();
        $planmejoramiento->id_plan_mejoramiento = Sql::getMaxId('planmejoramientos', 'id_plan_mejoramiento');
        $planmejoramiento->usermod_at = Auth::user()->id_usuario;
        $planmejoramiento->updated_at = date('Y-m-d h:i:s');
        $planmejoramiento->status_at = 'A';
        $planmejoramiento->id_comite = $id_comite;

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
        $planmejoramiento->id_comite = $request->input('id_comite');
        return redirect()->route('planmejoramientos.index')->with('success', 'Plan de mejoramiento creado correctamente.');
    }

    /**
     * Display the specified resource.
     *
     * @param  int $id
     * @return \Illuminate\Http\Response
     */
    public function show($id_plan_mejoramiento)
    {
        $planmejoramiento = Planmejoramiento::where('id_plan_mejoramiento', '=', $id_plan_mejoramiento)->firstOrFail();
        return view('planmejoramiento.show', compact('planmejoramiento'));
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id_plan_mejoramiento)
    {
        $titulo = '';
        $planmejoramiento = Planmejoramiento::where('id_plan_mejoramiento', '=', $id_plan_mejoramiento)->firstOrFail();
        return view('planmejoramiento.edit', compact('planmejoramiento'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request $request
     * @param  Planmejoramiento $planmejoramiento
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id_plan_mejoramiento)
    {
        request()->validate(Planmejoramiento::$rules);
        request()->usermod_at = Auth::user()->id_usuario;
        request()->updated_at = date('Y-m-d h:i:s');

        $datosForm = request()->except(['_token', '_method']);
        Planmejoramiento::where('id_plan_mejoramiento', '=', $id_plan_mejoramiento)->update($datosForm);
        return redirect()->route('planmejoramientos.index')->with('success', 'Plan de mejoramiento actualizado correctamente');
    }

    /**
     * @param int $id
     * @return \Illuminate\Http\RedirectResponse
     * @throws \Exception
     */
    public function destroy($id_plan_mejoramiento)
    {
        Planmejoramiento::where('id_plan_mejoramiento', '=', $id_plan_mejoramiento)->update(array('status_at' => 'B'));
        return redirect()->route('planmejoramientos.index')->with('success', 'Plan de mejoramiento deleted successfully');
    }

    public function updateStatus()
    {
        $id = isset($_POST['id']) ? $_POST['id'] : '';
        if (!empty($id)) {
            Planmejoramiento::where('id_plan_mejoramiento', '=', $id)->update(array('status_at' => 'B'));
        }
        return redirect()->route('planmejoramientos.index')->with('success', 'Plan de mejoramiento inactivado correctamente');
    }
}
