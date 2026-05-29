<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('portfolio_items', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->string('category'); // Web, Mobile, Software, Networking, etc.
            $table->string('client_name')->nullable();
            $table->string('thumbnail')->nullable();
            $table->json('gallery')->nullable(); // array of image paths
            $table->text('description');
            $table->json('technologies')->nullable(); // array of tech names
            $table->string('live_url')->nullable();
            $table->date('completion_date')->nullable();
            $table->boolean('is_featured')->default(false);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('portfolio_items');
    }
};
