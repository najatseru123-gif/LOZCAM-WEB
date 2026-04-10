<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Log;
use Exception;

class DbAutoRepair extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'db:autorepair';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Diagnóstico y auto-reparación de la base de datos';

    /**
     * Expected tables in the schema
     */
    private array $expectedTables = [
        'roles',
        'usuarios',
        'obras',
        'asignaciones',
        'reportes',
        'pagos',
        'citas',
        'migrations',
        'personal_access_tokens',
        'failed_jobs',
        'password_resets',
        'users', // Laravel default, may not be used
    ];

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $this->info('Iniciando diagnóstico de base de datos...');

        try {
            // 1. Verificar conexión DB
            DB::connection()->getPdo();

            // 2. Verificar tablas esperadas
            $missingTables = [];
            foreach ($this->expectedTables as $table) {
                if (!Schema::hasTable($table)) {
                    $missingTables[] = $table;
                }
            }

            if (!empty($missingTables)) {
                $this->warn('Tablas faltantes detectadas: ' . implode(', ', $missingTables));
                $this->runMigrations();
            }

            // 3. Verificar datos maestros (roles)
            $rolesCount = DB::table('roles')->count();
            if ($rolesCount === 0) {
                $this->warn('Roles maestros faltantes. Ejecutando seeder...');
                Artisan::call('db:seed', ['--class' => 'RolesUsuariosSeeder']);
            }

            // 4. Verificar integridad referencial (ejemplo: usuarios.rol_id válido)
            $this->checkReferentialIntegrity();

            // 5. Verificar admins existen
            $adminCount = DB::table('usuarios')->where('rol_id', 1)->count();
            if ($adminCount === 0) {
                $this->warn('Administradores faltantes. Ejecutando seeder...');
                Artisan::call('db:seed', ['--class' => 'RolesUsuariosSeeder']);
            }

            // 6. Status final
            Artisan::call('migrate:status');
            $this->info('El esquema está reparado y funcional.');
            
        } catch (Exception $e) {
            Log::error('Auto-repair failed: ' . $e->getMessage());
            $this->error('Error durante reparación: ' . $e->getMessage());
        }
    }

    /**
     * Run pending migrations
     */
    private function runMigrations()
    {
        $this->info('Ejecutando migraciones pendientes...');
        Artisan::call('migrate', ['--force' => true]);
    }

    /**
     * Check referential integrity for key FKs
     */
    private function checkReferentialIntegrity()
    {
        // Check usuarios.rol_id -> roles.id
        $invalidRolUsers = DB::table('usuarios')
            ->whereNotNull('rol_id')
            ->whereNotExists(function ($query) {
                $query->select(DB::raw(1))
                    ->from('roles')
                    ->whereColumn('roles.id', 'usuarios.rol_id');
            })->count();

        if ($invalidRolUsers > 0) {
            $this->warn("{$invalidRolUsers} usuarios con rol_id inválido. Creando migración correctiva...");
            $this->createFixMigration('fix_invalid_rol_users', 
                "UPDATE usuarios SET rol_id = 1 WHERE rol_id NOT IN (SELECT id FROM roles);"
            );
            $this->runMigrations();
        }

        // Add more checks for other FKs (obras.usuario_id, reportes.user_id, etc.)
        $invalidObraUsers = DB::table('obras')
            ->whereNotNull('usuario_id')
            ->whereNotExists(function ($query) {
                $query->select(DB::raw(1))
                    ->from('usuarios')
                    ->whereColumn('usuarios.id', 'obras.usuario_id');
            })->count();

        if ($invalidObraUsers > 0) {
            $this->warn("{$invalidObraUsers} obras con usuario_id inválido. Creando migración correctiva...");
            $this->createFixMigration('fix_invalid_obra_users',
                "UPDATE obras SET usuario_id = (SELECT MIN(id) FROM usuarios WHERE rol_id = 3 LIMIT 1) WHERE usuario_id NOT IN (SELECT id FROM usuarios);"
            );
            $this->runMigrations();
        }

        // Similar checks for reportes.user_id, pagos, etc. can be added
    }

    /**
     * Create a temporary migration to fix data
     */
    private function createFixMigration(string $name, string $sql)
    {
        $timestamp = now()->format('Y_m_d_His');
        $migrationName = "{$timestamp}_fix_{$name}.php";
        $path = database_path("migrations/{$migrationName}");

        $content = "<?php\n\nuse Illuminate\Database\Migrations\Migration;\nuse Illuminate\Database\Schema\Blueprint;\nuse Illuminate\Support\Facades\Schema;\nuse Illuminate\Support\Facades\DB;\n\nreturn new class extends Migration\n{\n    public function up()\n    {\n        DB::statement('{$sql}');\n    }\n\n    public function down()\n    {\n        // No reversible\n    }\n};";

        file_put_contents($path, $content);
        $this->info("Migración correctiva creada: {$migrationName}");
    }
}
