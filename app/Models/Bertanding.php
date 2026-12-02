<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Bertanding extends Model
{
    protected $table = 'bertanding';
    public $incrementing = false;
    public $timestamps = false;

    protected $fillable = [
        'Id_game',
        'Id_tim',
        'Skor',
        'Penalti',
    ];
}
