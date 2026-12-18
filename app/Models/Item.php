<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Item extends Model
{
    use HasFactory;

    protected $fillable = [
        'kode_barang',
        'nama_barang',
        'category_id',
        'stok',
        'stok_minimum',
        'satuan',
        'harga',
        'kondisi',
        'lokasi',
        'gambar',
        'deskripsi',
        'user_id',
    ];

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // Status stok: Tersedia / Menipis / Habis
    public function getStatusStokAttribute(): string
    {
        if ($this->stok <= 0) {
            return 'Habis';
        }
        if ($this->stok <= $this->stok_minimum) {
            return 'Menipis';
        }
        return 'Tersedia';
    }

    public function getStatusColorAttribute(): string
    {
        return match ($this->status_stok) {
            'Habis' => 'red',
            'Menipis' => 'amber',
            default => 'green',
        };
    }

    public function scopeTersedia($query)
    {
        return $query->whereColumn('stok', '>', 'stok_minimum');
    }

    public function scopeMenipis($query)
    {
        return $query->where('stok', '>', 0)->whereColumn('stok', '<=', 'stok_minimum');
    }

    public function scopeHabis($query)
    {
        return $query->where('stok', '<=', 0);
    }
}