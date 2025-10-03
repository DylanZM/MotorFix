<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Cars extends Model
{
    /** @use HasFactory<\Database\Factories\CarsFactory> */
    use HasFactory;

    protected $table = 'cars';

    // Campos que se pueden asignar masivamente
    protected $fillable = [
        'user_id',      // ID del cliente (foreign key)
        'brand',        // Marca del vehículo
        'model',        // Modelo del vehículo
        'year',         // Año del vehículo
        'license_plate', // Placa del vehículo (único)
        'observations'  // Observaciones opcionales
    ];

}
