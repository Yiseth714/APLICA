<?php

namespace App\Http\Controllers;

use App\Models\Permiso;
use App\Models\Role;
use App\Models\Modulo;
use App\Models\Formulario;
use App\Models\RepositorySql as Sql;
use App\Helpers\QueryFunctions;
use App\Http\Repository\RepositorySql;
use Illuminate\Http\Request;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use App\Http\Debug_Structure as st;

/**
 * Class PermisoController
 * @package App\Http\Controllers
 */
class PermisoController extends Controller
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
        if ($id_rol == 0) return redirect()->route('home')->with('info', 'ACCESO DENEGADO: Su perfil no tiene permisos de acceso para este módulo.');
        
        $acceso = $this->queryFunctions->getValidarAccesoModulo($id_rol->id_rol, '1000');
        if ($acceso === 0) return redirect()->route('home')->with('info', 'ACCESO DENEGADO: Su perfil no tiene permisos de accceso para este módulo.');
        
        else{
            $acceso = $this->queryFunctions->getValidarAccesoFormulario($id_rol->id_rol, '1400');
            if ($acceso === 0) return redirect()->route('home')->with('info', 'ACCESO DENEGADO: Su perfil no tiene acceso para este recurso.');
        }
        /*********************************************************************************/

        $class          = Permiso::class;
        $table          = 'permisos';
        $userModAtList  = $this->queryFunctions->getUsermodAt($class, $table);
        $permisosList   = $this->queryFunctions->getPermisos();

        $usermod_at     = isset($_GET['usermod_at']) ? $_GET['usermod_at'] : '';
        $status_at      = isset($_GET['status_at']) ? $_GET['status_at'] : 'A';
        $id_rol         = isset($_GET['id_rol']) ? $_GET['id_rol'] : '';
        $id_modulo      = isset($_GET['id_modulo']) ? $_GET['id_modulo'] : '';
        $id_formulario  = isset($_GET['id_formulario']) ? $_GET['id_formulario'] : '';
        $lectura        = isset($_GET['lectura']) ? $_GET['lectura'] : '';
       
        $permisos = $class::when($usermod_at, function ($query) use ($usermod_at) {
            return $query->orWhere('usermod_at', $usermod_at);
        })
            ->when($status_at, function ($query) use ($status_at) {
                return $query->orWhere('status_at', $status_at);
            })
            ->when($id_rol, function ($query) use ($id_rol) {
                return $query->orWhere('id_rol', $id_rol);
            })
            ->when($id_modulo, function ($query) use ($id_modulo) {
                return $query->orWhere('id_modulo', '=', $id_modulo);
            })
            ->when($id_formulario, function ($query) use ($id_formulario) {
                return $query->orWhere('id_formulario', '=', $id_formulario);
            })
            ->when($lectura, function ($query) use ($lectura) {
                return $query->orWhere('lectura', '=', $lectura);
            })
            ->where('status_at', 'A')
            ->paginate();

        return view('permiso.index', compact('permisos', 'userModAtList', 'permisosList'))->with('i', (request()->input('page', 1) - 1) * $permisos->perPage());
    }


    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create($id_modulo = null, $id_roll = null)
    {
        $titulo = '';
        $id_modulo = (int) $id_modulo;
        $id_roll = (int) $id_roll;
        $permiso = new Permiso();
        $permiso->id_permiso = Sql::getMaxId('permisos', 'id_permiso');
        $permiso->usermod_at = Auth::user()->id_usuario;
        $permiso->updated_at = date('Y-m-d h:i:s');
        $permiso->status_at = 'A';
        $permiso->id_rol = $id_roll;
        $permiso->id_modulo = $id_modulo;
        $roles = Role::pluck('nombre', 'id_rol');
        $modulos = Sql::getModulos();
        $formularios = Sql::getFormularios($id_modulo, $id_roll);
        return view('permiso.create', compact('permiso', 'roles', 'modulos', 'formularios'));
    }
    
        /**
     * 
     * @return \Illuminate\Http\Response
     */
    public function assignFunction()
    {
        $data = $_POST;
        $data_query = $data;
        $id_rol = $data['id_rol'];
        $id_modulo = $data['id_modulo'];
        $fecha_hora = date('Y-m-d h:i:s');
        $id_formulario = $data['id_formulario'];
        $usermod_at = Auth::user()->id_usuario;
        $lectura = '0';
        if (isset($data['flag_check'])) {

            switch ($data['id_check']) {
                case 'f':
                    $lectura = '0';
                    break;
                default:
                    # code...
                    break;
            }

            $data_query = [
                'id_rol'=>$id_rol,
                'id_modulo'=>$id_modulo,
                'id_formulario'=>$id_formulario	,
                'lectura'=>$lectura,
                'usermod_at'=>$usermod_at,
                'status_at'=>'A',
                'created_at'=>$fecha_hora,
                'updated_at'=>$fecha_hora,
            ];

            if ($data['check_status'] == 'true') {
                // Upsert: si ya existe un registro (aunque esté inactivo) se reactiva, evitando duplicados
                $existente = DB::table('permisos')
                    ->where('id_rol', $id_rol)
                    ->where('id_modulo', $id_modulo)
                    ->where('id_formulario', $id_formulario)
                    ->orderBy('id_permiso')
                    ->first();
                if ($existente) {
                    DB::table('permisos')
                        ->where('id_permiso', $existente->id_permiso)
                        ->update([
                            'lectura' => $lectura,
                            'status_at' => 'A',
                            'usermod_at' => $usermod_at,
                            'updated_at' => $fecha_hora,
                        ]);
                } else {
                    Sql::createPermiso($data_query);
                }
            } else {
                Sql::deletePermiso($data_query);
            }
        }
        echo json_encode($data_query);
    }

    public function updateFunction()
    {
        $data = $_POST;
        $data_query = $data;
        $id_rol = $data['id_rol'];
        $id_modulo = $data['id_modulo'];
        $fecha_hora = date('Y-m-d h:i:s');
        $id_formulario = $data['id_formulario'];
        $usermod_at = Auth::user()->id_usuario;
        $lectura = '0';
        if (isset($data['flag_check'])) {

            switch ($data['id_check']) {
                case 'f':
                    $lectura = '0';
                    break;
                default:
                    # code...
                    break;
            }
            if ($data['check_status'] == 'true') {
                $lectura = '1';
            } 

            $data_query = [
                'id_rol'=>$id_rol,
                'id_modulo'=>$id_modulo,
                'id_formulario'=>$id_formulario	,	
                'lectura'=>$lectura,
                'usermod_at'=>$usermod_at,
                'status_at'=>'A',
                'created_at'=>$fecha_hora,
                'updated_at'=>$fecha_hora,
            ];
            Sql::updatePermiso($data_query);
        }
        echo json_encode($data_query);
    }
    
    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        request()->validate([
            'id_rol' => 'required',
            'id_modulo' => 'required',
            'id_formulario' => 'required',
        ]);

        $datosForm = request()->except(['_token', '_method']);
        $datosForm['usermod_at'] = Auth::user()->id_usuario;
        $datosForm['status_at'] = 'A';
        $datosForm['lectura'] = isset($datosForm['lectura']) ? $datosForm['lectura'] : '0';
        unset($datosForm['id_permiso']);

        // Evitar duplicados para el mismo rol, módulo y formulario
        $existe = Permiso::where('id_rol', $datosForm['id_rol'])
            ->where('id_modulo', $datosForm['id_modulo'])
            ->where('id_formulario', $datosForm['id_formulario'])
            ->where('status_at', 'A')
            ->exists();
        if ($existe) {
            return redirect()->route('permisos.index')->with('info', 'El permiso ya existe para ese rol, módulo y formulario.');
        }

        Permiso::create($datosForm);
        return redirect()->route('permisos.index')->with('success', 'Permiso creado correctamente.');
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id_permiso)
    {
        $titulo = '';
        $permiso = Permiso::where('id_permiso', '=', $id_permiso)->firstOrFail();
        $roles = Role::pluck('nombre', 'id_rol');
        $modulos = Modulo::pluck('nombre', 'id_modulo');
        $formularios = Formulario::pluck('nombre', 'id_formulario');
        return view('permiso.edit', compact('permiso', 'roles', 'modulos', 'formularios'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request $request
     * @param  Permiso $permiso
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id_permiso)
    {
        $datosForm = request()->except(['_token', '_method']);
        $datosForm['usermod_at'] = Auth::user()->id_usuario;
        $datosForm['updated_at'] = date('Y-m-d h:i:s');

        Permiso::where('id_permiso', '=', $id_permiso)->update($datosForm);
        return redirect()->route('permisos.index')->with('success', 'Permiso actualizado correctamente');
    }

    /**
     * @param int $id_permiso
     * @return \Illuminate\Http\RedirectResponse
     * @throws \Exception
     */
    public function destroy($id_permiso)
    {
        //$permiso = permiso::where('id_permiso', $id_permiso)->delete();
        permiso::where('id_permiso', '=', $id_permiso)->update(array('status_at' => 'B'));
        return redirect()->route('permisos.index')->with('success', 'permiso deleted successfully');
    }

    public function updateStatus()
    {
        $id = isset($_POST['id']) ? $_POST['id'] : '';
        if (!empty($id)) {
            permiso::where('id_permiso', '=', $id)->update(array('status_at' => 'B'));
        }
        return redirect()->route('permisos.index')->with('success', 'permiso inactivo correctamente');
    }
   
}
