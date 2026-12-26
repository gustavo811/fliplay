<?php

namespace App\Console\Commands;

use App\Models\User;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Artisan;

class BootstrapProduction extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'flipplay:bootstrap';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Menyiapkan database SQLite, migrasi, seeding awal (jika kosong), dan storage link untuk production.';

    /**
     * Execute the console command.
     */
    public function handle(): int
    {
        if (config('database.default') === 'sqlite') {
            $dbPath = (string) config('database.connections.sqlite.database');
            if ($dbPath !== ':memory:' && $dbPath !== '') {
                $dir = dirname($dbPath);
                if (! is_dir($dir)) {
                    mkdir($dir, 0775, true);
                }
                if (! file_exists($dbPath)) {
                    touch($dbPath);
                    $this->info("Created SQLite database at {$dbPath}");
                }
            }
        }

        Artisan::call('migrate', ['--force' => true], $this->getOutput());

        if (User::query()->count() === 0) {
            Artisan::call('db:seed', ['--force' => true], $this->getOutput());
            $this->info('Database awal FlipPlay berhasil di-seed.');
        }

        if (! file_exists(public_path('storage'))) {
            Artisan::call('storage:link', [], $this->getOutput());
        }

        $this->info('FlipPlay production bootstrap selesai.');

        return self::SUCCESS;
    }
}
