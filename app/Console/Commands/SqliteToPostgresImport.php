<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

class SqliteToPostgresImport extends Command
{
    protected $signature = 'import:sqlite-to-pg';

    protected $description = 'Import data from SQLite database to PostgreSQL';

    public function handle()
    {
        $this->info('Iniciando importación de SQLite a PostgreSQL...');

        // Obtener todas las filas de SQLite
        $mesas = DB::connection('sqlite_backup')->table('mesas_recintos')->get();

        foreach ($mesas as $mesa) {
            // Insertar en PostgreSQL
            DB::connection('pgsql')->table('mesas_recintos')->updateOrInsert(
                ['id_mesas' => $mesa->id_mesas], // clave primaria
                (array) $mesa
            );
        }

        $this->info('Tabla mesas_recintos importada.');

        // Repite para otras tablas:
        $this->importTable('candidato');
        $this->importTable('votos_todos');
        $this->importTable('resultados');
        $this->importTable('images');

        $this->info('Importación completa.');
    }

    private function importTable($table)
    {
        $this->info("Importando tabla $table...");

        $rows = DB::connection('sqlite_backup')->table($table)->get();

        foreach ($rows as $row) {
            DB::connection('pgsql')->table($table)->updateOrInsert(
                [key($row) => reset($row)], // usa el primer campo como clave, mejor ajustar según tabla
                (array) $row
            );
        }

        $this->info("Tabla $table importada.");
    }
}
