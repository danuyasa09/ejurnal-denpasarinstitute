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
        Schema::create('site_settings', function (Blueprint $table) {
            $table->id();
            $table->string('site_name')->default('Denpasar Institute');
            $table->string('tagline')->default('Research & Innovation');
            $table->string('hero_title')->default('E-Journal Denpasar Institute');
            $table->string('hero_subtitle');
            $table->string('hero_note');
            $table->string('logo')->nullable();
            $table->string('banner')->nullable();
            $table->string('email');
            $table->string('location');
            $table->text('footer_description');
            $table->text('footer_note');
            $table->string('submission_url', 2048)->nullable();
            $table->string('member_url', 2048)->nullable();
            $table->string('manager_url', 2048)->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('site_settings');
    }
};
