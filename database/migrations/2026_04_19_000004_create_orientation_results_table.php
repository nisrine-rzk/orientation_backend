<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('orientation_results', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->foreignId('primary_domain_id')->constrained('domains')->onDelete('cascade');
            $table->json('scores');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('orientation_results');
    }
};
