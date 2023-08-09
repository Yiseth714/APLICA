<?php

namespace App\Http\Controllers;

use App\Models\Reglamento;
use Illuminate\Http\Request;

/**
 * Class ReglamentoController
 * @package App\Http\Controllers
 */
class ReglamentoController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $reglamentos = Reglamento::paginate();

        return view('reglamento.index', compact('reglamentos'))
            ->with('i', (request()->input('page', 1) - 1) * $reglamentos->perPage());
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $reglamento = new Reglamento();
        return view('reglamento.create', compact('reglamento'));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        request()->validate(Reglamento::$rules);

        $reglamento = Reglamento::create($request->all());

        return redirect()->route('reglamentos.index')
            ->with('success', 'Reglamento created successfully.');
    }

    /**
     * Display the specified resource.
     *
     * @param  int $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        $reglamento = Reglamento::find($id);

        return view('reglamento.show', compact('reglamento'));
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        $reglamento = Reglamento::find($id);

        return view('reglamento.edit', compact('reglamento'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request $request
     * @param  Reglamento $reglamento
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, Reglamento $reglamento)
    {
        request()->validate(Reglamento::$rules);

        $reglamento->update($request->all());

        return redirect()->route('reglamentos.index')
            ->with('success', 'Reglamento updated successfully');
    }

    /**
     * @param int $id
     * @return \Illuminate\Http\RedirectResponse
     * @throws \Exception
     */
    public function destroy($id)
    {
        $reglamento = Reglamento::find($id)->delete();

        return redirect()->route('reglamentos.index')
            ->with('success', 'Reglamento deleted successfully');
    }
}
