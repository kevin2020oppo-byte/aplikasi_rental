@extends('layouts.app')

@section('content')

<h2 class="mb-4">Daftar Barang</h2>

<!-- SEARCH & FILTER -->
<div class="row mb-4">
    <div class="col-md-6">
        <input type="text" class="form-control" placeholder="Cari barang...">
    </div>

    <div class="col-md-4">
        <select class="form-control">
            <option>Semua Kategori</option>
            <option>Kamera</option>
            <option>Camping</option>
        </select>
    </div>
</div>

<!-- PRODUK LIST -->
<div class="row">

    <!-- CARD 1 -->
    <div class="col-md-4 mb-4">
        <div class="card shadow-sm">
            <img src="https://images.unsplash.com/photo-1519183071298-a2962be96b08" class="card-img-top">

            <div class="card-body">
                <h5>Kamera Canon</h5>
                <p>Rp 100.000 / hari</p>

                <a href="/booking" class="btn btn-success">Sewa</a>
            </div>
        </div>
    </div>

    <!-- CARD 2 -->
    <div class="col-md-4 mb-4">
        <div class="card shadow-sm">
            <img src="https://images.unsplash.com/photo-1500530855697-b586d89ba3ee" class="card-img-top">

            <div class="card-body">
                <h5>Tenda Camping</h5>
                <p>Rp 80.000 / hari</p>

                <a href="/booking" class="btn btn-success">Sewa</a>
            </div>
        </div>
    </div>

    <!-- CARD 3 -->
    <div class="col-md-4 mb-4">
        <div class="card shadow-sm">
            <img src="https://images.unsplash.com/photo-1526178613608-3bca0f0b0b19" class="card-img-top">

            <div class="card-body">
                <h5>Carrier Backpack</h5>
                <p>Rp 60.000 / hari</p>

                <a href="/booking" class="btn btn-success">Sewa</a>
            </div>
        </div>
    </div>

</div>

@endsection