<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Usuario;
use App\Models\RepositorySql as Sql;
use App\Helpers\QueryFunctions;
use App\Http\Repository\RepositorySql;
use Illuminate\Http\Request;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\Auth;
use PhpParser\Node\Expr\Print_;
use Termwind\Components\Dd;
use App\Http\Debug_Structure as st;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

/**
 * Class UserController
 * @package App\Http\Controllers
 */
class UserController extends Controller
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
    public function profile()
    {
        $users = User::paginate();
        return view('user.profile', compact('users'));
    }

    public function about()
    {
        $users = User::paginate();
        return view('user.about', compact('users'));
    }

    public function status()
    {
        $users = User::paginate();
        return view('user.status', compact('users'));
    }

    public function analytical(Request $request)
    {
        $criterio = $request->input('criterio') ? : null;
        $instructor = $request->input('instructor') ? : null;
        $finicio = $request->input('finicio') ? : null;
        $ffin = $request->input('ffin') ? : null;

        $esAprendiz = Sql::getEsAprendiz($criterio);
        $instructores = $this->queryFunctions->getUsuarioFiltradoRol('3');

        if (isset($esAprendiz[0]->id_usuario)){
            $dataAsistencia = Sql::getConsultaAsistenciaUsuario($criterio, $instructor, $finicio, $ffin); 
            $EstaAsistencia = Sql::getEstadisticaAsistenciaUsuario($criterio, $instructor, $finicio, $ffin);
            $tipo = "Usuario";            
        }
        else{
            $dataAsistencia = Sql::getConsultaAsistenciaFicha($criterio, $instructor, $finicio, $ffin);
            $EstaAsistencia = Sql::getEstadisticaAsistenciaFicha($criterio, $instructor, $finicio, $ffin);
            $tipo = "Ficha";
        }
        
        return view('user.analytical', compact('dataAsistencia', 'instructores', 'tipo', 'EstaAsistencia', 'criterio', 'finicio', 'ffin'));
    }

    public function viewer(Request $request)
    {
        $users = new User();
        $active_user = Auth::user()->id_usuario;
        $pefil_user = Sql::getPerfil($active_user);
        
        //validar captura de fecha desde el form
        //********************************************************* */
        $finicio = $request->input('finicio') ? : date('Y-m-d h:i:s');
        $ffin = $request->input('ffin') ? : date('Y-m-d h:i:s');

        // st::rlog($finicio);
        //********************************************************* */

        foreach ($pefil_user as $perfil) {
            if ( ($perfil->nombre === 'Administrador') || ($perfil->nombre === 'Coordinador') ) {
                $data_note = Sql::getObservacionesAll($finicio, $ffin);
            } elseif($perfil->nombre === 'Instructor') {
                $data_note = Sql::getObservacionesIns($active_user, $finicio, $ffin);
            } else {
                $data_note = Sql::getObservaciones($active_user, $finicio, $ffin);
            }
        }

        // Ordenar los datos de forma descendente (asumiendo que hay un campo 'fecha')
        $data_note = collect($data_note)->sortByDesc('fecha')->values()->all();
        // Si el campo tiene otro nombre, cámbialo (ej: 'created_at', 'fecha_creacion', etc.)

        return view('user.viewer', compact('users','data_note','finicio', 'ffin'));
    }

   
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index1()
    {
        //Codigo de validación de acceso al modulo y formulario
        /*********************************************************************************/
        $active_user = Auth::user()->id_usuario;
        $id_rol = $this->queryFunctions->getPerfil_id($active_user);
        if ($id_rol === null) return redirect()->route('home')->with('info', 'ACCESO DENEGADO: Su perfil no tiene permisos de acceso para este módulo.');
        
        $acceso = $this->queryFunctions->getValidarAccesoModulo($id_rol->id_rol, '1000');
        if ($acceso === 0) return redirect()->route('home')->with('info', 'ACCESO DENEGADO: Su perfil no tiene permisos de accceso para este módulo.');
        
        else{
            $acceso = $this->queryFunctions->getValidarAccesoFormulario($id_rol->id_rol, '1100');
            if ($acceso === 0) return redirect()->route('home')->with('info', 'ACCESO DENEGADO: Su perfil no tiene acceso para este recurso.');
        }
        /*********************************************************************************/

        $class = User::class;
        $table = 'users';
        $usersList              = $this->queryFunctions->getUsers();
        $userModAtList          = $this->queryFunctions->getUsermodAt($class, $table);

        $usermod_at             = isset($_GET['usermod_at']) ? $_GET['usermod_at'] : '';
        $status_at              = isset($_GET['status_at']) ? $_GET['status_at'] : 'A';
        $nombre                 = isset($_GET['name']) ? $_GET['name'] : '';
        $id_usuario             = isset($_GET['id_usuario']) ? $_GET['id_usuario'] : '';

        $users = $class::when($usermod_at, function ($query) use ($usermod_at) {
            return $query->orWhere('usermod_at', $usermod_at);
        })
            ->when($status_at, function ($query) use ($status_at) {
                return $query->orWhere('users.status_at', $status_at);
            })
            ->when($nombre, function ($query) use ($nombre) {
                return $query->orWhere('name', 'LIKE', '%' . $nombre . '%');
            })
            ->when($id_usuario, function ($query) use ($id_usuario) {
                return $query->orWhere('users.id_usuario', 'LIKE', '%' . $id_usuario . '%');
            })

            ->where('users.status_at', 'A')
            ->paginate();

        return view('user.index1', compact('users', 'usersList', 'userModAtList'))->with('i', (request()->input('page', 1) - 1) * $users->perPage());
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $titulo = '';
        $users = new User();
        $users->id = Sql::getMaxId('users', 'id');
        $users->usermod_at = Auth::user()->id_usuario;
        $users->status_at = 'A';
        $users->updated_at = date('Y-m-d h:i:s');

        return view('user.create', compact('users'));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
            request()->validate(User::$rules_store);
            request()->id = Sql::getMaxId('users', 'id');
            $users = $request->all();
            $users = User::create($users);

            return redirect()->route('users.index1')
                ->with('success', 'Usuario creado correctamente.');
    }


    /**
     * Display the specified resource.
     *
     * @param  int $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        // El usuario solo puede visualizar su propia cuenta
        $user = Auth::user();
        if ($user->id != $id) {
            return redirect()->route('user.show', ['user' => $user->id])
                ->with('info', 'Redirigido a su propia información de cuenta.');
        }

        $usuario = $user->usuario;

        return view('user.show', compact('user', 'usuario'));
    }

    public function show1($id)
    {
        $user = User::findOrFail($id);

        return view('user.show1', compact('user'));
    }  //Función anclada al formulario show1

    public function edit1($id)
    {
        $user = User::find($id);

        return view('user.edit1', compact('user'));
    }  //Función anclada al formulario edit1

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        // El usuario solo puede editar su propia cuenta
        $user = Auth::user();
        if ($user->id != $id) {
            return redirect()->route('user.edit', ['user' => $user->id])
                ->with('info', 'Redirigido al formulario de su propia cuenta.');
        }

        $usuario = $user->usuario;

        return view('user.edit', compact('user', 'usuario'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request $request
     * @param  User $user
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, User $user)
    {
        // Seguridad: Garantizar que solo se modifique la cuenta del usuario autenticado
        $authUser = Auth::user();
        if ($authUser->id != $user->id) {
            $user = $authUser;
        }

        $rules = User::$rulesupdate;
        $rules['email'] = [
            'required',
            'email',
            'max:191',
            Rule::unique('users', 'email')->ignore($user->id),
        ];

        $validated = $request->validate($rules, [
            'name.required' => 'El nombre completo es obligatorio.',
            'email.required' => 'El correo electrónico es obligatorio.',
            'email.email' => 'El formato del correo electrónico no es válido.',
            'email.unique' => 'El correo electrónico ingresado ya se encuentra registrado por otra cuenta.',
            'foto.image' => 'El archivo subido debe ser una imagen.',
            'foto.max' => 'La imagen no debe superar los 2MB de tamaño.',
        ]);

        $userData = [
            'name' => $validated['name'],
            'email' => $validated['email'],
        ];

        if ($request->hasFile('foto')) {
            $userData['foto'] = $request->file('foto')->store('uploads/imagenes', 'public');
        }

        $user->update($userData);

        // Actualizar datos de perfil personal en la tabla usuarios si existe
        if (!empty($user->id_usuario)) {
            $usuario = Usuario::where('id_usuario', '=', $user->id_usuario)->first();
            if ($usuario) {
                // Actualizar nombres si se desea sincronizar
                $parts = explode(' ', trim($validated['name']), 2);
                $nombre = $parts[0] ?? $usuario->nombre;
                $apellido = $parts[1] ?? $usuario->apellido;

                $usuarioData = [
                    'nombre' => $nombre,
                    'apellido' => $apellido,
                    'correo' => $validated['email'],
                    'usermod_at' => $user->id_usuario,
                ];

                if ($request->has('telefono')) {
                    $usuarioData['telefono'] = $request->input('telefono');
                }
                if ($request->has('direccion')) {
                    $usuarioData['direccion'] = $request->input('direccion');
                }

                $usuario->update($usuarioData);
            }
        }

        return redirect()->route('user.show', ['user' => $user->id])
            ->with('success', 'Información de la cuenta actualizada y guardada con éxito.');
    }

    public function updateCuenta(Request $request, User $id)
    {
        $request->validate(User::$rulesUpdateCuenta);
        $datos = request()->except('_token');
        
        if ($request->hasFile('foto')) {
            $datos['foto'] = $request->file('foto')->store('uploads/imagenes', 'public');
        }
        $id->update($datos);

        return redirect()->route('users.index1', ['user' => Auth::user()])->with('success', 'Usuario actualizado y guardado con éxito');
    }

    public function updatePassword(Request $request, User $user)
    {
        // Seguridad: solo modificar la contraseña del usuario actualmente autenticado
        $authUser = Auth::user();

        $request->validate(User::$rulesUpdatePassword, [
            'current_password.required' => 'Debe ingresar su contraseña actual.',
            'password.required' => 'Debe ingresar la nueva contraseña.',
            'password.min' => 'La nueva contraseña debe tener al menos 8 caracteres.',
            'password.confirmed' => 'La confirmación de la contraseña no coincide.',
            'password.different' => 'La nueva contraseña debe ser distinta a la contraseña actual.',
        ]);

        if (!Hash::check($request->input('current_password'), $authUser->password)) {
            return back()->withErrors([
                'current_password' => 'La contraseña actual ingresada es incorrecta.'
            ])->withInput();
        }

        User::where('id', $authUser->id)->update([
            'password' => Hash::make($request->input('password'))
        ]);

        return redirect()->route('user.show', ['user' => $authUser->id])
            ->with('success', 'Contraseña actualizada correctamente con hash seguro.');
    }

    /**
     * @param int $id
     * @return \Illuminate\Http\RedirectResponse
     * @throws \Exception
     */
    public function destroy($id)
    {
        $user = User::find($id)->delete();

        return redirect()->route('users.index')
            ->with('success', 'User deleted successfully');
    }

    public function updateStatus()
    {
        $id = isset($_POST['id']) ? $_POST['id'] : '';
        if (!empty($id)) {
            User::where('id', '=', $id)->update(array('status_at' => 'B'));
        }
        return redirect()->route('usuarios.index')->with('success', 'Usuario Inactivado correctamente');
    }
}
