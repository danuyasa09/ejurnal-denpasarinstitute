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
        Schema::create('proceedings', function (Blueprint $table) {
            $table->id();
            $table->foreignId('category_id')->nullable()->constrained()->nullOnDelete();
            $table->string('code')->unique();
            $table->string('title');
            $table->text('description');
            $table->string('isbn_issn')->nullable();
            $table->string('organizer')->nullable();
            $table->string('event_date')->nullable();
            $table->string('location')->nullable();
            $table->string('publisher')->nullable();
            $table->json('indexing_links')->nullable();
            $table->string('detail_url', 2048)->nullable();
            $table->string('proceeding_url', 2048)->nullable();
            $table->string('cover')->nullable();
            $table->unsignedInteger('sort_order')->default(0);
            $table->boolean('is_published')->default(true);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('proceedings');
    }
};
