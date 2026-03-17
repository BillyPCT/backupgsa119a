<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class ProdukKeluar extends Model
{
    use HasFactory;

    protected $table = 'produk_keluar';

    protected $fillable = [
        'no_transaksi',
        'produk_id',
        'jumlah',
        'harga_jual',
        'tipe_keluar',
        'tanggal_keluar',
        'keterangan',
        'user_id',
    ];

    protected $casts = [
        'tanggal_keluar' => 'date',
        'harga_jual'     => 'decimal:2',
        'jumlah'         => 'integer',
    ];

    protected static function boot()
    {
        parent::boot();

        static::creating(function ($model) {
            if (empty($model->no_transaksi)) {
                $model->no_transaksi = 'KLR-' . date('Ymd') . '-' . strtoupper(Str::random(5));
            }
        });

        // Setelah simpan, kurangi stok produk
        static::created(function ($model) {
            $model->produk->kurangiStok($model->jumlah);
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
        return 'Rp ' . number_format($this->jumlah * $this->harga_jual, 0, ',', '.');
    }

    public function getTipeLabelAttribute()
    {
        return match($this->tipe_keluar) {
            'penjualan' => '<span class="badge badge-success">Penjualan</span>',
            'retur'     => '<span class="badge badge-warning">Retur</span>',
            'rusak'     => '<span class="badge badge-danger">Rusak</span>',
            default     => '<span class="badge badge-secondary">Lainnya</span>',
        };
    }
}