<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;

/**
 * Ganti nama tampilan "YourStudio" menjadi "Your Studio Art Store" di data yang sudah tersimpan.
 *
 * Hanya teks persis "YourStudio" (peka huruf besar/kecil) yang diganti, jadi alamat teknis
 * seperti info@yourstudio.com, instagram.com/yourstudio, dan @yourstudio tidak tersentuh.
 */
return new class extends Migration
{
    private const OLD = 'YourStudio';
    private const NEW = 'Your Studio Art Store';

    /** Kolom teks yang berisi nama toko (hasil pemeriksaan database) */
    private const COLUMNS = [
        'settings' => ['value'],
        'about_us' => ['content', 'content_en'],
        'articles' => ['meta_title', 'meta_title_en'],
        'events' => ['location', 'location_en', 'meta_title', 'meta_title_en', 'meta_description', 'meta_description_en'],
        'products' => ['meta_title'],
        'users' => ['name'],
    ];

    public function up(): void
    {
        $this->swap(self::OLD, self::NEW);
    }

    public function down(): void
    {
        $this->swap(self::NEW, self::OLD);
    }

    private function swap(string $from, string $to): void
    {
        foreach (self::COLUMNS as $table => $columns) {
            if (!DB::getSchemaBuilder()->hasTable($table)) {
                continue;
            }
            foreach ($columns as $column) {
                if (!DB::getSchemaBuilder()->hasColumn($table, $column)) {
                    continue;
                }
                DB::table($table)
                    ->whereRaw('BINARY `' . $column . '` LIKE ?', ['%' . $from . '%'])
                    ->update([$column => DB::raw('REPLACE(`' . $column . '`, ' . DB::getPdo()->quote($from) . ', ' . DB::getPdo()->quote($to) . ')')]);
            }
        }

        // Nama toko dibaca lewat cache Setting dan cache halaman; kosongkan agar langsung berlaku
        Cache::flush();
    }
};
