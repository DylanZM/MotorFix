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
        Schema::create('diagnostics', function (Blueprint $table) {
            $table->id(); // IdDiagnostico INT AUTO_INCREMENT PRIMARY KEY
            $table->foreignId('service_id')->constrained('services')->onDelete('cascade'); // IdServicio with foreign key to services
            $table->foreignId('mechanic_id')->references('id')->on('users')->onDelete('cascade'); // IdMecanico with foreign key to users
            $table->datetime('diagnosis_date')->default(now()); // FechaDiagnostico DATETIME DEFAULT CURRENT_TIMESTAMP
            $table->text('diagnosis'); // Diagnostico TEXT NOT NULL
            $table->decimal('estimated_cost', 10, 2)->nullable(); // CostoEstimado DECIMAL(10,2)
            $table->enum('status', ['En proceso', 'Resuelto'])->default('En proceso'); // Estado ENUM with default
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('diagnostics');
    }
};
