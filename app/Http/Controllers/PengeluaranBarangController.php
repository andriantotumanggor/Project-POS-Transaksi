<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\PengeluaranBarang;
use App\Http\Controllers\Controller;
use App\Models\itemPengeluaranBarang;
use App\Models\Product;
use Carbon\Carbon;

class PengeluaranBarangController extends Controller
{
    public function index()
    {
        return view('pengeluaran-barang.index');
    }
    public function store(Request $request)
    {
        // dd($request->all());
        if (empty($request->product)) {
            toast()->error('Tidak ada produk yang dipilih');
            return redirect()->back();
        }

        $request->validate([
            'product'   => 'required|array|min:1',
            'bayar'     => 'required|numeric|min:1',
        ], [
            'product.required'  => 'Produk harus dipilih',
            'bayar.required'    => 'Jumlah Bayar harus diisi',
            'bayar.numeric'     => 'Bayar minimal 1',
        ]);

        $product = collect($request->product);
        $bayar = $request->bayar;
        $total = $product->sum('sub_total');
        $kembalian = intval($bayar) - intval($total);

        if ($bayar < $total) {
            toast()->error('Pembayaran Kurang');
            return redirect()->back()->withInput([
                'product'   => $product,
                'bayar'     => $bayar,
                'total'     => $total,
                'kembalian' => $kembalian,
            ]);
        }

        $data = PengeluaranBarang::create([
            'nomor_pengeluaran' => PengeluaranBarang::nomorPengeluaran(),
            'nama_petugas'      => Auth::user()->name,
            'total_harga'       => $total,
            'bayar'             => $bayar,
            'kembalian'         => $kembalian,
        ]);
        foreach ($product as $item) {
            itemPengeluaranBarang::create([
                'nomor_pengeluaran' => $data->nomor_pengeluaran,
                'nama_product'      => $item['nama_product'],
                'qty'               => $item['qty'],
                'harga'             => $item['harga_jual'],
                'sub_total'         => $item['sub_total'],
            ]);
            Product::where('id', $item['product_id'])->decrement('stok', $item['qty']);
        }
        toast()->success('Transaksi Tersimpan');
        return redirect()->route('pengeluaran-barang.index');

        // dd($bayar, $total, $kembalian);
    }
    public function laporan()
    {
        $data = PengeluaranBarang::orderBy('created_at', 'desc')->get()->map(function ($item) {
            $item->tanggal_transaksi = Carbon::parse($item->created_at)->locale('id')->translatedFormat('l,d F Y');
            return $item;
        });
        return view('pengeluaran-barang.laporan', compact('data'));
    }
    public function detailLaporan(String $nomorPengeluaran) 
    {
        $data = PengeluaranBarang::with('items')->where('nomor_pengeluaran', $nomorPengeluaran)->first();
        $data->total_harga = $data->items->sum('sub_total');
        $data->tanggal_transaksi = Carbon::parse($data->created_at)->locale('id')->translatedFormat('l,d F Y');
        return view('pengeluaran-barang.detail', compact('data'));
    }
}
