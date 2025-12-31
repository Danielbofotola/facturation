<?php

namespace App\Http\Controllers;

use App\Models\Vendeur;
use Illuminate\Http\Request;

class VendeurController extends Controller
{
    // Affiche le formulaire de création
    public function create()
    {
        return view('vendeurs.create');
    }

    // Enregistre le vendeur dans la base de données
    public function store(Request $request)
    {
        // Validation des données
        $validated = $request->validate([
            'nom_complet' => 'required|string|max:255',
            'telephone'   => 'required|string|max:20',
            'commission'  => 'nullable|numeric|min:0|max:100',
        ]);

        // Création du vendeur
        Vendeur::create($validated);

        return redirect()->back()->with('success', 'Le vendeur a été enregistré avec succès.');
    }

    // Liste des vendeurs (optionnel)
    public function index()
    {
        $vendeurs = Vendeur::all();
        return view('vendeurs.index', compact('vendeurs'));
    }
}
