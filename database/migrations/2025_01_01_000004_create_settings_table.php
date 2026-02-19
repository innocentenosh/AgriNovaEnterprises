<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('settings', function (Blueprint $table) {
            $table->id();
            $table->string('key')->unique();           // e.g. "site.logo"
            $table->longText('value')->nullable();     // stored as string/JSON
            $table->string('group')->default('general'); // "general","seo","mail","social"
            $table->string('type')->default('text');   // "text","boolean","json","image"
            $table->string('label')->nullable();       // Human-readable label for admin UI
            $table->text('description')->nullable();
            $table->boolean('is_public')->default(false); // accessible on public site
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('settings');
    }
};
