<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Hash;

class AdminHashPassword extends Command
{
    protected $signature = 'admin:hash-password';

    protected $description = 'Generate a bcrypt hash to use as ADMIN_PASSWORD in .env';

    public function handle(): int
    {
        $password = (string) $this->secret('Password admin baru (min. 12 karakter)');

        if (mb_strlen($password) < 12) {
            $this->error('Password terlalu pendek. Minimal 12 karakter.');

            return self::FAILURE;
        }

        if ($password !== (string) $this->secret('Ulangi password')) {
            $this->error('Password tidak sama.');

            return self::FAILURE;
        }

        $this->line('Salin baris ini ke .env (tanda kutip tunggal wajib):');
        $this->line("ADMIN_PASSWORD='" . Hash::make($password) . "'");
        $this->line('Lalu jalankan: php artisan config:clear');

        return self::SUCCESS;
    }
}
