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
        Schema::create('cars', function (Blueprint $table) {
            $table->id(); // This is equivalent to IdVehiculo INT AUTO_INCREMENT PRIMARY KEY
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade'); // IdCliente with foreign key
            $table->string('brand', 50); // Marca VARCHAR(50) NOT NULL
            $table->string('model', 50); // Modelo VARCHAR(50) NOT NULL
            $table->integer('year'); // Año INT NOT NULL
            $table->string('license_plate', 20)->unique(); // Placa VARCHAR(20) NOT NULL UNIQUE
            $table->text('observations')->nullable(); // Observaciones TEXT
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('cars');
    }
};
