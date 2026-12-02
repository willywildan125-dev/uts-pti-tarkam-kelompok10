<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Tim extends Model
{
    protected $table = 'tim';
    protected $primaryKey = 'id_tim';
    public $timestamps = false;

    protected $fillable = ['Nama_tim', 'asal', 'logo'];

    public function getLogoUrlAttribute(): ?string
    {
        return $this->logo ? asset('storage/' . $this->logo) : null;
    }

    public function pemain()
    {
        return $this->hasMany(Pemain::class, 'Id_tim', 'id_tim');
    }

    public function staff()
    {
        return $this->hasMany(Staff::class, 'Id_tim', 'id_tim');
    }

    public function managers()
    {
        return $this->hasMany(User::class, 'Id_tim', 'id_tim');
    }

    public function games()
    {
        return $this->belongsToMany(Game::class, 'bertanding', 'Id_tim', 'Id_game')
            ->withPivot(['Skor', 'Penalti']);
    }
}
