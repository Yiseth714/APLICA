<?php

namespace App\Http\Controllers;

use App\Models\Fichaacademica;
use App\Models\Practica;
use App\Models\User;
use Illuminate\Http\Request;
use App\Models\Usuario;
use Illuminate\Support\Facades\Auth;

/**
 * Class PracticaController
 * @package App\Http\Controllers
 */
class PracticaController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $practicas = Practica::paginate();

        return view('practica.index', compact('practicas'))
            ->with('i', (request()->input('page', 1) - 1) * $practicas->perPage());
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $usuario = new User();
        $usuario->usermod_at = Auth::user()->usermod_at;
        $usuario->status_at = 'A';
        $usuario->updated_at = now()->format('Y-m-d h:i:s');
        $usuario->created_at = now()->format('Y-m-d h:i:s');
        $usuarioInstructor = Usuario::where('id_rol', 3)->get();
        $fichasAcademicas = Fichaacademica::all();
        $practica = new Practica();

        return view('practica.create', compact('fichasAcademicas',  'usuarioInstructor', 'fichasAcademicas', 'practica', 'usuario'));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        request()->validate(Practica::$rules);

        $practica = Practica::create($request->all());

        return redirect()->route('practicas.index')
            ->with('success', 'Practica created successfully.');
    }

    /**
     * Display the specified resource.
     *
     * @param  int $id_practica
     * @return \Illuminate\Http\Response
     */
    public function show($id_practica)
    {

        $practica = Practica::where('id_practica', '=', $id_practica)->firstOrFail();
        return view('practica.show', compact('practica'));
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int $id_practica
     * @return \Illuminate\Http\Response
     */
    public function edit($id_practica)
    {

        $usuarioInstructor = Usuario::where('id_rol', 3)->get();
        $fichasAcademicas = Fichaacademica::all();
        $practica = Practica::where('id_practica', '=', $id_practica)->firstOrFail();
        $practica->updated_at = now()->format('Y-m-d h:i:s');
        return view('practica.edit', compact('practica', 'fichasAcademicas', 'usuarioInstructor'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request $request
     * @param  Practica $practica
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id_practica)
    {
        request()->validate(Practica::$rules);
        request()->usermod_at = Auth::user()->id_usuario;
        request()->updated_at = date('Y-m-d h:i:s');

        $datosForm = request()->except(['_token', '_method']);
        Practica::where('id_practica', '=', $id_practica)->update($datosForm);
        return redirect()->route('practica.index')->with('success', 'Area actualizada correctamente');
    }

    /**
     * @param int $id_practica
     * @return \Illuminate\Http\RedirectResponse
     * @throws \Exception
     */
   
    public function updateStatus()
    {
        $id = isset($_POST['id']) ? $_POST['id'] : '';
        if (!empty($id)) {
            Practica::where('id_practica', '=', $id)->update(array('status_at' => 'B'));
        }
        return redirect()->route('practica.index')->with('success', 'Ficha academica inactiva correctamente');
    }
    public function destroy($id_practica)
    {
        $practica = Practica::where('id_practica', '=', $id_practica)->delete();
        return redirect()->route('practicas.index')
            ->with('success', 'Practica deleted successfully');
    } 
}
