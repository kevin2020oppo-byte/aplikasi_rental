@extends('layouts.app')

@section('content')

<h2 class="mb-4">Booking Barang</h2>

<div class="card p-4 shadow-sm">

    <h4>Kamera Canon</h4>
    <p>Harga: Rp 100.000 / hari</p>

    <div class="row">
        <div class="col-md-4">
            <label>Tanggal Mulai</label>
            <input type="date" id="start" class="form-control">
        </div>

        <div class="col-md-4">
            <label>Tanggal Selesai</label>
            <input type="date" id="end" class="form-control">
        </div>
    </div>

    <hr>

    <h5>Durasi: <span id="durasi">0</span> hari</h5>
    <h5>Total Biaya: Rp <span id="total">0</span></h5>

    <button class="btn btn-success mt-3">Booking Sekarang</button>

</div>

<script>
const harga = 100000;

document.getElementById('start').addEventListener('change', hitung);
document.getElementById('end').addEventListener('change', hitung);

function hitung(){
    let start = new Date(document.getElementById('start').value);
    let end = new Date(document.getElementById('end').value);

    if(start && end && end > start){
        let selisih = (end - start) / (1000 * 60 * 60 * 24);
        document.getElementById('durasi').innerText = selisih;
        document.getElementById('total').innerText = selisih * harga;
    }
}
</script>

@endsection