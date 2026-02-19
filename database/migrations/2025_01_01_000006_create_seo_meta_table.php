<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('seo_meta', function (Blueprint $table) {
            $table->id();
            // Polymorphic: can belong to a Post, Service, Project, or be a static page
            $table->string('seoable_type')->nullable();
            $table->unsignedBigInteger('seoable_id')->nullable();
            $table->string('page_key')->nullable();    // for static pages: "home","about","contact"
            $table->string('meta_title')->nullable();
            $table->text('meta_description')->nullable();
            $table->string('meta_keywords')->nullable();
            $table->string('og_title')->nullable();
            $table->text('og_description')->nullable();
            $table->foreignId('og_image_id')->nullable()->constrained('media')->nullOnDelete();
            $table->string('twitter_card')->default('summary_large_image');
            $table->string('canonical_url')->nullable();
            $table->string('robots')->default('index,follow');
            $table->json('structured_data')->nullable(); // JSON-LD
            $table->timestamps();

            $table->index(['seoable_type', 'seoable_id']);
            $table->index('page_key');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('seo_meta');
    }
};
