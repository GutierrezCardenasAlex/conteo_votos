<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

class MigrarSQLiteAPostgres extends Command
{
    protected $signature = 'migrar:sqlite-a-postgres';

    protected $description = 'Migrar datos desde datos.db (SQLite) a PostgreSQL';

    public function handle()
    {
        $tablas = [
            'mesas_recintos',
            'candidato',
            'resultados',
            'votos_todos',
            'images',
        ];

        foreach ($tablas as $tabla) {
            $this->info("📥 Migrando tabla: $tabla");

            $registros = DB::connection('sqlite_backup')->table($tabla)->get();

            foreach ($registros as $registro) {
                $data = (array) $registro;
                try {
                    DB::connection('pgsql')->table($tabla)->insert($data);
                } catch (\Exception $e) {
                    $this->error("❌ Error al insertar en $tabla: " . $e->getMessage());
                }
            }

            $this->info("✅ Tabla $tabla migrada. Total: " . count($registros));
        }

        $this->info("🎉 ¡Migración completada!");
    }
}
