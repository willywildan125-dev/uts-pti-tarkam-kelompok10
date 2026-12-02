<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Game extends Model
{
    protected $table = 'game';
    protected $primaryKey = 'Id_game';
    public $timestamps = false;

    protected $fillable = [
        'Ronde',
        'Jadwal',
        'lapangan',
    ];

    public function tims()
    {
        return $this->belongsToMany(Tim::class, 'bertanding', 'Id_game', 'Id_tim')
            ->withPivot(['Skor', 'Penalti']);
    }
}
