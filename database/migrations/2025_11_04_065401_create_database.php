<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{

    public function up(): void
    {
        Schema::create('pages', function(Blueprint $table) {
            $table->id();
            $table->integer('owned_id');
            $table->string('created_by', 100)->nullable();
            $table->string('updated_by', 100)->nullable();
            $table->string('deleted_by', 100)->nullable();
            $table->timestamps();
            $table->softDeletes();
            $table->foreignId('parent_id')->nullable()->constrained('pages')->cascadeOnDelete();
            $table->string('slug', 255);
            $table->string('name', 255);
            $table->integer('sequence_number');
        });

        Schema::create('page_details', function(Blueprint $table){
            $table->id();
            $table->integer('owned_id');
            $table->string('created_by', 100)->nullable();
            $table->string('updated_by', 100)->nullable();
            $table->string('deleted_by', 100)->nullable();
            $table->timestamps();
            $table->softDeletes();
            $table->foreignId('page_id')->constrained('pages')->cascadeOnDelete();
            $table->string('lang');
            $table->string('title', 255);
            $table->text('subtitle');
        });

        Schema::create('content_abouts', function(Blueprint $table){
            $table->id();
            $table->integer('owned_id');
            $table->string('created_by', 100)->nullable();
            $table->string('updated_by', 100)->nullable();
            $table->string('deleted_by', 100)->nullable();
            $table->timestamps();
            $table->softDeletes();
            $table->foreignId('parent_id')->nullable()->constrained('content_abouts')->onDelete('cascade');
            $table->string('lang');
            $table->string('icon', 255);
            $table->string('title', 255);
            $table->string('subtitle',255);
            $table->text('description')->nullable();
        });

        Schema::create('content_managements', function(Blueprint $table){
            $table->id();
            $table->integer('owned_id');
            $table->string('created_by', 100)->nullable();
            $table->string('updated_by', 100)->nullable();
            $table->string('deleted_by', 100)->nullable();
            $table->timestamps();
            $table->softDeletes();
            $table->string('type');
            $table->string('lang');
            $table->string('name', 255);
            $table->string('position', 255);
            $table->year('start_period');
            $table->year('end_period')->nullable();
            $table->string('description')->nullable();
            $table->integer('sequence_number');
        });

        Schema::create('content_certifications', function(Blueprint $table){
            $table->id();
            $table->integer('owned_id');
            $table->string('created_by', 100)->nullable();
            $table->string('updated_by', 100)->nullable();
            $table->string('deleted_by', 100)->nullable();
            $table->timestamps();
            $table->softDeletes();
            $table->string('lang');
            $table->string('title', 255);
            $table->string('description', 255)->nullable();
        });

        Schema::create('content_certification_items', function(Blueprint $table){
            $table->id();
            $table->integer('owned_id');
            $table->string('created_by', 100)->nullable();
            $table->string('updated_by', 100)->nullable();
            $table->string('deleted_by', 100)->nullable();
            $table->timestamps();
            $table->softDeletes();
            $table->bigInteger('certification_id')->constrained('content_certification')->OnDelete('cascade');
            $table->string('title', 255);
            $table->text('description')->nullable();
            $table->string('subtitle',255);
            $table->string('certification_number', 128);
            $table->date('registration_date');
        });

        Schema::create('content_supporting_professions', function(Blueprint $table){
            $table->id();
            $table->integer('owned_id');
            $table->string('created_by', 100)->nullable();
            $table->string('updated_by', 100)->nullable();
            $table->string('deleted_by', 100)->nullable();
            $table->timestamps();
            $table->softDeletes();
            $table->string('lang');
            $table->string('title', 255);
            $table->text('description')->nullable();
        });

        Schema::create('content_service', function(Blueprint $table){
            $table->id();
            $table->integer('owned_id');
            $table->string('created_by', 100)->nullable();
            $table->string('updated_by', 100)->nullable();
            $table->string('deleted_by', 100)->nullable();
            $table->timestamps();
            $table->softDeletes();
            $table->string('category');
            $table->foreignId('parent_id')->nullable()->constrained('content_service')->onDelete('cascade');
            $table->string('lang');
            $table->string('title', 255);
            $table->text('description');
        });

        Schema::create('investor_categories', function(Blueprint $table){
            $table->id();
            $table->integer('owned_id');
            $table->string('created_by', 100)->nullable();
            $table->string('updated_by', 100)->nullable();
            $table->string('deleted_by', 100)->nullable();
            $table->timestamps();
            $table->softDeletes();
            $table->foreignId('parent_id')->nullable()->constrained('investor_categories')->onDelete('cascade');
            $table->string('lang');
            $table->string('title', 255);
        });

        Schema::create('content_investor', function(Blueprint $table){
            $table->id();
            $table->integer('owned_id');
            $table->string('created_by', 100)->nullable();
            $table->string('updated_by', 100)->nullable();
            $table->string('deleted_by', 100)->nullable();
            $table->timestamps();
            $table->softDeletes();
            $table->foreignId('investor_category_id')->constrained('investor_categories')->onDelete('cascade');
            $table->string('lang');
            $table->string('title', 255);
            $table->text('description');
            $table->year('published_year');
        });

        Schema::create('content_company_governances', function(Blueprint $table){
            $table->id();
            $table->integer('owned_id');
            $table->string('created_by', 100)->nullable();
            $table->string('updated_by', 100)->nullable();
            $table->string('deleted_by', 100)->nullable();
            $table->timestamps();
            $table->softDeletes();
            $table->string('lang');
            $table->string('title', 255);
            $table->text('description');
        });

        Schema::create('post_categories', function(Blueprint $table){
            $table->id();
            $table->integer('owned_id');
            $table->string('created_by', 100)->nullable();
            $table->string('updated_by', 100)->nullable();
            $table->string('deleted_by', 100)->nullable();
            $table->timestamps();
            $table->softDeletes();
            $table->string('lang');
            $table->string('title', 255);
        });

        Schema::create('posts', function(Blueprint $table){
            $table->id();
            $table->integer('owned_id');
            $table->string('created_by', 100)->nullable();
            $table->string('updated_by', 100)->nullable();
            $table->string('deleted_by', 100)->nullable();
            $table->timestamps();
            $table->softDeletes();
            $table->foreignId('post_category_id')->constrained('post_categories')->onDelete('cascade');
            $table->string('title', 255);
            $table->string('slug', 255)->unique();
            $table->text('body');
            $table->boolean('is_published');
            $table->timestamp('published_at');
        });

        Schema::create('content_k3', function(Blueprint $table){
            $table->id();
            $table->integer('owned_id');
            $table->string('created_by', 100)->nullable();
            $table->string('updated_by', 100)->nullable();
            $table->string('deleted_by', 100)->nullable();
            $table->timestamps();
            $table->softDeletes();
            $table->string('lang');
            $table->string('name', 255);
            $table->boolean('is_published');
            $table->timestamp('published_at');
            $table->integer('sequence_number');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pages');
        Schema::dropIfExists('page_details');
        Schema::dropIfExists('content_abouts');
        Schema::dropIfExists('content_managements');
        Schema::dropIfExists('content_certifications');
        Schema::dropIfExists('content_certification_items');
        Schema::dropIfExists('content_supporting_professions');
        Schema::dropIfExists('content_service');
        Schema::dropIfExists('investor_categories');
        Schema::dropIfExists('content_investors');
        Schema::dropIfExists('content_company_governances');
        Schema::dropIfExists('page_categories');
        Schema::dropIfExists('posts');
        Schema::dropIfExists('content_k3');

    }
};
