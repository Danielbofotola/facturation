<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\{Auth, DB};
use App\Models\{Client, Facture, LigneFacture};

class FactureController extends Controller
{
    /**
     * Affiche le tableau de bord
     */
    public function index()
    {
        $vendeurId = auth()->id();

        $stats = [
            'nb_factures'   => Facture::where('user_id', $vendeurId)->count(),
            'nb_clients'    => Client::count(),
            'total_ttc'     => Facture::where('user_id', $vendeurId)->sum('total_ttc'),
            'total_acompte' => Facture::where('user_id', $vendeurId)->sum('acompte'), // Pour calculer les dettes
        ];

        $factures = Facture::where('user_id', $vendeurId)
                            ->with('client')
                            ->latest()
                            ->get();

        return view('admin.admin', compact('stats', 'factures'));
    }

    public function show($id)
    {
        $facture = Facture::with(['client', 'lignes'])
                    ->where('user_id', auth()->id())
                    ->findOrFail($id);

        return view('admin.factures_detail', compact('facture'));
    }

    public function create()
    {
        $clients = Client::all();
        return view('factures.create', compact('clients'));
    }


    public function destroy($id)
{
    $facture = Facture::where('user_id', auth()->id())->findOrFail($id);

    // Supprime aussi les lignes de la facture (cascade manuelle si nécessaire)
    $facture->lignes()->delete();
    $facture->delete();

    return redirect()->route('admin.admin')->with('success', 'Facture supprimée avec succès.');
}
    /**
     * Enregistre la facture et le client
     */
    public function store(Request $request)
    {
        // 1. Validation stricte
        $request->validate([
            'client_nom' => 'required|string|max:255',
            'email'      => 'required|email',
            'telephone'  => 'nullable|string',
            'articles'   => 'required|array|min:1',
            'total_ttc'  => 'required|numeric',
            'acompte'    => 'nullable|numeric|min:0',
        ]);

        try {
            DB::beginTransaction();

            // 2. Création ou récupération du Client
            // Correction de l'erreur NOT NULL : on utilise 'client_nom' venant du form
            $client = Client::firstOrCreate(
                ['email' => $request->email],
                [
                    'nom'       => $request->client_nom,
                    'telephone' => $request->telephone,
                    'adresse'   => $request->adresse,
                ]
            );

            // 3. Création de la Facture
            $facture = Facture::create([
                'user_id'        => auth()->id(),
                'client_id'      => $client->id,
                'numero_facture' => 'LVC-' . date('Ymd') . '-' . strtoupper(substr(uniqid(), -4)),
                'date_facture'   => now(),
                'date_echeance'  => now()->addDays(15),
                'total_ht'       => $request->total_ht ?? ($request->total_ttc / 1.16),
                'total_ttc'      => $request->total_ttc,
                'acompte'        => $request->acompte ?? 0, // Enregistrement de l'acompte
                'statut'         => ($request->acompte >= $request->total_ttc) ? 'Payé' : 'Partiel',
                'ref_bc'         => $request->ref_bc,
                'colisage'       => $request->colisage,
            ]);

            // 4. Enregistrement des lignes
            foreach ($request->articles as $article) {
                LigneFacture::create([
                    'facture_id'       => $facture->id,
                    'designation'      => $article['designation'],
                    'quantite'         => $article['quantite'],
                    'prix_unitaire_ht' => $article['prix_unitaire_ht'],
                    'total_ligne_ht'   => $article['quantite'] * $article['prix_unitaire_ht'],
                ]);
            }

            DB::commit();
            return redirect()->route('admin.admin')->with('success', 'Facture enregistrée avec succès !');

        } catch (\Exception $e) {
            DB::rollback();
            // Retourne l'erreur précise pour le débogage
            return back()->withInput()->withErrors('Erreur : ' . $e->getMessage());
        }
    }
}
