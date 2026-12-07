<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        $files = ['geely1.jpg', 'geely2.jpg', 'geely3.jpg'];

        DB::table('galleries')->orderBy('id')->get()->each(function ($row, $i) use ($files) {
            if (isset($files[$i])) {
                DB::table('galleries')
                    ->where('id', $row->id)
                    ->update(['image' => 'uploads/galleries/' . $files[$i]]);
            }
        });
    }

    public function down(): void
    {
        // Tidak ada yang dikembalikan, path lama sudah tidak dipakai.
    }
};