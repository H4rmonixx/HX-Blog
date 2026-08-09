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

        Schema::create('menus', function (Blueprint $table) {
            $table->id();
            $table->string('slug');
            $table->timestamps();
        });

        Schema::create('menu_items', function (Blueprint $table) {
            $table->id();

            $table->foreignId('menu_id')
            ->constrained()
            ->cascadeOnDelete();
            $table->foreignId('menu_item_id')
            ->nullable()
            ->constrained()
            ->cascadeOnDelete();
            
            $table->string('label');
            $table->boolean('visible')->default(true);
            $table->integer('order')->default(0);

            $table->nullableMorphs('linkable');

            $table->timestamps();
        });

    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('menu_items');
        Schema::dropIfExists('menus');
    }
};
