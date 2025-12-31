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
        // Ajout des colonnes manquantes si elles n'existent pas
        if (!Schema::hasColumn('factures', 'acompte')) {
            $table->decimal('acompte', 15, 2)->default(0)->after('total_ttc');
        }
        if (!Schema::hasColumn('factures', 'ref_bc')) {
            $table->string('ref_bc')->nullable()->after('acompte');
        }
        if (!Schema::hasColumn('factures', 'colisage')) {
            $table->text('colisage')->nullable()->after('ref_bc');
        }
    });
}

public function down(): void
{
    Schema::table('factures', function (Blueprint $table) {
        $table->dropColumn(['acompte', 'ref_bc', 'colisage']);
    });
}
};
