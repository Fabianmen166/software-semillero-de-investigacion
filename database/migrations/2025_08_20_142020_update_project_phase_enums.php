<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // Ampliar ENUM de phases a 6 valores en projects y project_phases
        // Nota: Usamos SQL crudo por compatibilidad con MySQL.
        DB::statement("ALTER TABLE `projects` MODIFY `phase` ENUM('propuesta','analisis','diseno','desarrollo','prueba','implantacion') NOT NULL");
        DB::statement("ALTER TABLE `project_phases` MODIFY `phase` ENUM('propuesta','analisis','diseno','desarrollo','prueba','implantacion') NOT NULL");
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Revertir al ENUM anterior de 2 valores
        DB::statement("ALTER TABLE `projects` MODIFY `phase` ENUM('propuesta','implantacion') NOT NULL");
        DB::statement("ALTER TABLE `project_phases` MODIFY `phase` ENUM('propuesta','implantacion') NOT NULL");
    }
};
