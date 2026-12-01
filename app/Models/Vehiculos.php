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
        "usuario_id",
        "placa",
        "marca",
        "modelo",
        "anio",
        "color",
        "tipo",
        "estado",
    ];


    public function usuario()
    {
        return $this->belongsTo(Usuario::class, 'usuario_id');
    }
}