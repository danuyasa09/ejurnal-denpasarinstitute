<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('site_settings')) {
            DB::table('site_settings')->update([
                'email' => 'partners@denpasarinstitute.com',
            ]);
        }
    }

    public function down(): void
    {
        // Non-destructive
    }
};
