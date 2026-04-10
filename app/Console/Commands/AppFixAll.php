<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\DB;

class AppFixAll extends Command
{
    protected $signature = 'app:fix';

    protected $description = 'Fix app: clear caches, ensure roles 1-3 exist, set MAIL_MAILER=log';

    public function handle()
    {
        $this->info('🚀 Ejecutando php artisan app:fix...');

        // 1. Clear caches
        $this->clearCaches();

        // 2. Fix roles
        $this->fixRoles();

        // 3. Fix .env MAIL_MAILER
        $this->fixEnvMail();

        $this->info('✅ app:fix completado exitosamente!');
        $this->line('Ejecuta `php artisan app:fix` anytime for maintenance.');
    }

    private function clearCaches()
    {
        $this->info('Limpiando caches...');
        Artisan::call('config:clear');
        Artisan::call('route:clear');
        Artisan::call('view:clear');
        Artisan::call('cache:clear');
        $this->info('✅ Caches limpiados');
    }

    private function fixRoles()
    {
        $this->info('Verificando roles críticos (IDs 1,2,3)...');
        
        $expectedRoles = [
            1 => 'Admin',
            2 => 'Cliente', 
            3 => 'Encargado'
        ];

        $missingRoles = [];
        foreach ($expectedRoles as $id => $nombre) {
            $exists = DB::table('roles')->where('id', $id)->exists();
            if (!$exists) {
                DB::table('roles')->insert(['id' => $id, 'nombre' => $nombre]);
                $missingRoles[] = "{$id} ({$nombre})";
            }
        }

        if (empty($missingRoles)) {
            $this->info('✅ Todos los roles críticos existen.');
        } else {
            $this->info('✅ Insertados roles: ' . implode(', ', $missingRoles));
        }
    }

    private function fixEnvMail()
    {
        $this->info('Configurando MAIL_MAILER=log...');
        
        $envPath = base_path('.env');
        if (!File::exists($envPath)) {
            $this->error('.env not found!');
            return;
        }

        $content = File::get($envPath);
        if (strpos($content, 'MAIL_MAILER=log') === false) {
            $content = preg_replace('/^MAIL_MAILER=.*/m', 'MAIL_MAILER=log', $content) ?? $content . "\nMAIL_MAILER=log";
            File::put($envPath, $content);
            $this->info('✅ MAIL_MAILER=log agregado.');
        } else {
            $this->info('✅ MAIL_MAILER ya está configurado.');
        }
        Artisan::call('config:clear');
    }
}

