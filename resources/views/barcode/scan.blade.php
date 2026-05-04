@extends('layouts.master')

@section('content')

<div class="card">
<div class="card-body">

<h4 class="card-title mb-4">Scan Barcode Barang</h4>

<div class="row">

<div class="col-md-6">

<div id="reader" style="width:100%"></div>

<audio id="beep" preload="auto" src="/sound/emircanalp-beep-125033.mp3"></audio>

<button onclick="scanLagi()" class="btn btn-primary mt-3">
Scan Lagi
</button>

</div>

<div class="col-md-6">

<h5>Data Barang</h5>

<table class="table table-bordered mt-3">

<tr>
<th width="150">ID Barang</th>
<td id="idbarang">-</td>
</tr>

<tr>
<th>Nama Barang</th>
<td id="namabarang">-</td>
</tr>

<tr>
<th>Harga</th>
<td id="harga">-</td>
</tr>

</table>

</div>

</div>

</div>
</div>

@endsection


@push('js-page')

<script src="https://unpkg.com/html5-qrcode"></script>

<script>

let html5QrcodeScanner;

function startScanner(){

    html5QrcodeScanner = new Html5QrcodeScanner(
        "reader",
        {
            fps: 10,
            qrbox: 250
        }
    );

    html5QrcodeScanner.render(onScanSuccess);

}

function onScanSuccess(decodedText){

    // bunyi beep
    let beep = document.getElementById("beep");
    beep.currentTime = 0;
    beep.play();

    // stop scanner
    html5QrcodeScanner.clear();

    // ambil data barang
    fetch("/barang/get/" + decodedText)
    .then(response => response.json())
    .then(data => {

        if(data){

            document.getElementById("idbarang").innerText = data.id_barang;
            document.getElementById("namabarang").innerText = data.nama_barang;
            document.getElementById("harga").innerText =
                "Rp " + Number(data.harga).toLocaleString();

        }else{

            alert("Barang tidak ditemukan");

        }

    });

}

function scanLagi(){

    document.getElementById("idbarang").innerText = "-";
    document.getElementById("namabarang").innerText = "-";
    document.getElementById("harga").innerText = "-";

    startScanner();

}

document.addEventListener("DOMContentLoaded", function(){

    startScanner();

});

</script>

@endpush