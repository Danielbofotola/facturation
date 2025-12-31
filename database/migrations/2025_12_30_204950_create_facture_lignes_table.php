<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('facture_lignes', function (Blueprint $table) {
    $table->id();
    $table->foreignId('facture_id')->constrained('factures')->onDelete('cascade');
    $table->string('designation'); // On copie le nom ici au cas où il change plus tard
    $table->integer('quantite');
    $table->decimal('prix_unitaire_ht', 15, 2);
    $table->decimal('taux_tva', 5, 2); // Ex: 20.00
    $table->timestamps();
});
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('facture_lignes');
    }
};
