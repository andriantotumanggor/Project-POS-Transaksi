@extends('layouts.app')
@section('content_title', 'Detail Laporan Penerimaan Barang')
@section('content')
    <div class="card">
        <div class="p-3 d-flex justify-content-between border">
            <h4 class="h5">Detail Laporan Penerimaan Barang</h4>
            <div>
                <a href="{{ route('laporan.penerimaan-barang.laporan') }}" class="btn btn-secondary">Kembali</a>
            </div>
        </div>
        <div class="card-body">
            <div class="row">
                <div class="col-md-6">
                    <table class="table table-borderless">
                        <tr>
                            <td>Nomor Penerimaan</td>
                            <td>:</td>
                            <td>{{ $data->nomor_penerimaan }}</td>
                        </tr>
                        <tr>
                            <td>Distributor</td>
                            <td>:</td>
                            <td>{{ $data->distributor }}</td>
                        </tr>
                        <tr>
                            <td>Nomor Faktur</td>
                            <td>:</td>
                            <td>{{ $data->nomor_faktur }}</td>
                        </tr>
                        <tr>
                            <td>Petugas Penerima</td>
                            <td>:</td>
                            <td>{{ $data->petugas_penerima }}</td>
                        </tr>
                        <tr>
                            <td>Tanggal Penerimaan</td>
                            <td>:</td>
                            <td>{{ $data->tanggal_penerimaan }}</td>
                        </tr>
                    </table>
                </div>
            </div>
            <div class="row mt-3">
                <h5>Detail Item Penerimaan</h5>
                <table class="table table-bordered">
                    <thead>
                        <tr>
                            <th class="text-center" style="width:20px">No</th>
                            <th>Nama Produk</th>
                            <th>Qty</th>
                            <th>Harga</th>
                            <th>Sub Total</th>
                        </tr>
                    </thead>
                    <tbody>
                    @foreach ($data->items as $item)
                        <tr>
                            <td class="text-center">{{ $loop->iteration }}</td>
                            <td>{{ $item->nama_product }}</td>
                            <td>{{ $item->qty }} <small>pcs</small></td>
                            <td>Rp. {{ number_format($item->harga_total) }}</td>
                            <td>Rp. {{ number_format($item->sub_total) }}</td>
                        </tr>
                    @endforeach
                    <tr>
                        <td colspan="4" class="text-bold  text-right">Total Pembelian</td>
                        <td class="text-bold">Rp. {{ number_format($data->total) }}</td>
                    </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection
