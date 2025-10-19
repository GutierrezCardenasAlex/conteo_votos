<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

class ImportSQLite extends Command
{
    protected $signature = 'import:sqlite';
    protected $description = 'Importa datos desde SQLite a PostgreSQL';

    public function handle()
    {
        $this->info("Leyendo datos de SQLite...");

        // Obtiene todas las tablas de SQLite
        $tables = DB::connection('sqlite_temp')->select("SELECT name FROM sqlite_master WHERE type='table' AND name NOT LIKE 'sqlite_%'");

        foreach ($tables as $table) {
            $tableName = $table->name;
            $this->info("Importando tabla: $tableName");

            // Obtiene los registros de SQLite
            $rows = DB::connection('sqlite_temp')->table($tableName)->get();

            foreach ($rows as $row) {
                // Convierte a array
                $data = (array) $row;

                // Inserta en PostgreSQL
                DB::connection('pgsql')->table($tableName)->insert($data);
            }
        }

        $this->info("Importación completada!");
    }
}
