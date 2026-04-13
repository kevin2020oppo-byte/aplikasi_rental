@extends('layouts.app')

@section('content')

<h2 class="mb-4">Riwayat Penyewaan</h2>

<div class="card p-4 shadow-sm">

    <!-- SEARCH -->
    <div class="mb-3">
        <input type="text" class="form-control" placeholder="Cari riwayat...">
    </div>

    <!-- TABLE -->
    <table class="table table-bordered">
        <thead class="table-light">
            <tr>
                <th>Barang</th>
                <th>Tanggal</th>
                <th>Total</th>
                <th>Status</th>
                <th>Aksi</th>
            </tr>
        </thead>

        <tbody>
            <tr>
                <td>Kamera Canon</td>
                <td>10 - 12 April 2026</td>
                <td>Rp 300.000</td>
                <td><span class="badge bg-success">Selesai</span></td>
                <td><a href="/detail-biaya" class="btn btn-primary btn-sm">Detail</a></td>
            </tr>

            <tr>
                <td>Tenda Camping</td>
                <td>15 - 17 April 2026</td>
                <td>Rp 240.000</td>
                <td><span class="badge bg-warning">Disewa</span></td>
                <td><a href="/detail-biaya" class="btn btn-primary btn-sm">Detail</a></td>
            </tr>

            <tr>
                <td>Carrier Backpack</td>
                <td>1 - 3 April 2026</td>
                <td>Rp 180.000</td>
                <td><span class="badge bg-danger">Terlambat</span></td>
                <td><a href="/detail-biaya" class="btn btn-primary btn-sm">Detail</a></td>
            </tr>
        </tbody>

    </table>

</div>

@endsection