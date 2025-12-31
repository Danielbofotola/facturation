<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Facture extends Model
{
    protected $fillable = [
    'user_id',
    'client_id',
    'numero_facture',
    'date_facture',
    'date_echeance',
    'total_ht',
    'total_ttc',
    'acompte',
    'statut',
    'ref_bc',     // Assurez-vous que c'est ici
    'colisage'    // Assurez-vous que c'est ici
];

    public function client() {
    return $this->belongsTo(Client::class);
}

public function lignes() {
    // Vérifiez bien si votre table est 'lignes_factures'
    return $this->hasMany(LigneFacture::class, 'facture_id');
}
}
