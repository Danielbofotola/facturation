<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class LigneFacture extends Model
{
    // On force le nom de la table (très important)
    protected $table = 'lignes_factures';

    protected $fillable = [
        'facture_id',
        'designation',
        'quantite',
        'prix_unitaire_ht',
        'total_ligne_ht'
    ];

    public function facture() {
    return $this->belongsTo(Facture::class);
}
}
