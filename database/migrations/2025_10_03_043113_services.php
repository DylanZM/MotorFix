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
        Schema::create('services', function (Blueprint $table) {
            $table->id(); // IdServicio INT AUTO_INCREMENT PRIMARY KEY
            $table->foreignId('car_id')->constrained('cars')->onDelete('cascade'); // IdVehiculo with foreign key to cars
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade'); // IdCliente with foreign key to users
            $table->datetime('request_date')->default(now()); // FechaSolicitud DATETIME DEFAULT CURRENT_TIMESTAMP
            $table->enum('status', ['Pendiente', 'En proceso', 'Resuelto'])->default('Pendiente'); // Estado ENUM with default
            $table->timestamps();
            
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('services');
    }
};
