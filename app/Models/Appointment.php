<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Appointment extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'staff_id',
        'service_id',
        'appointment_time',
        'status',
        'notes',
    ];

    protected $casts = [
        'appointment_time' => 'datetime',
    ];

    public function client()
    {
        return $this->belongsTo(Client::class, 'user_id');
    }

    public function staff()
    {
        return $this->belongsTo(Staff::class);
    }

    public function service()
    {
        return $this->belongsTo(Service::class);
    }

    public function payment()
    {
        return $this->hasOne(Payment::class);
    }
}
