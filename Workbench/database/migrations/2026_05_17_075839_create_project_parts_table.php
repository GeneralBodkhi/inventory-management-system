<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('project_parts', function (Blueprint $table) {
            $table->id();
            
            $table->foreignId('part_type_id')->constrained('part_types')->cascadeOnDelete();
            
            $table->foreignId('project_id')->constrained('projects')->cascadeOnDelete();

            $table->integer('count')->default(1);
            
            $table->boolean('is_available')->default(false);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('project_parts');
    }
};