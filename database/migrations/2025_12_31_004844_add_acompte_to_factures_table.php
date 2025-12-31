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
    Schema::table('factures', function (Blueprint $table) {
        // On ajoute la colonne acompte (montant déjà payé)
        $table->decimal('acompte', 15, 2)->default(0)->after('total_ttc');
    });
}

public function down(): void
{
    Schema::table('factures', function (Blueprint $table) {
        $table->dropColumn('acompte');
    });
}
};
