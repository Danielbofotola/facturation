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
        Schema::create('factures', function (Blueprint $table) {
    $table->id();
    $table->foreignId('client_id')->constrained('clients')->onDelete('cascade');
    $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
    $table->string('numero_facture')->unique(); // Ex: FAC-2025-001
    $table->date('date_facture');
    $table->date('date_echeance');
    $table->decimal('total_ht', 15, 2)->default(0);
    $table->decimal('total_tva', 15, 2)->default(0);
    $table->decimal('total_ttc', 15, 2)->default(0);
    $table->string('statut')->default('Brouillon');
    $table->timestamps();
});
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('factures');
    }
};
