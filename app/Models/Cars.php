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

    // Relación con el usuario (propietario)
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // Alias para mayor claridad
    public function client()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    // Relación con servicios (cuando los implementes)
    public function services()
    {
        //return $this->hasMany(service::class, 'car_id'); //descomentar esto
    }

    // Scopes para filtrar
    public function scopeByBrand($query, $brand)
    {
        return $query->where('brand', $brand);
    }

    public function scopeByYear($query, $year)
    {
        return $query->where('year', $year);
    }

    public function scopeByClient($query, $clientId)
    {
        return $query->where('user_id', $clientId);
    }

    // Accessors para mostrar información combinada
    public function getFullNameAttribute()
    {
        return $this->brand . ' ' . $this->model . ' (' . $this->year . ')';
    }

    public function getDisplayNameAttribute()
    {
        return $this->brand . ' ' . $this->model . ' - ' . $this->license_plate;
    }

    // Métodos útiles
    public function getPendingServicesCount()
    {
        // return $this->services()->where('status', 'Pendiente')->count();
    }

    public function getServiceHistory()
    {
        // return $this->services()->orderBy('request_date', 'desc')->get();
    }
}