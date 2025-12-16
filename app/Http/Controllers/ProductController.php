<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function index()
    {
        $products = Product::all();
        confirmDelete('Hapus Data?', 'Apakah anda yakin ingin menghapus data ini?');
        return view('product.index', compact('products'));
    }
    public function store(Request $request)
    {
        // dd(Product::nomorSku());
        $id = $request->id;
        $request->validate([
            'nama_product'      => 'required|unique:products,nama_product,' . $id,
            'harga_jual'        => 'required|numeric|min:0',
            'harga_beli_pokok'  => 'required|numeric|min:0',
            'kategori_id'       => 'required|exists:kategoris,id',
            'stok'              => 'required|integer|min:0',
            'stok_minimal'      => 'required|integer|min:0',
        ], [
            'nama_product.required'     => 'Nama product wajib diisi.',
            'nama_product.unique'       => 'Nama product sudah digunakan.',
            'harga_jual.required'       => 'Harga jual wajib diisi.',
            'harga_jual.numeric'        => 'Harga jual harus berupa angka.',
            'harga_jual.min'            => 'Harga jual minimal 0.',
            'harga_beli_pokok.required' => 'Harga beli pokok wajib diisi.',
            'harga_beli_pokok.numeric'  => 'Harga beli pokok harus berupa angka.',
            'harga_beli_pokok.min'      => 'Harga beli pokok minimal 0.',
            'kategori_id.required'      => 'Kategori wajib dipilih.',
            'kategori_id.exists'        => 'Kategori tidak valid.',
            'stok.required'             => 'Stok wajib diisi.',
            'stok.integer'              => 'Stok harus berupa angka bulat.',
            'stok.min'                  => 'Stok minimal 0.',
            'stok_minimal.required'     => 'Stok minimal wajib diisi.',
            'stok_minimal.integer'      => 'Stok minimal harus berupa angka bulat.',
            'stok_minimal.min'          => 'Stok minimal minimal 0.',
            'is_active.required'        => 'Status aktif wajib dipilih.',

        ]);

        $newRequest = [
            // 'sku'               => Product::nomorSku(),
            'id'                => $id,
            'nama_product'      => $request->nama_product,
            'harga_jual'        => $request->harga_jual,
            'harga_beli_pokok'  => $request->harga_beli_pokok,
            'kategori_id'       => $request->kategori_id,
            'stok'              => $request->stok,
            'stok_minimal'      => $request->stok_minimal,
            'is_active'         => $request->is_active ? true : false,
        ];
        if (!$id) {
            $newRequest['sku'] = Product::nomorSku();
        }
        Product::updateOrCreate(
            ["id" => $id],
            $newRequest
        );
        toast()->success('Data Berhasil Disimpan');
        return redirect()->route('master-data.product.index')->with('success', 'Product saved successfully.');
    }

    public function destroy($id)
    {
        $product = Product::findOrFail($id);
        $product->delete();
        toast()->success('Data Berhasil Dihapus');
        return redirect()->route('master-data.product.index')->with('success', 'Product deleted successfully.');
    }
    public function getData()
    {
        $search = request()->get('search');
        $query = Product::query();
        $product = $query->where('nama_product', 'like', '%' . $search . '%')->get();
        return response()->json($product);
    }
    public function cekStok()
    {
        $id = request()->get('id');
        $stok = Product::find($id)->stok;
        return response()->json($stok);
    }
    public function cekHarga()
    {
        $id = request()->query('id');
        $harga = Product::find($id)->harga_jual;
        return response()->json($harga);
    }
}
