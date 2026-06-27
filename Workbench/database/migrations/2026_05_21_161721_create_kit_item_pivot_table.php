<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('kit_item_pivot', function (Blueprint $table) {
            $table->id();

            $table->foreignId('kit_id')->constrained('kits')->cascadeOnDelete();
            
            $table->foreignId('kit_item_id')->constrained('kit_items')->cascadeOnDelete();
                        
            
            $table->integer('count')->default(1);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('kit_item_pivot');
    }
};