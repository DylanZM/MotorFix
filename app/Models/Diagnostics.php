<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Diagnostics extends Model
{
    use HasFactory;

    protected $table = 'diagnostics';

    // Campos que se pueden asignar masivamente
    protected $fillable = [
        'service_id',       // ID del servicio (foreign key)
        'mechanic_id',      // ID del mecánico (foreign key)
        'diagnosis_date',   // Fecha del diagnóstico
        'diagnosis',        // Diagnóstico detallado
        'estimated_cost',   // Costo estimado
        'status',           // Estado del diagnóstico
    ];

    // Campos que deben ser tratados como fechas
    protected $dates = [
        'diagnosis_date',
        'created_at',
        'updated_at',
    ];

    // Valores por defecto
    protected $attributes = [
        'status' => 'En proceso',
    ];

    // Conversión de tipos
    protected $casts = [
        'estimated_cost' => 'decimal:2',
        'diagnosis_date' => 'datetime',
    ];

    /**
     * Relación con el servicio
     */
    public function service()
    {
        return $this->belongsTo(Service::class);
    }

    /**
     * Relación con el mecánico
     */
    public function mechanic()
    {
        return $this->belongsTo(User::class, 'mechanic_id');
    }

    /**
     * Obtener el vehículo a través del servicio
     */
    public function car()
    {
        return $this->hasOneThrough(Cars::class, Service::class, 'id', 'id', 'service_id', 'car_id');
    }

    /**
     * Obtener el cliente a través del servicio
     */
    public function client()
    {
        return $this->hasOneThrough(User::class, Service::class, 'id', 'id', 'service_id', 'user_id');
    }

    /**
     * Scope para diagnósticos en proceso
     */
    public function scopeInProgress($query)
    {
        return $query->where('status', 'En proceso');
    }

    /**
     * Scope para diagnósticos resueltos
     */
    public function scopeResolved($query)
    {
        return $query->where('status', 'Resuelto');
    }

    /**
     * Scope para diagnósticos de un mecánico específico
     */
    public function scopeByMechanic($query, $mechanicId)
    {
        return $query->where('mechanic_id', $mechanicId);
    }
}