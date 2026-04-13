@extends('layouts.app')

@section('content')

<h2 class="mb-4">Denda Keterlambatan</h2>

<div class="card p-4 shadow-sm">

    <p>Barang: Kamera Canon</p>
    <p>Batas Pengembalian: 12 April 2026</p>

    <div class="mb-3">
        <label>Tanggal Kembali</label>
        <input type="date" id="kembali" class="form-control">
    </div>

    <hr>

    <h5>Terlambat: <span id="telat">0</span> hari</h5>
    <h5>Denda: Rp <span id="denda">0</span></h5>

</div>

<script>
const dendaPerHari = 50000;
const batas = new Date('2026-04-12');

document.getElementById('kembali').addEventListener('change', function(){
    let kembali = new Date(this.value);

    if(kembali > batas){
        let telat = (kembali - batas) / (1000 * 60 * 60 * 24);
        document.getElementById('telat').innerText = telat;
        document.getElementById('denda').innerText = telat * dendaPerHari;
    } else {
        document.getElementById('telat').innerText = 0;
        document.getElementById('denda').innerText = 0;
    }
});
</script>

@endsection