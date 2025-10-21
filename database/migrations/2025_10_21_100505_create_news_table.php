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
        Schema::create('news', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('data_source_id')->index();
            $table->unsignedBigInteger('source_id')->index();
            $table->string('title');
            $table->longText('content');
            $table->string('category')->nullable()->index();
            $table->text('description')->nullable();
            $table->string('image')->nullable();
            $table->string('author')->nullable();
            $table->dateTime('published_at')->nullable();
            $table->timestamps();
            $table->unique(['title', 'source_id', 'data_source_id', 'published_at']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('news');
    }
};
