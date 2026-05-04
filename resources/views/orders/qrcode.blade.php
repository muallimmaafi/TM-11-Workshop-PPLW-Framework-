@extends('layouts.master')

@section('content')

<div class="card">
<div class="card-body text-center">

<h4 class="card-title">QR Code Pesanan</h4>

<p>Tunjukkan QR Code ini ke Vendor</p>

<div id="qrcode" class="mt-4"></div>

</div>
</div>

@endsection

@push('js-page')

<script src="https://cdnjs.cloudflare.com/ajax/libs/qrcodejs/1.0.0/qrcode.min.js"></script>

<script>

let idpesanan = "{{ $order->id }}";

new QRCode(document.getElementById("qrcode"), {
    text: idpesanan,
    width: 200,
    height: 200
});

</script>

@endpush