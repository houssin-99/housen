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
        Schema::create('snack_boxes', function (Blueprint $table) {
            $table->id();
            
            // DE RELATIE: Aan welke frituur is deze box gekoppeld?
            $table->foreignId('frituur_id')->constrained()->onDelete('cascade'); 
            
            $table->string('name');           // Naam van de box (bijv. "Vrijdag Verrassing")
            $table->decimal('price', 8, 2);   // Prijs (max 8 cijfers, 2 na de komma)
            
            
            $table->boolean('is_reserved')->default(false); 
            
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('snack_boxes');
    }
};
