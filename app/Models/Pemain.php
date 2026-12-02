<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pemain extends Model
{
    protected $table = 'pemain';
    protected $primaryKey = 'Id_pemain';
    public $timestamps = false;

    protected $fillable = [
        'Nama_pemain',
        'Posisi',
        'No_punggung',
        'Status',
        'Sanksi',
        'Id_tim',
    ];

    protected static ?array $kartuCache = null;

    public static function kartuFilePath(): string
    {
        return storage_path('app/sanksi_kartu.json');
    }

    public static function allKartuMap(): array
    {
        if (static::$kartuCache !== null) {
            return static::$kartuCache;
        }

        $path = static::kartuFilePath();
        if (!is_file($path)) {
            return static::$kartuCache = [];
        }

        $decoded = json_decode((string) file_get_contents($path), true);

        return static::$kartuCache = is_array($decoded) ? $decoded : [];
    }

    public static function saveKartu(int $pemainId, int $kuning, int $merah): void
    {
        $map = static::allKartuMap();
        $key = (string) $pemainId;

        if ($kuning <= 0 && $merah <= 0) {
            unset($map[$key]);
        } else {
            $map[$key] = [
                'kuning' => max(0, $kuning),
                'merah'  => max(0, $merah),
            ];
        }

        $path = static::kartuFilePath();
        $dir = dirname($path);
        if (!is_dir($dir)) {
            mkdir($dir, 0755, true);
        }

        file_put_contents($path, json_encode($map, JSON_PRETTY_PRINT));
        static::$kartuCache = $map;
    }

    public function getKartuKuningAttribute(): int
    {
        $map = static::allKartuMap();
        $key = (string) $this->Id_pemain;

        return (int) ($map[$key]['kuning'] ?? 0);
    }

    public function getKartuMerahAttribute(): int
    {
        $map = static::allKartuMap();
        $key = (string) $this->Id_pemain;

        return (int) ($map[$key]['merah'] ?? 0);
    }

    public function scopeOrderByPosisi($query)
    {
        return $query->orderByRaw("CASE LOWER(Posisi) WHEN 'kiper' THEN 1 WHEN 'bek' THEN 2 WHEN 'gelandang' THEN 3 WHEN 'penyerang' THEN 4 ELSE 5 END ASC")
            ->orderBy('No_punggung');
    }

    public function tim()
    {
        return $this->belongsTo(Tim::class, 'Id_tim', 'id_tim');
    }
}
