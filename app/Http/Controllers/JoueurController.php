<?php

namespace App\Http\Controllers;

use App\Models\Joueur;
use Illuminate\Http\Request;

class JoueurController extends Controller
{
    // 🧾 Affiche tous les joueurs
    public function index()
    {
        $joueurs = Joueur::all();
        return view('joueurs.index', compact('joueurs'));
    }

    // 🆕 Formulaire de création
    public function create()
    {
        return view('joueurs.create');
    }
    public function indexByEquipe($equipeId)
    {
        $joueurs = Joueur::where('equipe_id', $equipeId)->get();
        return view('joueurs.index', compact('joueurs'));
    }

    // 💾 Enregistre un nouveau joueur
    public function store(Request $request)
    {
        $validated = $request->validate([
            'nom' => 'required|string|max:255',
            'date_naissance' => 'nullable|date',
            'nationalite' => 'nullable|string|max:100',
            'poste' => 'required|string|max:100',
            'numero_maillot' => 'nullable|integer',
            'taille' => 'nullable|numeric',
            'poids' => 'nullable|numeric',
            'pied_fort' => 'nullable|string|in:Gauche,Droit,Ambidextre',
            'photo' => 'nullable|image|max:2048',
            'equipe_id' => 'nullable|exists:equipes,id',
        ]);

        // 📸 Gestion de l’upload de photo
        if ($request->hasFile('photo')) {
            $validated['photo'] = $request->file('photo')->store('joueurs', 'public');
        }

        Joueur::create($validated);

        return redirect()->route('joueurs.index')->with('success', 'Joueur ajouté avec succès !');
    }

    // 👁️ Affiche un joueur
    public function show(Joueur $joueur)
    {
        return view('joueurs.show', compact('joueur'));
    }

    // ✏️ Formulaire d’édition
    public function edit(Joueur $joueur)
    {
        return view('joueurs.edit', compact('joueur'));
    }

    // 🔄 Met à jour un joueur
    public function update(Request $request, Joueur $joueur)
    {
        $validated = $request->validate([
            'nom' => 'required|string|max:255',
            'date_naissance' => 'nullable|date',
            'nationalite' => 'nullable|string|max:100',
            'poste' => 'required|string|max:100',
            'numero_maillot' => 'nullable|integer',
            'taille' => 'nullable|numeric',
            'poids' => 'nullable|numeric',
            'pied_fort' => 'nullable|string|in:Gauche,Droit,Ambidextre',
            'photo' => 'nullable|image|max:2048',
            'equipe_id' => 'nullable|exists:equipes,id',
        ]);

        if ($request->hasFile('photo')) {
            $validated['photo'] = $request->file('photo')->store('joueurs', 'public');
        }

        $joueur->update($validated);

        return redirect()->route('joueurs.index')->with('success', 'Joueur mis à jour !');
    }

    // 🗑️ Supprime un joueur
    public function destroy(Joueur $joueur)
    {
        $joueur->delete();
        return redirect()->route('joueurs.index')->with('success', 'Joueur supprimé.');
    }
}
