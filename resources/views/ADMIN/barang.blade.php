@extends('layouts.app')

@section('content')

<h2 class="mb-4">Kelola Barang</h2>

<div class="card p-4 shadow-sm">

    <!-- FORM TAMBAH -->
    <h5>Tambah Barang</h5>

    <input type="text" class="form-control mb-2" placeholder="Nama Barang">
    <input type="number" class="form-control mb-2" placeholder="Harga">
    <input type="number" class="form-control mb-3" placeholder="Stok">

    <button class="btn btn-success mb-4">Tambah</button>

    <!-- TABEL -->
    <table class="table table-bordered">
        <thead>
            <tr>
                <th>Nama</th>
                <th>Harga</th>
                <th>Stok</th>
                <th>Aksi</th>
            </tr>
        </thead>

        <tbody>
            <tr>
                <td>Kamera Canon</td>
                <td>100000</td>
                <td>5</td>
                <td>
                    <button class="btn btn-warning btn-sm">Edit</button>
                    <button class="btn btn-danger btn-sm">Hapus</button>
                </td>
            </tr>
        </tbody>
    </table>

</div>

@endsection