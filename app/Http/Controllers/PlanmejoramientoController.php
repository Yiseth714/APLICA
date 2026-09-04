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
use App\Models\Documento;
use App\Models\Usuario;

/**
 * Class PlanmejoramientoController
 * @package App\Http\Controllers
 */
class PlanmejoramientoController extends Controller
{
    public $queryFunctions;

    public function __construct()
    {
        $this->queryFunctions = new QueryFunctions();
    }

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        //Codigo de validación de acceso al modulo y formulario
        /*********************************************************************************/
        $active_user = Auth::user()->id_usuario;
        $id_rol = $this->queryFunctions->getPerfil_id($active_user);
        if ($id_rol === null) return redirect()->route('home')->with('info', 'ACCESO DENEGADO: Su perfil no tiene permisos de acceso para este módulo.');
        
        $acceso = $this->queryFunctions->getValidarAccesoModulo($id_rol->id_rol, '3000');
        if ($acceso === 0) return redirect()->route('home')->with('info', 'ACCESO DENEGADO: Su perfil no tiene permisos de accceso para este módulo.');
        
        else{
            $acceso = $this->queryFunctions->getValidarAccesoFormulario($id_rol->id_rol, '3400');
            if ($acceso === 0) return redirect()->route('home')->with('info', 'ACCESO DENEGADO: Su perfil no tiene acceso para este recurso.');
        }
        /*********************************************************************************/
        
        $class = Planmejoramiento::class;
        $table = 'planmejoramientos';
        $userModAtList      = $this->queryFunctions->getUsermodAt($class, $table);
        $comitesList        = $this->queryFunctions->getAprendizPlan($class, $table);
        $responsablesList   = $this->queryFunctions->getResponsablePlan($class, $table);
        $fechasList         = $this->queryFunctions->getFechasPlanMejoramiento($class, $table);

        $usermod_at         = isset($_GET['usermod_at']) ? $_GET['usermod_at'] : '';
        $status_at          = isset($_GET['status_at']) ? $_GET['status_at'] : 'A';
        $comite             = isset($_GET['id_comite']) ? $_GET['id_comite'] : '';
        $responsable        = isset($_GET['responsable']) ? $_GET['responsable'] : '';
        $fechaPlan          = isset($_GET['fecha_entrega']) ? $_GET['fecha_entrega'] : '';
        $Aprobado           = isset($_GET['aprobado']) ? $_GET['aprobado'] : '';

        $planmejoramientos = $class::when($usermod_at, function ($query) use ($usermod_at) {
            return $query->orWhere('usermod_at', $usermod_at);
        })
            ->when($status_at, function ($query) use ($status_at) {
                return $query->orWhere('status_at', $status_at);
            })
            ->when($comite, function ($query) use ($comite) {
                return $query->orWhere('id_comite', $comite);
            })
            ->when($responsable, function ($query) use ($responsable) {
                return $query->orWhere('responsable', $responsable);
            })
            ->when($fechaPlan, function ($query) use ($fechaPlan) {
                return $query->orWhere('fecha_entrega', $fechaPlan);
            })
            ->when($Aprobado, function ($query) use ($Aprobado) {
                return $query->orWhere('aprobado', $Aprobado);
            })

            ->where('status_at', 'A')
            ->paginate();

        return view('planmejoramiento.index', compact('planmejoramientos', 'userModAtList', 'comitesList', 'responsablesList', 'fechasList'))->with('i', (request()->input('page', 1) - 1) * $planmejoramientos->perPage());
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create($id_comite)
    {
        $titulo = '';
        $comite = Comite::find($id_comite);
        if (!$comite) {
            return redirect()->route('planmejoramientos.index')->with('danger', 'El comité asociado no existe. Cree primero el comité y luego genere el plan de mejoramiento.');
        }
        $planmejoramiento = new Planmejoramiento();
        $documento = new Documento();
        $planmejoramiento->id_plan_mejoramiento = Sql::getMaxId('planmejoramientos', 'id_plan_mejoramiento');
        $planmejoramiento->usermod_at = Auth::user()->id_usuario;
        $planmejoramiento->updated_at = date('Y-m-d h:i:s');
        $planmejoramiento->status_at = 'A';
        $planmejoramiento->id_comite = $id_comite;

        return view('planmejoramiento.create', compact('planmejoramiento', 'documento'));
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
        $id_usuario = $request->input('responsable');

        $urlFile = '';
        if ($request->hasFile('file')) {

            $id_documento   = Sql::getMaxId('documentos', 'id_documento');
            $urlFile = $request->file('file')->store('uploads/documentos', 'public');

            Documento::create([
                'id_documento' => $id_documento,
                'id_usuario' => $id_usuario,
                'origen' => 'PLM',
                'nombre' => $id_usuario . '_File_' . date('Y-m-d h:i:s'),
                'url' => $urlFile,
                'created_at' => Auth::user()->id_usuario,
                'usermod_at' => Auth::user()->id_usuario,
                'status_at' => $request->status_at,
                'updated_at' => date('Y-m-d h:i:s'),
            ]);
        }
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
        $documento = new Documento();
        $planmejoramiento = Planmejoramiento::where('id_plan_mejoramiento', '=', $id_plan_mejoramiento)->firstOrFail();
        return view('planmejoramiento.edit', compact('planmejoramiento', 'documento'));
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

    public function getUsuariosSelect2(Request $request)
    {
        $search = $request->input('q');
        $data = Usuario::where('id_usuario', 'LIKE', '%' . $search . '%')

            ->when($search, function ($query) use ($search) {
                return $query->orWhere('nombre', 'LIKE', '%' . $search . '%');
            })
            ->when($search, function ($query) use ($search) {
                return $query->orWhere('apellido', 'LIKE', '%' . $search . '%');
            })

            ->paginate(20);

        // $data = Usuario::where('nombre', 'LIKE', '%' . $search . '%')->get();

        $results = [];
        foreach ($data as $item) {
            $results[] = ['id' => $item->id_usuario, 'text' =>  '( ' . $item->id_usuario . ' ) - ' . $item->nombre . ' ' . $item->apellido]; // Replace 'name' with the actual attribute you want to display in the dropdown
        }

        return response()->json($results);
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
