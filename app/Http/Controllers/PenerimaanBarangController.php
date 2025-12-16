<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;
use App\Models\PenerimaanBarang;
use App\Models\ItemPenerimaanBarang;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;

class PenerimaanBarangController extends Controller
{
    public function index()
    {
        return view('penerimaan-barang.index');
    }

    public function store(Request $request)
    {
        //dd($request->all());
        $request->validate([
            'distributor'   => 'required',
            'nomor_faktur'  => 'required',
            'product'       => 'required',
        ],[
            'distributor.required'  => 'Distributor harus diisi',
            'nomor_faktur.required' => 'Nomor Faktur harus diisi',
            'product.required'       => 'Produk harus diisi',
        ]);

        $newData = PenerimaanBarang::create([
            'nomor_penerimaan'  => PenerimaanBarang::nomorPenerimaan(),
            'distributor'       => $request->distributor,
            'nomor_faktur'      => $request->nomor_faktur,
            'petugas_penerima'  => Auth::user()->name,
        ]);
        $product = $request->product;
        foreach($product as $item){
            ItemPenerimaanBarang::create([
                'nomor_penerimaan'  => $newData->nomor_penerimaan,
                'nama_product'      => $item['nama_product'],
                'qty'               => $item['qty'],
                'harga_total'       => $item['harga_total'],
                'sub_total'         => $item['sub_total'],
            ]);
            Product::where('nama_product',$item['nama_product'])->increment('stok',$item['qty']);
        }
        toast()->success('Data berhasil ditambahkan');
        return redirect()->route('penerimaan-barang.index');
    }
    public function laporan()
    {
        $penerimaanBarang = PenerimaanBarang::orderBy('created_at', 'desc')->get()->map(function ($item) {
            $item->tanggal_penerimaan = Carbon::parse($item->create_at)->locale('id')->translatedFormat('l, d F Y');
            return $item;
        });
        return view('laporan.penerimaan-barang.laporan', compact('penerimaanBarang'));
    }
    public function detailLaporan(String $nomorPenerimaan){
        $data = PenerimaanBarang::with('items')->where('nomor_penerimaan', $nomorPenerimaan)->first();
        $data->tanggal_penerimaan = Carbon::parse($data->created_at)->locale('id')->translatedFormat('l, d F Y');
        $data->total = $data->items->sum('sub_total');
        return view('laporan.penerimaan-barang.detail', compact('data'));
    }
}
