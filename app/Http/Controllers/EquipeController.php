<?php

namespace App\Http\Controllers;

use App\Models\Equipe;
use Illuminate\Http\Request;

class EquipeController extends Controller
{
     /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $equipes = Equipe::all();
        return view('equipes.index', [
            'equipes' => $equipes
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('equipes.create');                               
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|unique:equipes|max:255',
            
            
        ]);
        Equipe::create([
            'name' => $request->name,
            'description' => $request->description,
            'year' => $request->year,
            'number' => $request->number,
            'logo' => $request->logo
            
          
        
        ]);

       

        return redirect()->route('equipes.index')->with('success', "equipe ajoutée avec succès.");
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $equipe = Equipe::find($id);
        return view('equipes.show', [
            'equipe' => $equipe,
        ]);
    }
    

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $equipe = Equipe::find($id);
        return view('equipes.edit', [
            'equipe' => $equipe,

        ]);

    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
       $request->validate([
        'name' => 'required|max:255',
    ]);

    $equipe = Equipe::find($id);

    $equipe->update([
        'name' => $request->name,
        'description' => $request->description,
        'year' => $request->year,
        'number' => $request->number,
        'logo' => $request->logo
    ]);

    return view('equipes.show', ['equipe' => $equipe])
           ->with('success', "Équipe modifiée avec succès.");
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        Equipe::find($id)->delete();
        return redirect()->route('equipes.index')->with('success', "Equipe supprimée avec succès.");
    }
}


