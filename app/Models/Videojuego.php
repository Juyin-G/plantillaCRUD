<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Videojuego extends Model
{
    use HasFactory;

    protected $fillable = [
        'titulo',
        'plataforma',
        'precio',
        'stock',
        'desarrollador_id',
        'imagen'
    ];

    public function desarrollador()
    {
        return $this->belongsTo(Desarrollador::class);
    }
}
