<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class kategoriproduk extends Model
{
    use HasFactory;

    protected $table = 'kategori_produk';

    protected $fillable = [
        'nama_kategori',
        'slug',
        'deskripsi',
        'icon',
        'aktif',
    ];

    protected $casts = [
        'aktif' => 'boolean',
    ];

    // Auto-generate slug saat membuat data
    protected static function boot()
    {
        parent::boot();

        static::creating(function ($model) {
            if (empty($model->slug)) {
                $model->slug = Str::slug($model->nama_kategori);
            }
        });
    }

    // Relasi ke JenisProduk
    public function jenisProduk()
    {
        return $this->hasMany(JenisProduk::class, 'kategori_id');
    }

    // Relasi ke Produk (melalui jenis)
    public function produk()
    {
        return $this->hasMany(Produk::class, 'kategori_id');
    }

    // Scope: hanya kategori aktif
    public function scopeAktif($query)
    {
        return $query->where('aktif', true);
    }

    // Hitung total produk dalam kategori ini
    public function getTotalProdukAttribute()
    {
        return $this->produk()->count();
    }
}