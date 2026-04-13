@extends('layouts.master')

@section('content')

<div class="card">
    <div class="card-body">

        <h4 class="card-title mb-3">Scan QR Menu</h4>

        <div id="reader" style="width:400px"></div>

        <div class="mt-3">
            <p>Hasil Scan:</p>
            <input type="text" id="result" class="form-control" readonly>
        </div>

    </div>
</div>

@endsection


@section('scripts')

<script src="https://unpkg.com/html5-qrcode"></script>

<script>

function onScanSuccess(decodedText, decodedResult) {

    document.getElementById('result').value = decodedText;

    // jika QR berisi URL maka langsung buka
    window.location.href = decodedText;

}

function onScanError(errorMessage) {
}

let html5QrcodeScanner = new Html5QrcodeScanner(
"reader",
{ fps: 10, qrbox: 250 }
);

html5QrcodeScanner.render(onScanSuccess);

</script>

@endsection