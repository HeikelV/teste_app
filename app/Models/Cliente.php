<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Cliente extends Model
{
    protected $fillable = [
        'nombre',
        'telefono',
        'email',
        'foto',
    ];

    /**
     * The "booted" method of the model.
     */
    protected static function booted()
    {
        static::deleting(function ($cliente) {
            if ($cliente->foto) {
                \Illuminate\Support\Facades\Storage::disk('public')->delete($cliente->foto);
            }
        });

        static::updating(function ($cliente) {
            if ($cliente->isDirty('foto') && $cliente->getOriginal('foto')) {
                \Illuminate\Support\Facades\Storage::disk('public')->delete($cliente->getOriginal('foto'));
            }
        });
    }
}
