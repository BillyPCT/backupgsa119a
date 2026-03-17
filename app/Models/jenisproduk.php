<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class JenisProduk extends Model
{
    use HasFactory;

    protected $table = 'jenis_produk';

    protected $fillable = [
        'kategori_id',
        'nama_jenis',
        'slug',
        'deskripsi',
        'aktif',
    ];

    protected $casts = [
        'aktif' => 'boolean',
    ];

    protected static function boot()
    {
        parent::boot();

        static::creating(function ($model) {
            if (empty($model->slug)) {
                $model->slug = Str::slug($model->nama_jenis);
            }
        });
    }

    // Relasi ke KategoriProduk (belongs to)
    public function kategori()
    {
        return $this->belongsTo(KategoriProduk::class, 'kategori_id');
    }

    // Relasi ke Produk
    public function produk()
    {
        return $this->hasMany(Produk::class, 'jenis_id');
    }

    // Scope: hanya jenis aktif
    public function scopeAktif($query)
    {
        return $query->where('aktif', true);
    }
}