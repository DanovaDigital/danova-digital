<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

/**
 * Perbaikan data yang aman: tidak ada baris yang dihapus, dan hanya nilai lama
 * yang dikenali yang diubah. Isi yang sudah diedit lewat admin dibiarkan.
 */
return new class extends Migration
{
    public function up(): void
    {
        $this->replaceSetting('contact.whatsapp', ['6281234567890', '081234567890', '+6281234567890'], '6285111044812');
        $this->replaceSetting('contact.email', ['danovaagency@gmail.com'], 'tanya@danovadigital.com');
        $this->replaceSetting('contact.email_subject', ['Project Inquiry — Danova'], 'Tanya Proyek Website | Danova');

        // Database baru (belum ada FAQ) diisi oleh seeder, bukan oleh migrasi ini.
        if (! DB::table('faqs')->exists()) {
            return;
        }

        // FAQ bawaan lama membahas DP dan biaya: disembunyikan, bukan dihapus.
        DB::table('faqs')->whereIn('question', [
            'Berapa lama waktu pengerjaan project?',
            'Berapa kali revisi yang didapat?',
            'Bagaimana sistem pembayaran?',
            'Apakah termasuk domain dan hosting?',
            'Siapa yang pegang file source code?',
            'Apakah ada maintenance atau support setelah launch?',
            'Bagaimana jika saya gaptek atau belum pernah kelola website?',
            'Berapa biaya perpanjangan di tahun ke-2?',
            'Apakah Danova handle SEO dan copywriting?',
        ])->update(['is_published' => false, 'updated_at' => now()]);

        foreach (require database_path('data/faqs.php') as $index => [$question, $answer]) {
            if (! DB::table('faqs')->where('question', $question)->exists()) {
                DB::table('faqs')->insert([
                    'question' => $question,
                    'answer' => $answer,
                    'sort_order' => $index + 1,
                    'is_published' => true,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }
        }
    }

    public function down(): void
    {
        // Sengaja kosong: nilai kontak yang salah tidak perlu dikembalikan.
    }

    private function replaceSetting(string $key, array $wrong, string $correct): void
    {
        DB::table('site_settings')->where('key', $key)->whereIn('value', $wrong)
            ->update(['value' => $correct, 'updated_at' => now()]);
    }
};
