<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
///holas
class Vehiculos extends Model
{
    use HasFactory, SoftDeletes;


    protected $table = 'vehiculos';

    protected $fillable = [
        "user_id",
        "placa",
        "marca",
        "modelo",
        "anio",
        "color",
        "tipo",
        "estado",
    ];


    public function user()
    {
        return $this->belongsTo(User::class);
    }
}