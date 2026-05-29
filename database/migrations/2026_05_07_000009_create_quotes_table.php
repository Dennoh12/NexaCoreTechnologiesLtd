<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('quotes', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('email');
            $table->string('phone', 20)->nullable();
            $table->string('company_name')->nullable();
            $table->json('services'); // array of selected services
            $table->text('description');
            $table->string('budget')->nullable();
            $table->string('timeline')->nullable();
            $table->string('source')->nullable(); // how did you hear about us
            $table->enum('status', ['new', 'reviewed', 'converted', 'rejected'])->default('new');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('quotes');
    }
};
