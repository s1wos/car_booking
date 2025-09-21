<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('comfort_category_position', function (Blueprint $table) {
            $table->id();
            $table->foreignId('comfort_category_id')->constrained()->cascadeOnDelete();
            $table->foreignId('position_id')->constrained()->cascadeOnDelete();
            $table->timestamps();

            $table->unique(['comfort_category_id', 'position_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('comfort_category_position');
    }
};
