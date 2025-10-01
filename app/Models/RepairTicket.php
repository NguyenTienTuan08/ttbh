<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class RepairTicket extends Model
{
    use HasFactory;

    protected $fillable = [
        'customer_name',
        'phone',
        'address',
        'email',
        'service_tag',
        'description',
        'status',
        'cost',
        'total_cost',
        'currency',
        'created_by',
        'technician_id',
    ];

    // Quan hệ: RepairTicket thuộc về Laptop
    public function laptop()
    {
        return $this->belongsTo(Laptop::class, 'service_tag', 'service_tag');
    }

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function technician()
    {
        return $this->belongsTo(User::class, 'technician_id');
    }
}
