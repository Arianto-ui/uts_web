<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Biodata extends Model
{
    protected $fillable = [
        'nama',
        'nim',
        'deskripsi',
        'foto',
    ];

    public function getFotoUrlAttribute(): string
    {
        $fallback = 'https://placehold.co/600x600?text=No+Foto';

        if (empty($this->foto)) {
            return $fallback;
        }

        $path = str_replace('\\', '/', trim($this->foto));

        if (Str::startsWith($path, ['http://', 'https://'])) {
            return $path;
        }

        if (preg_match('/^[A-Za-z]:\//', $path)) {
            return asset('storage/foto/' . basename($path));
        }

        $cleanPath = ltrim($path, '/');

        if (Str::startsWith($cleanPath, 'storage/')) {
            return asset($cleanPath);
        }

        if (Str::startsWith($cleanPath, 'public/')) {
            return asset('storage/' . Str::after($cleanPath, 'public/'));
        }

        return asset('storage/' . $cleanPath);
    }

    public function isExternalFoto(): bool
    {
        return !empty($this->foto)
            && Str::startsWith(trim($this->foto), ['http://', 'https://']);
    }
}