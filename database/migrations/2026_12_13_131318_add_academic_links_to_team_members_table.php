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
            $table->string('sinta_url', 2048)->nullable()->after('photo');
            $table->string('scopus_url', 2048)->nullable()->after('sinta_url');
            $table->string('orcid_url', 2048)->nullable()->after('scopus_url');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('team_members', function (Blueprint $table): void {
            $table->dropColumn(['sinta_url', 'scopus_url', 'orcid_url']);
        });
    }
};
