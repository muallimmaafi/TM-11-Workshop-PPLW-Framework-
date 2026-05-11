@extends('layouts.master')

@section('content')

<div class="card">
    <div class="card-body">

        <h4 class="card-title mb-4">Tambah Toko</h4>

        <form action="{{ route('toko.store') }}" method="POST">

            @csrf

            <div class="mb-3">
                <label class="form-label">Barcode</label>
                <input type="text" name="barcode" class="form-control" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Nama Toko</label>
                <input type="text" name="nama_toko" class="form-control" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Latitude</label>
                <input type="text" id="latitude" name="latitude" class="form-control" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Longitude</label>
                <input type="text" id="longitude" name="longitude" class="form-control" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Accuracy</label>
                <input type="text" id="accuracy" name="accuracy" class="form-control" required>
            </div>

            <button type="button" class="btn btn-info mb-3" onclick="ambilLokasi()">
                Ambil Lokasi Otomatis
            </button>

            <br>

            <button type="submit" class="btn btn-success">
                Simpan Toko
            </button>

            <a href="{{ route('toko.index') }}" class="btn btn-secondary">
                Kembali
            </a>

        </form>

    </div>
</div>

@endsection


@push('js-page')

<script>
    function ambilLokasi() {

        navigator.geolocation.getCurrentPosition(function(pos) {

            document.getElementById("latitude").value = pos.coords.latitude
            document.getElementById("longitude").value = pos.coords.longitude
            document.getElementById("accuracy").value = pos.coords.accuracy

        })

    }
</script>

@endpush