<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class ProdukMasuk extends Model
{
    use HasFactory;

    protected $table = 'produk_masuk';

    protected $fillable = [
        'no_transaksi',
        'produk_id',
        'jumlah',
        'harga_beli',
        'supplier',
        'tanggal_masuk',
        'keterangan',
        'user_id',
    ];

    protected $casts = [
        'tanggal_masuk' => 'date',
        'harga_beli'    => 'decimal:2',
        'jumlah'        => 'integer',
    ];

    protected static function boot()
    {
        parent::boot();

        static::creating(function ($model) {
            if (empty($model->no_transaksi)) {
                $model->no_transaksi = 'MSK-' . date('Ymd') . '-' . strtoupper(Str::random(5));
            }
        });

        // Setelah simpan, tambah stok produk
        static::created(function ($model) {
            $model->produk->tambahStok($model->jumlah);
        });
    }

    public function produk()
    {
        return $this->belongsTo(Produk::class, 'produk_id');
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function getTotalHargaFormatAttribute()
    {
        return 'Rp ' . number_format($this->jumlah * $this->harga_beli, 0, ',', '.');
    }
}