<?php

namespace App\Http\Controllers;

use App\Models\DetallePractica;
use App\Models\Practica; 
use App\Models\Fichaacademica;
use App\Models\User;
use App\Models\Programa;
use App\Models\Area;
use App\Models\Usuario;
use App\Models\RepositorySql as Sql;
use App\Helpers\QueryFunctions;
use App\Http\Repository\RepositorySql;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Database\Query\Builder;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Redirect;



/**
 * Class DetallePracticaController
 * @package App\Http\Controllers
 */
class DetallePracticaController extends Controller
{

        /**
     * Display the specified resource.AAA
     *
     * @param  int $id_practica
     * @return \Illuminate\Http\Response
     */
    public function detallePracticaPorFicha($id_practica)
    {
        $detallePracticas = DetallePractica::where('id_practica', $id_practica)->paginate();

        return view('detalle-practica.index', compact('detallePracticas'))
            ->with('i', (request()->input('page', 1) - 1) * $detallePracticas->perPage());
    }

    /**
     * Display a listing of the resource.
     * @param int $detallePracticaPorFicha
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        /* if ($detallePracticaPorFicha){
            $detallePracticas = DetallePractica::paginate();

        return view('detalle-practica.index', compact('detallePracticas'))
            ->with('i', (request()->input('page', 1) - 1) * $detallePracticas->perPage());
        } else { */
            $detallePracticas = DetallePractica::paginate();

        return view('detalle-practica.index', compact('detallePracticas'))
            ->with('i', (request()->input('page', 1) - 1) * $detallePracticas->perPage());
        
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $detallePractica = new DetallePractica();
        $detallePractica->usermod_at = Auth::user()->usermod_at;
        $detallePractica->id_detalle_practica = Sql::getMaxId('detalle_practicas','id_detalle_practica');
        $detallePractica->status_at = 'A';
        $detallePractica->updated_at = now();
        $idPractica = Practica::pluck('id_ficha_academica','id_practica');
        $idUsuario = Usuario::distinct()->take(100)->pluck('nombre','id_usuario');
        $idTipoPractica = DB::table('tipo_practicas')->pluck('nombre','id_tipo_practica');
        $idEtapa = DB::table('etapas')->pluck('nombre','id_etapa');
        $codigoMunicipioNombre = DB::table('municipios')->pluck('nombre', 'cod_municipio');
        $idEstadoPracticantes = DB::table('estado_practicas')->pluck('nombre','id_estado_practicante');

        return view('detalle-practica.create', compact('detallePractica', 'idPractica', 'idUsuario', 'idTipoPractica', 'idEtapa', 'codigoMunicipioNombre', 'idEstadoPracticantes'));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
       
        request()->validate(DetallePractica::$rules);
        $dtpracticas = DetallePractica::create($request->all());
        return redirect()->route('detalle-practica.index')
            ->with('success', 'Asignación exitosa.');
    }

      /**
     * Display the specified resource.
     *
     * @param  int $id_detalle_practica
     * @return \Illuminate\Http\Response
     */
    public function show($id_detalle_practica)
    {
        $detallePractica = DetallePractica::where('id_detalle_practica',$id_detalle_practica)->firstOrFail();

        return view('detalle-practica.show', compact('detallePractica'));
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int $id_detalle_practica
     * @return \Illuminate\Http\Response
     */
    public function edit($id_detalle_practica)
    {
        
        $detallePractica = DetallePractica::where('id_detalle_practica', '=', $id_detalle_practica)->firstOrFail();
        $detallePractica->usermod_at = Auth::user()->usermod_at;
        $detallePractica->status_at = 'A';
        $detallePractica->updated_at = now();
        $idPractica = Practica::pluck('id_ficha_academica','id_practica');
        //Tener en cuenta la lectura de usuairos, ya que se hara segun la ficha y no todos los usuarios del sistema 
        $idUsuario = Usuario::take(100)->pluck('nombre','id_usuario');
        $idTipoPractica = DB::table('tipo_practicas')->pluck('nombre','id_tipo_practica');
        $idEtapa = DB::table('etapas')->pluck('nombre','id_etapa');
        $codigoMunicipioNombre = DB::table('municipios')->pluck('nombre', 'cod_municipio');
        $idEstadoPracticantes = DB::table('estado_practicas')->pluck('nombre','id_estado_practicante');
        return view('detalle-practica.edit',compact('detallePractica', 'idPractica', 'idUsuario', 'idTipoPractica', 'idEtapa', 'codigoMunicipioNombre', 'idEstadoPracticantes'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request $request
     * @param  DetallePractica $detallePractica
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id_detalle_practica)
    {   
       /*  dd($request); */
        request()->validate(DetallePractica::$rules);
        $detallePracticaActualizar = request()->except(['_token', '_method']); 
        DetallePractica::where('id_detalle_practica','=',$id_detalle_practica)->update($detallePracticaActualizar);

        $detallePracticas = DetallePractica::where('id_practica', $request->id_practica)->paginate();
        
            
        return view('detalle-practica.index', compact('detallePracticas'))
        ->with('i',(request()->input('page', 1) - 1) * $detallePracticas->perPage());
        
    }
    
  
    /**
     * @param int $id_detalle_practica  
     * @return \Illuminate\Http\RedirectResponse
     * @throws \Exception
     */

     public function updateStatus()
     {
         $id = isset($_POST['id']) ? $_POST['id'] : '';
         if (!empty($id)) {
             Practica::where('id_detalle_practica', '=', $id)->update(array('status_at' => 'B'));
         }
         return redirect()->route('detalle-practica.index')->with('success', ' inactiva correctamente');
     }
    public function destroy($id_detalle_practica)
    {
        $detallePractica = DetallePractica::where('id_detalle_practica', '=', $id_detalle_practica)->delete();
        return redirect()->route('detalle-practica.index')
            ->with('success', 'DetallePractica deleted successfully');
    }
}