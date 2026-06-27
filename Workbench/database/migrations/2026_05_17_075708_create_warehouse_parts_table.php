<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('warehouse_parts', function (Blueprint $table) {
            $table->id();
            
            $table->foreignId('branch_id')->constrained('branches')->cascadeOnDelete();
            
            $table->foreignId('part_type_id')->constrained('part_types')->cascadeOnDelete();
            
            $table->integer('count')->default(0);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('warehouse_parts');
    }
};