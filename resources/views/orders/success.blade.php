@extends('layouts.master')

@section('content')

<div class="card">
    <div class="card-body">

        <h4 class="card-title mb-4">Pembayaran Berhasil</h4>

        <table class="table table-bordered mb-4">

            <tr>
                <th>ID Pesanan</th>
                <td>{{ $order->id }}</td>
            </tr>

            <tr>
                <th>Nama Customer</th>
                <td>{{ $order->customer_name }}</td>
            </tr>

            <tr>
                <th>Total Harga</th>
                <td>
                    Rp {{ number_format($order->total_price,0,',','.') }}
                </td>
            </tr>

            <tr>
                <th>Status</th>
                <td>
                    <span class="badge badge-success">
                        {{ $order->status }}
                    </span>
                </td>
            </tr>

        </table>

        <div class="text-center">

            <h5 class="mb-3">QR Code Pesanan</h5>

            {!! QrCode::size(200)->generate($order->id) !!}

        </div>

        <div class="text-center mt-4">
            <a href="{{ route('orders.index') }}" class="btn btn-primary">
                Kembali ke Daftar Pesanan
            </a>
        </div>

    </div>
</div>

@endsection