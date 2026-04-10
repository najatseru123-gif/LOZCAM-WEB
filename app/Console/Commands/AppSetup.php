<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\DB;

class AppSetup extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'app:setup';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Setup app: migrations + roles seed, storage link, clear caches, npm build';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $this->info('🚀 Starting php artisan app:setup...');

        $bar = $this->output->createProgressBar(5);
        $bar->start();

        // 1. Run migrations
        $this->info('1/5 Running migrations...');
        Artisan::call('migrate', ['--force' => true]);
        $this->newLine();
        $bar->advance();

        // 2. Seed roles (idempotent)
        $this->info('2/5 Seeding roles (admin, cliente, empleado)...');
        Artisan::call('db:seed', ['--class' => 'RolesUsuariosSeeder']);
        $this->newLine();
        $bar->advance();

        // 3. Storage link
        $this->info('3/5 Creating storage symlink...');
        Artisan::call('storage:link');
        $this->newLine();
        $bar->advance();

        // 4. Clear all caches
        $this->info('4/5 Clearing all caches...');
        Artisan::call('optimize:clear');
        $this->newLine();
        $bar->advance();

        // 5. Build assets
        $this->info('5/5 Building Vite assets (npm run build)...');
        exec('npm run build');
        $this->newLine();
        $bar->advance();
        $bar->finish();

        $this->newLine(2);
        $this->info('✅ app:setup completed successfully!');
        $this->info('Your environment is now 100% functional.');
        $this->warn('Run `php artisan app:setup` anytime for maintenance.');
    }
}
