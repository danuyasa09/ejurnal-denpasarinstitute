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
        Schema::table('team_members', function (Blueprint $table): void {
            $table->string('google_scholar_url', 2048)->nullable()->after('orcid_url');
            $table->string('others_url', 2048)->nullable()->after('google_scholar_url');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('team_members', function (Blueprint $table): void {
            $table->dropColumn(['google_scholar_url', 'others_url']);
        });
    }
};
