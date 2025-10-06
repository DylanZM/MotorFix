<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Service extends Model
{
    use HasFactory;

    protected $table = 'services';

    // Campos que se pueden asignar masivamente
    protected $fillable = [
        'car_id',       // ID del vehículo (foreign key)
        'user_id',      // ID del cliente (foreign key)
        'request_date', // Fecha de solicitud
        'status',       // Estado del servicio
    ];

    // Campos que deben ser tratados como fechas
    protected $dates = [
        'request_date',
        'created_at',
        'updated_at',
    ];

    // Valores por defecto
    protected $attributes = [
        'status' => 'Pendiente',
    ];

    // Relación con el vehículo
    public function car()
    {
        return $this->belongsTo(Cars::class);
    }

    // Relación con el cliente
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // Alias para mayor claridad
    public function client()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    // Scopes para filtrar por estado
    public function scopePending($query)
    {
        return $query->where('status', 'Pendiente');
    }

    public function scopeInProgress($query)
    {
        return $query->where('status', 'En proceso');
    }

    public function scopeResolved($query)
    {
        return $query->where('status', 'Resuelto');
    }

    // Accessor para mostrar el estado con color o icono
    public function getStatusBadgeAttribute()
    {
        $badges = [
            'Pendiente' => '🔴 Pendiente',
            'En proceso' => '🟡 En proceso',
            'Resuelto' => '🟢 Resuelto'
        ];

        return $badges[$this->status] ?? $this->status;
    }

    // Métodos útiles
    public function isPending()
    {
        return $this->status === 'Pendiente';
    }

    public function isInProgress()
    {
        return $this->status === 'En proceso';
    }

    public function isResolved()
    {
        return $this->status === 'Resuelto';
    }

    // Cambiar estado
    public function markAsInProgress()
    {
        $this->update(['status' => 'En proceso']);
    }

    public function markAsResolved()
    {
        $this->update(['status' => 'Resuelto']);
    }


    public function problems()
    {
        return $this->hasMany(Problems::class, 'service_id');
    }


    public function diagnostics()
    {
        return $this->hasMany(Diagnostics::class);
    }

    // Obtener el último diagnóstico
    public function latestDiagnostic()
    {
        return $this->hasOne(Diagnostics::class)->latest('diagnosis_date');
    }

    public function problem()
    {
      return $this->hasOne(\App\Models\Problems::class, 'service_id');
    }
}