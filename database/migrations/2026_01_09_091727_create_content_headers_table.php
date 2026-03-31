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
        Schema::create('content_headers', function (Blueprint $table) {
            $table->id();
            $table->timestamps();
        });

        Schema::create('contentables', function (Blueprint $table) {
            $table->id();
            $table->foreignId('content_header_id')->constrained('content_headers')->onDelete('cascade');
            $table->morphs('contentable');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('content_headers');
        Schema::dropIfExists('contentables');
    }
};
