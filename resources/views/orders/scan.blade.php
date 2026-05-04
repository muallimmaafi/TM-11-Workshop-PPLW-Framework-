@extends('layouts.master')

@section('content')

<div class="card">
<div class="card-body">

<h4 class="card-title mb-4">Scan QR Code Pesanan</h4>

<div class="row">

<div class="col-md-6">

<div id="reader" style="width:100%"></div>

<audio id="beep" preload="auto" src="/sound/emircanalp-beep-125033.mp3"></audio>

<button onclick="scanLagi()" class="btn btn-primary mt-3">
Scan Lagi
</button>

</div>

<div class="col-md-6">

<h5>Detail Pesanan</h5>

<table class="table table-bordered mt-3">

<tr>
<th width="150">ID Pesanan</th>
<td id="order_id">-</td>
</tr>

<tr>
<th>Customer</th>
<td id="customer_name">-</td>
</tr>

<tr>
<th>Total</th>
<td id="total_price">-</td>
</tr>

<tr>
<th>Status</th>
<td id="status">-</td>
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

let scanner;

function startScanner(){

    scanner = new Html5QrcodeScanner(
        "reader",
        {
            fps: 10,
            qrbox: 250
        }
    );

    scanner.render(onScanSuccess);

}

function onScanSuccess(decodedText){

    // bunyi beep
    let beep = document.getElementById("beep");
    beep.currentTime = 0;
    beep.play();

    // stop scanner
    scanner.clear();

    // ambil data pesanan
    fetch("/orders/get/" + decodedText)
    .then(response => response.json())
    .then(data => {

        if(data){

            document.getElementById("order_id").innerText = data.id;
            document.getElementById("customer_name").innerText = data.customer_name;
            document.getElementById("total_price").innerText =
                "Rp " + Number(data.total_price).toLocaleString();
            document.getElementById("status").innerText = data.status;

        }else{

            alert("Pesanan tidak ditemukan");

        }

    });

}

function scanLagi(){

    document.getElementById("order_id").innerText = "-";
    document.getElementById("customer_name").innerText = "-";
    document.getElementById("total_price").innerText = "-";
    document.getElementById("status").innerText = "-";

    startScanner();

}

document.addEventListener("DOMContentLoaded", function(){

    startScanner();

});

</script>

@endpush