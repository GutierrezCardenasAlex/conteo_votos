<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Symfony\Component\Process\Process;

class SqliteToPostgres extends Command
{
    protected $signature = 'migrate:sqlite-to-postgres';
    protected $description = 'Exporta SQLite a SQL y lo importa a PostgreSQL';

    public function handle()
    {
        $this->info("Comenzando la migración SQLite → PostgreSQL");

        // 1. Ruta del archivo SQLite
        $sqlitePath = database_path('datos.db');
        if (!File::exists($sqlitePath)) {
            $this->error("No se encuentra SQLite en: $sqlitePath");
            return 1;
        }

        // 2. Generar dump SQLite
        $dumpPath = database_path('dump_sqlite.sql');
        $process = new Process([
            'sqlite3', $sqlitePath, '.dump'
        ]);
        $process->run();
        if (!$process->isSuccessful()) {
            $this->error("Error al generar dump SQLite: " . $process->getErrorOutput());
            return 1;
        }
        $dumpSql = $process->getOutput();

        // 3. Adaptar el SQL para PostgreSQL
        $adaptedSql = $this->adaptSqlForPostgres($dumpSql);

        // Guardar dump adaptado
        File::put($dumpPath, $adaptedSql);

        $this->info("Dump adaptado guardado en: $dumpPath");

        // 4. Ejecutar en PostgreSQL usando psql
        // Construir comando psql desde env
        $dbHost = config('database.connections.pgsql.host');
        $dbPort = config('database.connections.pgsql.port');
        $dbDatabase = config('database.connections.pgsql.database');
        $dbUsername = config('database.connections.pgsql.username');
        $dbPassword = config('database.connections.pgsql.password');

        // Opcionalmente establecer env variable PGPASSWORD para que psql no pida contraseña
        $env = $_ENV;
        $env['PGPASSWORD'] = $dbPassword;

        $psqlCmd = [
            'psql',
            "-h", $dbHost,
            "-p", $dbPort,
            "-U", $dbUsername,
            "-d", $dbDatabase,
            "-f", $dumpPath
        ];
        $process2 = new Process($psqlCmd, null, $env);
        $process2->run();

        if (!$process2->isSuccessful()) {
            $this->error("Error al importar SQL a PostgreSQL: " . $process2->getErrorOutput());
            return 1;
        }

        $this->info("Importación exitosa en PostgreSQL.");

        // Puedes borrar el dump si quieres
        // File::delete($dumpPath);

        $this->info("Proceso completado.");
        return 0;
    }

    /**
     * Adaptar cosas básicas del SQL dump de SQLite a sintaxis PostgreSQL
     */
    protected function adaptSqlForPostgres(string $sql): string
    {
        $lines = explode("\n", $sql);
        $out = "";

        foreach ($lines as $line) {
            // Omitir líneas que no queremos
            if (stripos($line, 'BEGIN TRANSACTION') !== false) continue;
            if (stripos($line, 'COMMIT') !== false) continue;
            if (stripos($line, 'PRAGMA foreign_keys') !== false) continue;
            if (stripos($line, 'sqlite_sequence') !== false) continue;

            // Cambios: AUTOINCREMENT → SERIAL / no necesario
            $line = preg_replace('/AUTOINCREMENT/', '', $line);

            // Cambios: tipos de dato, sintaxis de comillas, etc.

            // Otras adaptaciones según tus tablas
            $out .= $line . "\n";
        }

        return $out;
    }
}
