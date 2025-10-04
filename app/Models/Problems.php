<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Problems extends Model
{
    use HasFactory;

    protected $table = 'problems';

    // Campos que se pueden asignar masivamente
    protected $fillable = [
        'service_id',   // ID del servicio (foreign key)
        'description',  // Descripción del problema
    ];

    // Relación con el servicio
    public function service()
    {
        return $this->belongsTo(Service::class);
    }

    // Relación indirecta con el vehículo a través del servicio
    public function car()
    {
        return $this->hasOneThrough(Cars::class, Service::class, 'id', 'id', 'service_id', 'car_id');
    }

    // Relación indirecta con el cliente a través del servicio
    public function client()
    {
        return $this->hasOneThrough(User::class, Service::class, 'id', 'id', 'service_id', 'user_id');
    }

    // Scope para obtener problemas por servicio
    public function scopeByService($query, $serviceId)
    {
        return $query->where('service_id', $serviceId);
    }

    // Accessor para mostrar información resumida
    public function getShortDescriptionAttribute()
    {
        return strlen($this->description) > 50 
            ? substr($this->description, 0, 50) . '...' 
            : $this->description;
    }

    // Método para obtener información completa del problema
    public function getFullInfoAttribute()
    {
        return [
            'problem_id' => $this->id,
            'description' => $this->description,
            'service' => $this->service,
            'car' => $this->service->car ?? null,
            'client' => $this->service->user ?? null,
        ];
    }
}