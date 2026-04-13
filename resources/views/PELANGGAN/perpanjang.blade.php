@extends('layouts.app')

@section('content')

<h2 class="mb-4">Perpanjang Sewa</h2>

<div class="card p-4 shadow-sm">

    <h4>Kamera Canon</h4>

    <p>Batas Sewa: 12 April 2026</p>
    <p>Harga / hari: Rp 100.000</p>

    <div class="mb-3">
        <label>Tambah Hari</label>
        <input type="number" id="hari" class="form-control" placeholder="Masukkan jumlah hari">
    </div>

    <hr>

    <h5>Biaya Tambahan: Rp <span id="biaya">0</span></h5>
    <h5>Total Baru: Rp <span id="total">300000</span></h5>

    <button class="btn btn-success mt-3">Perpanjang</button>

</div>

<script>
const harga = 100000;
let totalAwal = 300000;

document.getElementById('hari').addEventListener('input', function(){
    let hari = this.value;

    let tambahan = hari * harga;

    document.getElementById('biaya').innerText = tambahan;
    document.getElementById('total').innerText = totalAwal + tambahan;
});
</script>

@endsection