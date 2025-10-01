<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Laptop extends Model
{
    use HasFactory;
    protected $primaryKey = 'service_tag';
    public $incrementing = false;
    protected $keyType = 'string';
    protected $fillable = [
        'service_tag',
        'name',
        'cauhinh',
        'warranty_start',
        'warranty_end',
    ];
}
