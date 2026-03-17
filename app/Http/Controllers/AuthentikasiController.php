<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Produk;
use App\Models\KategoriProduk;
use App\Models\ProdukMasuk;
use App\Models\ProdukKeluar;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Session;

class AuthentikasiController extends Controller
{

    public function showLogin()
    {
        return view('login');
    }

    public function showRegister()
    {
        return view('register');
    }

    public function register(Request $request)
    {

        $request->validate([
            'name' => 'required',
            'email' => 'required|email|unique:users',
            'password' => 'required|min:4'
        ]);

        User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password)
        ]);

        return redirect('/login');
    }

    public function login(Request $request)
    {

        $user = User::where('name', $request->name)->first();

        if($user && Hash::check($request->password,$user->password))
        {
            Session::put('user',$user->name);
            return redirect('/dashboard');
        }

        return back()->with('error','Login gagal');
    }

    public function dashboard(Request $request)
    {
        // ✅ Cek session DULU sebelum apapun
        if (!Session::get('user')) {
            return redirect('/login');
        }

        // Query produk dengan filter
        $query = Produk::with('kategori', 'jenis');

        if ($request->search) {
            $query->where(function ($q) use ($request) {
                $q->where('nama_produk', 'like', '%' . $request->search . '%')
                  ->orWhere('kode_produk', 'like', '%' . $request->search . '%');
            });
        }

        if ($request->kategori_id) {
            $query->where('kategori_id', $request->kategori_id);
        }

        if ($request->status) {
            $query->where('status', $request->status);
        }

        $data     = $query->latest()->paginate(12);
        $kategori = KategoriProduk::all();

        // ✅ KPI — query beneran
        $totalProduk = Produk::count();
        $produkAktif = Produk::where('status', 'aktif')->count();
        $stokMenipis = Produk::whereColumn('stok', '<=', 'stok_minimum')->count();

        $produkMenipis = Produk::with('kategori')
                            ->whereColumn('stok', '<=', 'stok_minimum')
                            ->get();

        // ✅ Total masuk bulan ini
        $totalQtyMasuk   = ProdukMasuk::whereMonth('tanggal_masuk', now()->month)
                                       ->whereYear('tanggal_masuk', now()->year)
                                       ->sum('jumlah');

        $totalNilaiMasuk = ProdukMasuk::whereMonth('tanggal_masuk', now()->month)
                                       ->whereYear('tanggal_masuk', now()->year)
                                       ->sum(DB::raw('jumlah * harga_beli'));

        // ✅ Total keluar bulan ini
        $totalQtyKeluar   = ProdukKeluar::whereMonth('tanggal_keluar', now()->month)
                                         ->whereYear('tanggal_keluar', now()->year)
                                         ->sum('jumlah');

        $totalNilaiKeluar = ProdukKeluar::whereMonth('tanggal_keluar', now()->month)
                                         ->whereYear('tanggal_keluar', now()->year)
                                         ->sum(DB::raw('jumlah * harga_jual'));

        // ✅ Estimasi profit = nilai keluar - nilai beli (dari masuk)
        $totalNilaiBeli  = ProdukMasuk::whereMonth('tanggal_masuk', now()->month)
                                       ->whereYear('tanggal_masuk', now()->year)
                                       ->sum(DB::raw('jumlah * harga_beli'));
        $estimasiProfit  = $totalNilaiKeluar - $totalNilaiBeli;

        // ✅ Chart data 14 hari terakhir
        $chartLabels = [];
        $chartMasuk  = [];
        $chartKeluar = [];

        for ($i = 13; $i >= 0; $i--) {
            $tgl = now()->subDays($i)->format('Y-m-d');
            $chartLabels[]  = now()->subDays($i)->format('d/m');
            $chartMasuk[]   = ProdukMasuk::whereDate('tanggal_masuk', $tgl)->sum('jumlah');
            $chartKeluar[]  = ProdukKeluar::whereDate('tanggal_keluar', $tgl)->sum('jumlah');
        }

        // ✅ Chart kategori
        $kategoriData        = KategoriProduk::withCount('produk')->get();
        $kategoriChartLabels = $kategoriData->pluck('nama_kategori')->toArray();
        $kategoriChartData   = $kategoriData->pluck('produk_count')->toArray();

        // ✅ Ringkasan produk
        $ringkasanProduk = Produk::with([
            'kategori',
            'produkMasuk'  => fn($q) => $q->whereMonth('tanggal_masuk',  now()->month),
            'produkKeluar' => fn($q) => $q->whereMonth('tanggal_keluar', now()->month),
        ])->latest()->get();

        return view('dashboard', compact(
            'data',
            'kategori',
            'stokMenipis',
            'totalProduk',
            'produkAktif',
            'totalQtyMasuk',
            'totalNilaiMasuk',
            'totalQtyKeluar',
            'totalNilaiKeluar',
            'estimasiProfit',
            'produkMenipis',
            'ringkasanProduk',
            'chartLabels',
            'chartMasuk',
            'chartKeluar',
            'kategoriChartLabels',
            'kategoriChartData'
        ));
    }

    public function logout()
    {
        Session::forget('user');
        return redirect('/login');
    }
}