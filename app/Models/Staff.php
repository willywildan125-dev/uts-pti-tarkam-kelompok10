<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Staff extends Model
{
    protected $table = 'staff';
    protected $primaryKey = 'Id_staff';
    public $timestamps = false;

    protected $fillable = [
        'Nama_staff',
        'Jabatan',
        'Id_tim',
    ];

    public function tim()
    {
        return $this->belongsTo(Tim::class, 'Id_tim', 'id_tim');
    }
}
