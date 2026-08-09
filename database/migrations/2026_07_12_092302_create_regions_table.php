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
        Schema::create('regions', function (Blueprint $table) {
            $table->id();

            $table->string('slug')->unique();
            $table->string('label');
            $table->string('description')->nullable();

            $table->json('layout');
            $table->string('custom_css')->nullable();
            
            $table->timestamps();
        });

        Schema::create('region_components', function (Blueprint $table) {
            $table->id();
            $table->foreignId('region_id')
            ->constrained()
            ->cascadeOnDelete();
            $table->foreignId('component_id')
            ->constrained()
            ->cascadeOnDelete();
            $table->smallInteger('order', false, true)->unique();
            $table->json('settings');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('region_components');
        Schema::dropIfExists('regions');
    }
};
