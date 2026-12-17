<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('site_settings', function (Blueprint $table): void {
            $table->boolean('journal_shuffle_on_load')->default(false)->change();
            $table->boolean('journal_auto_shuffle')->default(false)->change();
        });

        DB::table('site_settings')->update([
            'journal_shuffle_on_load' => false,
            'journal_auto_shuffle' => false,
        ]);
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('site_settings', function (Blueprint $table): void {
            $table->boolean('journal_shuffle_on_load')->default(true)->change();
            $table->boolean('journal_auto_shuffle')->default(true)->change();
        });

        DB::table('site_settings')->update([
            'journal_shuffle_on_load' => true,
            'journal_auto_shuffle' => true,
        ]);
    }
};
