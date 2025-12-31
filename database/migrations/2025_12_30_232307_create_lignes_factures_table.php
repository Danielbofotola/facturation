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
        Schema::create('lignes_factures', function (Blueprint $table) {
    $table->id();
    $table->foreignId('facture_id')->constrained()->onDelete('cascade');
    $table->string('designation');
    $table->double('quantite');
    $table->double('prix_unitaire_ht');
    $table->double('total_ligne_ht');
    $table->timestamps();
});
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('lignes_factures');
    }
};
