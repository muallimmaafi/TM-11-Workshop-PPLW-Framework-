@extends('layouts.master')

@section('content')

<div class="card">
    <div class="card-body">

        <h4 class="card-title">Daftar Toko</h4>

        <a href="{{ route('toko.create') }}" class="btn btn-primary mb-3">
            Tambah Toko
        </a>

        <div class="table-responsive">

            <table class="table table-bordered text-center">

                <thead class="table-dark">
                    <tr>
                        <th>No</th>
                        <th>Barcode</th>
                        <th>Nama Toko</th>
                        <th>Latitude</th>
                        <th>Longitude</th>
                        <th>QR Code</th>
                    </tr>
                </thead>

                <tbody>

                    @foreach($toko as $i => $t)

                    <tr>

                        <td>{{ $i+1 }}</td>

                        <td>{{ $t->barcode }}</td>

                        <td>{{ $t->nama_toko }}</td>

                        <td>{{ $t->latitude }}</td>

                        <td>{{ $t->longitude }}</td>

                        <td>

                            <div id="qrcode-{{ $t->id }}"></div>

                        </td>

                    </tr>

                    @endforeach

                </tbody>

            </table>

        </div>

    </div>
</div>

@endsection

@push('js-page')

<script src="https://cdnjs.cloudflare.com/ajax/libs/qrcodejs/1.0.0/qrcode.min.js"></script>

<script>
    let toko = @json($toko);

    toko.forEach(function(t) {

        new QRCode(document.getElementById("qrcode-" + t.id), {
            text: t.barcode,
            width: 120,
            height: 120
        });

    });
</script>

@endpush