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
        Schema::table('propietarios', function (Blueprint $table) {
            // Añadir columnas que faltan
            $table->timestamp('email_verified_at')->nullable()->after('email');
            $table->rememberToken()->after('password');

            // Asegurar que el email sea único
            $table->unique('email');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('propietarios', function (Blueprint $table) {
            // Revertir los cambios
            $table->dropColumn('email_verified_at');
            $table->dropRememberToken();


            $table->dropUnique(['email']);
        });
    }
};
