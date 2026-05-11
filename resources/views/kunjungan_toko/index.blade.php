@extends('layouts.master')

@section('content')

<div class="card">
    <div class="card-body text-center">

        <h4 class="card-title">Kunjungan Toko</h4>

        <p>Scan / Input Barcode Toko</p>

        <input type="text" id="barcode" class="form-control mb-3" placeholder="Scan barcode toko">

        <div id="reader" style="width:300px; margin:auto;"></div>

        <br>

        <button class="btn btn-primary mb-4" onclick="getToko()">Cari Toko</button>

        <div id="dataToko" class="mb-4"></div>

        <hr>

        <h5>Lokasi Sales</h5>

        <input type="text" id="latSales" class="form-control mb-2" placeholder="Latitude">

        <input type="text" id="lngSales" class="form-control mb-2" placeholder="Longitude">

        <input type="text" id="accSales" class="form-control mb-2" placeholder="Accuracy">

        <button class="btn btn-success mb-3" onclick="ambilLokasi()">Ambil Lokasi</button>

        <br>

        <button class="btn btn-warning" onclick="cekJarak()">Cek Kunjungan</button>

        <div id="hasil" class="mt-4"></div>

    </div>
</div>

@endsection

@push('js-page')

<script src="https://unpkg.com/html5-qrcode"></script>

<script>

    function getToko() {

        let barcode = document.getElementById("barcode").value

        fetch("/get-toko/" + barcode)

            .then(res => res.json())

            .then(data => {

                if(!data){
                    document.getElementById("dataToko").innerHTML =
                    "<div class='alert alert-danger'>Toko tidak ditemukan</div>"
                    return
                }

                window.latToko = data.latitude
                window.lngToko = data.longitude
                window.accToko = data.accuracy

                document.getElementById("dataToko").innerHTML = `
<div class="alert alert-info">

<b>Nama Toko:</b> ${data.nama_toko} <br>
<b>Latitude:</b> ${data.latitude} <br>
<b>Longitude:</b> ${data.longitude} <br>
<b>Accuracy:</b> ${data.accuracy}

</div>
`

            })

    }

    function ambilLokasi() {

        navigator.geolocation.getCurrentPosition(function(pos) {

            document.getElementById("latSales").value = pos.coords.latitude
            document.getElementById("lngSales").value = pos.coords.longitude
            document.getElementById("accSales").value = pos.coords.accuracy

        })

    }

    function haversine(lat1, lon1, lat2, lon2) {

        const R = 6371000

        const dLat = (lat2 - lat1) * Math.PI / 180
        const dLon = (lon2 - lon1) * Math.PI / 180

        const a =
            Math.sin(dLat / 2) * Math.sin(dLat / 2) +
            Math.cos(lat1 * Math.PI / 180) *
            Math.cos(lat2 * Math.PI / 180) *
            Math.sin(dLon / 2) * Math.sin(dLon / 2)

        const c = 2 * Math.atan2(Math.sqrt(a), Math.sqrt(1 - a))

        return R * c

    }

    function cekJarak() {

        let latSales = document.getElementById("latSales").value
        let lngSales = document.getElementById("lngSales").value
        let accSales = document.getElementById("accSales").value

        let jarak = haversine(latToko, lngToko, latSales, lngSales)

        let threshold = 300

        let thresholdEfektif = threshold + Number(accToko) + Number(accSales)

        if (jarak <= thresholdEfektif) {

            document.getElementById("hasil").innerHTML =
                "<div class='alert alert-success'>Kunjungan DITERIMA</div>"

        } else {

            document.getElementById("hasil").innerHTML =
                "<div class='alert alert-danger'>Kunjungan DITOLAK</div>"

        }

    }

    function onScanSuccess(decodedText) {

        html5QrcodeScanner.clear()

        document.getElementById("barcode").value = decodedText

        getToko()

    }

    let html5QrcodeScanner = new Html5QrcodeScanner(
        "reader", {
            fps: 10,
            qrbox: 250
        }
    );

    html5QrcodeScanner.render(onScanSuccess);

</script>

@endpush