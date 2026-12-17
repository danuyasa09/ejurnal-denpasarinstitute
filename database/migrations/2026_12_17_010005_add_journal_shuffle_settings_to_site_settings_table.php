<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('site_settings', function (Blueprint $table): void {
            $table->boolean('journal_shuffle_on_load')->default(true)->after('manager_url');
            $table->boolean('journal_auto_shuffle')->default(true)->after('journal_shuffle_on_load');
            $table->unsignedSmallInteger('journal_shuffle_interval_seconds')->default(5)->after('journal_auto_shuffle');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('site_settings', function (Blueprint $table): void {
            $table->dropColumn([
                'journal_shuffle_on_load',
                'journal_auto_shuffle',
                'journal_shuffle_interval_seconds',
            ]);
        });
    }
};
