<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Str;

class Produk extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'produk';

    protected $fillable = [
        'kategori_id',
        'jenis_id',
        'kode_produk',
        'nama_produk',
        'slug',
        'deskripsi',
        'harga_beli',
        'harga_jual',
        'stok',
        'stok_minimum',
        'satuan',
        'foto',
        'status',
    ];

    protected $casts = [
        'harga_beli'  => 'decimal:2',
        'harga_jual'  => 'decimal:2',
        'stok'        => 'integer',
        'stok_minimum'=> 'integer',
    ];

    protected static function boot()
    {
        parent::boot();

        static::creating(function ($model) {
            if (empty($model->slug)) {
                $model->slug = Str::slug($model->nama_produk) . '-' . Str::random(5);
            }
            if (empty($model->kode_produk)) {
                $model->kode_produk = 'PRD-' . strtoupper(Str::random(8));
            }
        });
    }

    // Relasi ke KategoriProduk
    public function kategori()
    {
        return $this->belongsTo(KategoriProduk::class, 'kategori_id');
    }

    // Relasi ke JenisProduk
    public function jenis()
    {
        return $this->belongsTo(JenisProduk::class, 'jenis_id');
    }

    // Relasi ke ProdukMasuk
    public function produkMasuk()
    {
        return $this->hasMany(ProdukMasuk::class, 'produk_id');
    }

    // Relasi ke ProdukKeluar
    public function produkKeluar()
    {
        return $this->hasMany(ProdukKeluar::class, 'produk_id');
    }

    // Scope: stok menipis
    public function scopeStokMinimum($query)
    {
        return $query->whereColumn('stok', '<=', 'stok_minimum');
    }

    // Scope: berdasarkan status
    public function scopeAktif($query)
    {
        return $query->where('status', 'aktif');
    }

    // Accessor: harga jual formatted
    public function getHargaJualFormatAttribute()
    {
        return 'Rp ' . number_format($this->harga_jual, 0, ',', '.');
    }

    // Accessor: harga beli formatted
    public function getHargaBeliFormatAttribute()
    {
        return 'Rp ' . number_format($this->harga_beli, 0, ',', '.');
    }

    // Accessor: profit margin
    public function getProfitAttribute()
    {
        return $this->harga_jual - $this->harga_beli;
    }

    // Accessor: apakah stok menipis
    public function getStokMenipisAttribute()
    {
        return $this->stok <= $this->stok_minimum;
    }

    // Update stok setelah ada barang masuk
    public function tambahStok(int $jumlah): void
    {
        $this->increment('stok', $jumlah);
        $this->updateStatusStok();
    }

    // Update stok setelah ada barang keluar
    public function kurangiStok(int $jumlah): void
    {
        $this->decrement('stok', $jumlah);
        $this->updateStatusStok();
    }

    // Update status berdasarkan stok
    private function updateStatusStok(): void
    {
        if ($this->stok <= 0) {
            $this->update(['status' => 'habis']);
        } elseif ($this->status === 'habis' && $this->stok > 0) {
            $this->update(['status' => 'aktif']);
        }
    }
}